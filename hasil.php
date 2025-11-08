<?php
include "config.php";

// Ambil data dari POST
$jawaban = isset($_POST['jawaban']) ? $_POST['jawaban'] : [];

// Ambil nama dan kelas (Versi mentah untuk DB)
$nama_raw = isset($_POST['nama']) ? $_POST['nama'] : 'Siswa';
$kelas_raw = isset($_POST['kelas']) ? $_POST['kelas'] : 'Tidak diketahui';

// Ambil nama dan kelas (Versi aman untuk ditampilkan di HTML)
$nama_display = htmlspecialchars($nama_raw);
$kelas_display = htmlspecialchars($kelas_raw);

$benar = 0;
$total = 0; // Inisialisasi total

if (!empty($jawaban)) {
    $total = count($jawaban);
    
    foreach ($jawaban as $id => $pilihan) {
      // Pastikan $id adalah integer untuk keamanan query
      $id_safe = intval($id);
      
      $cek = $conn->query("SELECT jawaban_benar FROM soal WHERE id=$id_safe")->fetch_assoc();
      if ($cek && $cek['jawaban_benar'] == $pilihan) {
        $benar++;
      }
    }
}

// Hitung nilai, cegah pembagian dengan nol
$nilai = 0;
if ($total > 0) {
    $nilai = ($benar / $total) * 100;
}

// Format nilai (dibulatkan, tanpa desimal)
$nilai_format = number_format($nilai, 0);


// =======================================================
// ==   PENAMBAHAN: SIMPAN HASIL KUIS KE DATABASE       ==
// =======================================================

// Amankan variabel sebelum dimasukkan ke database
$nama_db = $conn->real_escape_string($nama_raw);
$kelas_db = $conn->real_escape_string($kelas_raw);
$benar_db = intval($benar);
$total_db = intval($total);
$nilai_db = intval($nilai_format); // Menyimpan nilai yang sudah dibulatkan

// Buat query SQL untuk menyimpan hasil
$sql_simpan = "INSERT INTO hasil_kuis (nama, kelas, jumlah_benar, total_soal, nilai)
               VALUES ('$nama_db', '$kelas_db', $benar_db, $total_db, $nilai_db)";

// Jalankan query untuk menyimpan
// (Kita tidak perlu menampilkan pesan error di sini agar tidak mengganggu tampilan hasil)
$conn->query($sql_simpan);

// =======================================================
// ==              AKHIR BAGIAN PENYIMPANAN             ==
// =======================================================


?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Kuis</title>
<style>
/* ... CSS tidak berubah ... */
body { font-family: Arial; background: #eef2f7; padding: 20px; text-align: center; }
.result-card { background: #fff; padding: 30px; border-radius: 10px; margin: 20px auto; box-shadow: 0 2px 4px rgba(0,0,0,0.1); width: 80%; max-width: 600px; }
.result-card h2 { color: #0056b3; }
.result-card p { font-size: 18px; line-height: 1.6; }
.score { font-size: 48px; font-weight: bold; color: #28a745; margin: 20px 0; }
.details { text-align: left; margin-top: 20px; display: inline-block; }
.details p { margin: 5px 0; font-size: 16px; }
.back-link { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
.back-link:hover { background: #0056b3; }
</style>
</head>
<body>

<div class="result-card">
  <h2>Hasil Kuis</h2>
  
  <div class="details">
    <!-- Menggunakan variabel _display yang aman untuk HTML -->
    <p><strong>Nama:</strong> <?php echo $nama_display; ?></p>
    <p><strong>Kelas:</strong> <?php echo $kelas_display; ?></p>
  </div>

  <hr style="margin: 20px 0;">
  
  <p>Jawaban Benar:</p>
  <p style="font-size: 24px; font-weight: bold;"><?php echo $benar; ?> dari <?php echo $total; ?> soal</p>
  
  <p>Nilai Akhir Anda:</p>
  <div class="score">
    <?php echo $nilai_format; ?>
  </div>

  <a href="index.php" class="back-link">Kembali ke Kuis</a>
</div>

</body>
</html>