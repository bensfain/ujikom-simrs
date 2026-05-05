<?php


require_once __DIR__ . '/DokterRepository.php';

// buat header nya berupa json
header('Content-Type: application/json; charset=utf-8');

//  GET bulan dan tahun
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : null;
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : null;

//  validasi input
if (!$bulan || !$tahun) {
    http_response_code(400); 
    echo json_encode([
        'status'  => 'error',
        'message' => 'Parameter bulan dan tahun harus diisi. Contoh: ?bulan=5&tahun=2024'
    ]);
    exit;
}

try {

    $repository = new DokterRepository();
    $data = $repository->getLaporanKunjungan($bulan, $tahun);

    // kalau sukses
    echo json_encode([
        'status' => 'success',
        'data'   => $data
    ]);
    
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode([
        'status'  => 'error',
        'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
    ]);
}