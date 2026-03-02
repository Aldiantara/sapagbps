<?php

namespace App\Models;

use CodeIgniter\Model;

class KedisiplinanNilaiModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getDataByPeriode($bulan, $tahun, $idKategori)
    {
        $rows = $this->db->query("
        SELECT 
            p.idPegawai,
            p.namaPegawai,
            sk.kode,
            SUM(np.nilaiInput) AS nilai,
            rk.nilaiRekap
        FROM pegawai p
        LEFT JOIN nilaipenilaian np 
            ON np.idPegawai = p.idPegawai
            AND np.bulan = ?
            AND np.tahun = ?
        LEFT JOIN subkategori sk 
            ON sk.idSubKategori = np.idSubKategori
            AND sk.idKategori = ?
        LEFT JOIN rekapkategoripenilaian rk
            ON rk.idPegawai = p.idPegawai
            AND rk.idKategori = ?
            AND rk.bulan = ?
            AND rk.tahun = ?
        WHERE p.status = 1
        GROUP BY p.idPegawai, sk.kode
        ORDER BY p.namaPegawai ASC
    ", [$bulan, $tahun, $idKategori, $idKategori, $bulan, $tahun])
            ->getResultArray();

        // 🔥 bentuk ulang jadi dinamis
        $result = [];
        foreach ($rows as $r) {
            $id = $r['idPegawai'];

            if (!isset($result[$id])) {
                $result[$id] = [
                    'idPegawai' => $id,
                    'namaPegawai' => $r['namaPegawai'],
                    'nilai' => [],
                    'nilai_kedisiplinan' => $r['nilaiRekap']
                ];
            }

            if ($r['kode']) {
                $result[$id]['nilai'][$r['kode']] = $r['nilai'];
            }
        }

        return array_values($result);
    }

    public function getSubKategoriKedisiplinan($idKategori)
    {
        // ambil subkategori berdasarkan idKategori
        return $this->db->table('subkategori')
            ->where('idKategori', $idKategori)
            ->where('status', 1)
            ->get()
            ->getResultArray();
    }

    public function getTahunPenilaian()
    {
        $getTahun =  $this->db->query("SELECT DISTINCT tahun FROM nilaipenilaian ORDER BY tahun DESC")->getResultArray();

        return $getTahun;
    }
    public function getBulanPenilaian()
    {
        $getBulan =  $this->db->query("SELECT DISTINCT bulan FROM nilaipenilaian ORDER BY bulan ASC")->getResultArray();

        return $getBulan;
    }

    public function getDataPegawaiById($idPegawai)
    {
        $getPegawaiById =  $this->db->query("SELECT idPegawai, nip, namaPegawai FROM pegawai WHERE idPegawai = '$idPegawai' ")->getRowArray();

        return $getPegawaiById;
    }

    public function simpanPenilaian(array $data)
    {
        $this->db->transStart();

        // Ambil kategori & subkategori
        $kategori = $this->getKategoriKedisiplinan();
        $subs     = $this->getSubKategori($kategori['idKategori']);

        // CEK SUDAH ADA NILAI? (MODE UPDATE)
        if ($this->sudahDinilai($data['idPegawai'], $kategori['idKategori'], $data['bulan'], $data['tahun'])) {
            $this->hapusPenilaianLama($data['idPegawai'], $kategori['idKategori'], $data['bulan'], $data['tahun']);
        }
        // HITUNG NILAI
        $nilaiAwal     = 100;
        $totalPotongan = 0;

        foreach ($subs as $sub) {

            $kode  = strtolower($sub['kode']);
            $input = isset($data[$kode]) ? (float)$data[$kode] : 0;

            // hitung potongan subkategori
            $potonganSub = $this->hitungSubKategori($sub['idSubKategori'], $kode, $input);

            // simpan detail penilaian
            $this->db->table('nilaipenilaian')->insert([
                'idPegawai'     => $data['idPegawai'],
                'idSubKategori' => $sub['idSubKategori'],
                'bulan'         => $data['bulan'],
                'tahun'         => $data['tahun'],
                'nilaiInput'    => $input,
                'nilaiPotongan' => $potonganSub
            ]);

            $totalPotongan += $potonganSub;
        }
        // SIMPAN REKAP
        $nilaiAkhir = max($nilaiAwal - $totalPotongan, 0);

        $this->db->table('rekapkategoripenilaian')->insert([
            'idPegawai'  => $data['idPegawai'],
            'idKategori' => $kategori['idKategori'],
            'bulan'      => $data['bulan'],
            'tahun'      => $data['tahun'],
            'nilaiRekap' => $nilaiAkhir
        ]);

        $this->db->transComplete();

        return $this->db->transStatus();
    }
    // HELPER
    public function getKategoriKedisiplinan(): array
    {
        return $this->db->table('kategoripenilaian')
            ->where('namaKategori', 'Kedisiplinan')
            ->where('status', 1)
            ->get()
            ->getRowArray();
    }

    public function getSubKategori(int $idKategori): array
    {
        return $this->db->table('subkategori')
            ->where('idKategori', $idKategori)
            ->where('status', 1)
            ->get()
            ->getResultArray();
    }

    private function sudahDinilai(int $idPegawai, int $idKategori, int $bulan, int $tahun): bool
    {
        return $this->db->table('rekapkategoripenilaian')
            ->where([
                'idPegawai'  => $idPegawai,
                'idKategori' => $idKategori,
                'bulan'      => $bulan,
                'tahun'      => $tahun
            ])
            ->countAllResults() > 0;
    }

    private function hapusPenilaianLama(int $idPegawai, int $idKategori, int $bulan, int $tahun)
    {
        // hapus rekap
        $this->db->table('rekapkategoripenilaian')
            ->where([
                'idPegawai'  => $idPegawai,
                'idKategori' => $idKategori,
                'bulan'      => $bulan,
                'tahun'      => $tahun
            ])
            ->delete();

        // hapus detail khusus subkategori kategori ini
        $subIds = array_column($this->getSubKategori($idKategori), 'idSubKategori');

        $this->db->table('nilaipenilaian')
            ->where('idPegawai', $idPegawai)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->whereIn('idSubKategori', $subIds)
            ->delete();
    }

    private function hitungSubKategori(int $idSub, string $kode, float $input): float
    {
        $aturanList = $this->db->table('aturan_penilaian')
            ->where('idSubKategori', $idSub)
            ->get()
            ->getResultArray();

        $potongan = 0;

        foreach ($aturanList as $rule) {
            $expr = $this->normalizeAturan($rule['aturan'], $kode, $input);
            if ($this->evalAman($expr)) {
                $potongan += abs($rule['nilai']);
            }
        }

        return $potongan;
    }

    private function normalizeAturan(string $aturan, string $kode, float $nilai): string
    {
        $aturan = strtolower(trim($aturan));

        // replace "and / or" → "&& / ||"
        $aturan = preg_replace('/\band\b/', '&&', $aturan);
        $aturan = preg_replace('/\bor\b/', '||', $aturan);

        // = → == (AMAN)
        $aturan = preg_replace('/(?<![<>!])=(?!=)/', '==', $aturan);

        // bungkus kode
        $aturan = preg_replace('/\b' . preg_quote($kode, '/') . '\b/', '{' . $kode . '}', $aturan);

        // kasus: tmgo > 0 && <= 1
        $aturan = preg_replace('/(&&|\|\|)\s*(<=|>=|<|>)\s*(\d+)/', '$1 {' . $kode . '} $2 $3', $aturan);

        // replace nilai aktual
        return str_replace('{' . $kode . '}', $nilai, $aturan);
    }

    private function evalAman(string $expr): bool
    {
        // whitelist karakter
        if (preg_match('/[^\d\s<>=!&|().+-]/', $expr)) {
            return false;
        }

        try {
            return eval("return ($expr);");
        } catch (\Throwable $e) {
            log_message('error', 'Eval error: ' . $expr);
            return false;
        }
    }
}
