<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Soal</title>
<style>
body { font-family: Arial; background: #f0f0f0; padding: 30px; }
form { background: #fff; padding: 20px; border-radius: 10px; width: 500px; margin: auto; }
input, textarea, select { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; }
input[type="file"] { padding: 4px; }
button { background: #007bff; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; width: 100%; }
button:hover { background: #0056b3; }
label { font-weight: bold; margin-top: 10px; display: block; }
</style>
</head>
<body>
<h2>Tambah Soal Pilihan Ganda</h2>
<!-- PENTING: Tambahkan enctype="multipart/form-data" untuk mengizinkan upload file -->
<form action="simpan_soal.php" method="post" enctype="multipart/form-data">
  
  <label for="pertanyaan">Pertanyaan (Teks):</label>
  <textarea name="pertanyaan" id="pertanyaan" required></textarea>

  <label for="gambar_pertanyaan">Gambar Pertanyaan (Opsional):</label>
  <input type="file" name="gambar_pertanyaan" id="gambar_pertanyaan" accept="image/*">

  <hr style="margin: 20px 0;">

  <label for="pilihan_a">Pilihan A (Teks):</label>
  <input type="text" name="pilihan_a" id="pilihan_a" required>
  <label for="gambar_a">Gambar Pilihan A (Opsional):</label>
  <input type="file" name="gambar_a" id="gambar_a" accept="image/*">

  <label for="pilihan_b">Pilihan B (Teks):</label>
  <input type="text" name="pilihan_b" id="pilihan_b" required>
  <label for="gambar_b">Gambar Pilihan B (Opsional):</label>
  <input type="file" name="gambar_b" id="gambar_b" accept="image/*">

  <label for="pilihan_c">Pilihan C (Teks):</label>
  <input type="text" name="pilihan_c" id="pilihan_c" required>
  <label for="gambar_c">Gambar Pilihan C (Opsional):</label>
  <input type="file" name="gambar_c" id="gambar_c" accept="image/*">

  <label for="pilihan_d">Pilihan D (Teks):</label>
  <input type="text" name="pilihan_d" id="pilihan_d" required>
  <label for="gambar_d">Gambar Pilihan D (Opsional):</label>
  <input type="file" name="gambar_d" id="gambar_d" accept="image/*">

  <hr style="margin: 20px 0;">

  <label for="jawaban_benar">Jawaban Benar:</label>
  <select name="jawaban_benar" id="jawaban_benar" required>
    <option value="">Pilih</option>
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</option>
  </select>

  <button type="submit">Simpan Soal</button>
</form>
</body>
</html>