<?php
include "config.php";

// Tentukan direktori target untuk upload
$targetDir = "uploads/";

// Buat direktori jika belum ada
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

// Fungsi helper untuk memproses upload file
// Mengembalikan path file jika berhasil, atau string kosong jika gagal/tidak ada file
function processUpload($fileKey, $targetDir) {
    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['size'] > 0) {
        
        // Buat nama file unik untuk menghindari tumpang tindih
        $fileName = uniqid() . '_' . basename($_FILES[$fileKey]["name"]);
        $targetFile = $targetDir . $fileName;
        
        // Pindahkan file yang diupload ke direktori target
        if (move_uploaded_file($_FILES[$fileKey]["tmp_name"], $targetFile)) {
            return $targetFile; // Kembalikan path file jika upload berhasil
        }
    }
    return ""; // Kembalikan string kosong jika tidak ada file atau gagal upload
}

// Proses upload untuk setiap file
$img_pertanyaan = processUpload('gambar_pertanyaan', $targetDir);
$img_a = processUpload('gambar_a', $targetDir);
$img_b = processUpload('gambar_b', $targetDir);
$img_c = processUpload('gambar_c', $targetDir);
$img_d = processUpload('gambar_d', $targetDir);

// Ambil data teks dari POST
$pertanyaan = $_POST['pertanyaan'];
$a = $_POST['pilihan_a'];
$b = $_POST['pilihan_b'];
$c = $_POST['pilihan_c'];
$d = $_POST['pilihan_d'];
$benar = $_POST['jawaban_benar'];

// PENTING: Gunakan real_escape_string untuk mencegah SQL Injection
$pertanyaan_safe = $conn->real_escape_string($pertanyaan);
$a_safe = $conn->real_escape_string($a);
$b_safe = $conn->real_escape_string($b);
$c_safe = $conn->real_escape_string($c);
$d_safe = $conn->real_escape_string($d);
$benar_safe = $conn->real_escape_string($benar);

$img_pertanyaan_safe = $conn->real_escape_string($img_pertanyaan);
$img_a_safe = $conn->real_escape_string($img_a);
$img_b_safe = $conn->real_escape_string($img_b);
$img_c_safe = $conn->real_escape_string($img_c);
$img_d_safe = $conn->real_escape_string($img_d);

// Buat query SQL untuk memasukkan data DENGAN kolom gambar baru
$sql = "INSERT INTO soal (pertanyaan, gambar_pertanyaan, 
                          pilihan_a, gambar_a, 
                          pilihan_b, gambar_b, 
                          pilihan_c, gambar_c, 
                          pilihan_d, gambar_d, 
                          jawaban_benar)
        VALUES ('$pertanyaan_safe', '$img_pertanyaan_safe',
                '$a_safe', '$img_a_safe',
                '$b_safe', '$img_b_safe',
                '$c_safe', '$img_c_safe',
                '$d_safe', '$img_d_safe',
                '$benar_safe')";
        
if ($conn->query($sql)) {
  echo "<script>alert('Soal berhasil disimpan!'); window.location='buat_soal.php';</script>";
} else {
  // Tampilkan error jika query gagal
  echo "Gagal menyimpan soal: " . $conn->error;
}
?>