<?php

/// repository untuk akses data dokter dan pasien 

require_once __DIR__ . '/db_connection.php';

class DokterRepository
{
    private PDO $pdo;

    /**
     * Constructor untuk inisialisasi koneksi PDO.
     */
    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Mendapatkan laporan kunjungan dokter berdasarkan bulan dan tahun pendaftaran.
     *
     * @param int $bulan  Bulan pendaftaran 
     * @param int $tahun  Tahun pendaftaran 
     * @return array List rekap laporan dokter
     */
    public function getLaporanKunjungan(int $bulan, int $tahun): array
    {
        
        $sql = "
            SELECT 
                d.nama AS nama_dokter,
                d.spesialisasi,
                COUNT(DISTINCT p.id_pendaftaran) AS total_kunjungan,
                SUM(t.total_biaya) AS total_pendapatan,
                0 AS rata_rata_kepuasan -- Diubah menjadi angka statis 0 karena kolom tidak ada di skema
            FROM dokter d
            LEFT JOIN jadwal_dokter jd ON d.id_dokter = jd.id_dokter
            LEFT JOIN pendaftaran p ON jd.id_jadwal = p.id_jadwal 
                AND MONTH(p.tgl_daftar) = :bulan 
                AND YEAR(p.tgl_daftar) = :tahun
            LEFT JOIN tagihan t ON p.id_pendaftaran = t.id_pendaftaran 
                AND t.status_bayar = 'LUNAS'
            WHERE d.status_aktif = 1
            GROUP BY d.id_dokter, d.nama, d.spesialisasi
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bulan' => $bulan,
            ':tahun' => $tahun
        ]);

        $results = $stmt->fetchAll();
        $laporan = [];

        foreach ($results as $row) {
            $laporan[] = [
                'nama_dokter'        => $row['nama_dokter'],
                'spesialisasi'       => $row['spesialisasi'],
                'total_kunjungan'    => (int) $row['total_kunjungan'],
                'total_pendapatan'   => (float) ($row['total_pendapatan'] ?? 0),
                'rata_rata_kepuasan' => (float) ($row['rata_rata_kepuasan'] ?? 0)
            ];
        }

        return $laporan;
    }
}