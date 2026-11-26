<?php
require 'vendor/autoload.php'; // Composer autoload untuk PHPWord

use PhpOffice\PhpWord\TemplateProcessor;


include 'koneksi.php';


// Ambil data dari database
$sql = "SELECT * FROM organik WHERE nip_lama = '340014013'"; // Bisa diganti pakai $_GET['id']
$result = $connect->query($sql);

$sqla = "SELECT * FROM organik"; // Bisa diganti pakai $_GET['id']
$resulta = $connect->query($sqla);

$dataRows = [];
while ($row = $resulta->fetch_assoc()) {
    $dataRows[] = [
        'nip' => $row['nip_lama'],
        'namaa' => $row['nama'],
        'jabatana' => $row['jabatan'],
        'gola' => $row['gol']
    ];
}
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    // Buka template Word
    $template = new TemplateProcessor('template_laporan.docx');

    // Set data ke template
    $template->setValue('nama', $data['nama']);
    $template->setValue('jabatan', $data['jabatan']);
    $template->setValue('gol', $data['gol']);

    $template->cloneRow('nip', count($dataRows));
    foreach ($dataRows as $index => $data) {
    $i = $index + 1; // index 1-based
    $template->setValue("nip#$i", $data['nip']);
    $template->setValue("namaa#$i", $data['namaa']);
    $template->setValue("jabatana#$i", $data['jabatana']);
    $template->setValue("gola#$i", $data['gola']);
    }
    
    // Simpan hasil file
    $filename = 'Laporan_' . $data['nama'] . '.docx';
    $template->saveAs($filename);

    // Download file ke user
    header("Content-Description: File Transfer");
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    readfile($filename);

    // Hapus file setelah download (opsional)
    unlink($filename);
} else {
    echo "Data tidak ditemukan.";
}

$conn->close();
?>