<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Pemrograman Web</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        input[type="text"], select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .radio-group label, .checkbox-group label {
            display: inline-block;
            margin-right: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .result-box {
            background-color: #e7f3fe;
            border-left: 6px solid #2196F3;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Form Biodata Mahasiswa</h2>
    <p>Gunakan metode POST untuk mengirimkan data.</p>
    <form action="kuis.php" method="POST">
        <label for="nama">Nama Lengkap:</label>
        <input type="text" id="nama" name="nama_lengkap" required>

        <label for="nim">NIM:</label>
        <input type="text" id="nim" name="nim" required>

        <label for="prodi">Program Studi:</label>
        <select id="prodi" name="program_studi" required>
            <option value="">--Pilih Program Studi--</option>
            <option value="Informatika">Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Elektro">Teknik Elektro</option>
        </select>

        <label>Jenis Kelamin:</label>
        <div class="radio-group">
            <input type="radio" id="pria" name="jenis_kelamin" value="Pria" required>
            <label for="pria">Pria</label>
            <input type="radio" id="wanita" name="jenis_kelamin" value="Wanita">
            <label for="wanita">Wanita</label>
        </div>

        <label>Hobi:</label>
        <div class="checkbox-group">
            <input type="checkbox" id="hobi1" name="hobi[]" value="Membaca">
            <label for="hobi1">Membaca</label>
            <input type="checkbox" id="hobi2" name="hobi[]" value="Olahraga">
            <label for="hobi2">Olahraga</label>
            <input type="checkbox" id="hobi3" name="hobi[]" value="Musik">
            <label for="hobi3">Musik</label>
            <input type="checkbox" id="hobi4" name="hobi[]" value="Gaming">
            <label for="hobi4">Gaming</label>
        </div>

        <label for="alamat">Alamat:</label>
        <textarea id="alamat" name="alamat" rows="4" required></textarea>

        <input type="submit" name="submit_biodata" value="Kirim Biodata">
    </form>

    <?php
    // Proses dan tampilkan data biodata jika form POST dikirim
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_biodata'])) {
        // Mengambil data dari form
        $nama = htmlspecialchars($_POST['nama_lengkap']);
        $nim = htmlspecialchars($_POST['nim']);
        $prodi = htmlspecialchars($_POST['program_studi']);
        $kelamin = isset($_POST['jenis_kelamin']) ? htmlspecialchars($_POST['jenis_kelamin']) : 'Tidak dipilih';
        $hobi = isset($_POST['hobi']) ? $_POST['hobi'] : [];
        $alamat = htmlspecialchars($_POST['alamat']);

        // Menampilkan data dalam tabel
        echo "<h3>Hasil Biodata Mahasiswa</h3>";
        echo "<table>";
        echo "<tr><th>Field</th><th>Data</th></tr>";
        echo "<tr><td>Nama Lengkap</td><td>" . $nama . "</td></tr>";
        echo "<tr><td>NIM</td><td>" . $nim . "</td></tr>";
        echo "<tr><td>Program Studi</td><td>" . $prodi . "</td></tr>";
        echo "<tr><td>Jenis Kelamin</td><td>" . $kelamin . "</td></tr>";
        echo "<tr><td>Hobi</td><td>" . (empty($hobi) ? 'Tidak ada hobi dipilih' : implode(', ', $hobi)) . "</td></tr>";
        echo "<tr><td>Alamat</td><td>" . $alamat . "</td></tr>";
        echo "</table>";
    }
    ?>

    <hr style="margin: 40px 0;">

    <h2>Form Pencarian Sederhana</h2>
    <p>Gunakan metode GET untuk mengirimkan data.</p>
    <form action="kuis.php" method="GET">
        <label for="search">Kata Kunci Pencarian:</label>
        <input type="text" id="search" name="kata_kunci" placeholder="Masukkan kata kunci...">
        <input type="submit" value="Cari">
    </form>

    <?php
    // Proses dan tampilkan pesan pencarian jika form GET dikirim
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['kata_kunci'])) {
        $kata_kunci = htmlspecialchars($_GET['kata_kunci']);
        if (!empty($kata_kunci)) {
            echo '<div class="result-box">';
            echo "Anda mencari data dengan kata kunci: <strong>" . $kata_kunci . "</strong>";
            echo '</div>';
        }
    }
    ?>
</div>

</body>
</html>