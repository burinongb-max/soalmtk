<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kuis Online</title>
<style>
body { font-family: Arial; background: #eef2f7; padding: 20px; }
.card { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; }
button:hover { background: #218838; }
/* Style untuk gambar */
.question-image { max-width: 500px; max-height: 300px; margin-top: 10px; margin-bottom: 15px; border-radius: 5px; }
.option-image { max-width: 250px; max-height: 150px; margin-left: 25px; margin-top: 5px; margin-bottom: 10px; border-radius: 5px; display: block; }
label { display: block; margin-bottom: 5px; font-size: 16px; }

/* Tambahan style untuk input nama/kelas */
.info-card { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.info-card input[type="text"] { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
.info-card label { margin-bottom: 5px; font-weight: bold; }

</style>
</head>
<body>
<h2>Kuis Pilihan Ganda</h2>
<form action="hasil.php" method="post">

<!-- === TAMBAHAN INPUT NAMA & KELAS === -->
<div class="info-card">
  <label for="nama">Nama Lengkap:</label>
  <input type="text" name="nama" id="nama" placeholder="Masukkan nama Anda" required>
  
  <label for="kelas">Kelas:</label>
  <input type="text" name="kelas" id="kelas" placeholder="Masukkan kelas Anda" required>
</div>
<!-- === AKHIR TAMBAHAN === -->

<?php
$soal = $conn->query("SELECT * FROM soal");
$no = 1;
while ($row = $soal->fetch_assoc()) {
  echo "<div class='card'>";
  // Tampilkan pertanyaan
  echo "<p><b>$no. " . nl2br(htmlspecialchars($row['pertanyaan'])) . "</b></p>";
  
  // Tampilkan gambar pertanyaan JIKA ADA
  if (!empty($row['gambar_pertanyaan'])) {
    echo "<img src='" . htmlspecialchars($row['gambar_pertanyaan']) . "' alt='Gambar Pertanyaan' class='question-image'><br>";
  }

  // --- Opsi A ---
  echo "<label><input type='radio' name='jawaban[{$row['id']}]' value='A' required> A. " . htmlspecialchars($row['pilihan_a']) . "</label>";
  // Tampilkan gambar opsi A JIKA ADA
  if (!empty($row['gambar_a'])) {
    echo "<img src='" . htmlspecialchars($row['gambar_a']) . "' alt='Gambar Opsi A' class='option-image'>";
  }

  // --- Opsi B ---
  echo "<label><input type='radio' name='jawaban[{$row['id']}]' value='B'> B. " . htmlspecialchars($row['pilihan_b']) . "</label>";
  // Tampilkan gambar opsi B JIKA ADA
  if (!empty($row['gambar_b'])) {
    echo "<img src='" . htmlspecialchars($row['gambar_b']) . "' alt='Gambar Opsi B' class='option-image'>";
  }

  // --- Opsi C ---
  echo "<label><input type='radio' name='jawaban[{$row['id']}]' value='C'> C. " . htmlspecialchars($row['pilihan_c']) . "</label>";
  // Tampilkan gambar opsi C JIKA ADA
  if (!empty($row['gambar_c'])) {
    echo "<img src='" . htmlspecialchars($row['gambar_c']) . "' alt='Gambar Opsi C' class='option-image'>";
  }

  // --- Opsi D ---
  echo "<label><input type='radio' name='jawaban[{$row['id']}]' value='D'> D. " . htmlspecialchars($row['pilihan_d']) . "</label>";
  // Tampilkan gambar opsi D JIKA ADA
  if (!empty($row['gambar_d'])) {
    echo "<img src='" . htmlspecialchars($row['gambar_d']) . "' alt='Gambar Opsi D' class='option-image'>";
  }

  echo "</div>";
  $no++;
}
?>
<button type="submit">Kumpulkan Jawaban</button>
</form>
</body>
</html>