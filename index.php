<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Nilai Ujian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Form Nilai Ujian</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Masukkan Nama" required>
        <input type="email" name="email" placeholder="Masukkan Email" required>
        <input type="number" name="nilai" placeholder="Masukkan Nilai Ujian" required>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $nilai = $_POST['nilai'];
        
        if ($nilai > 70) {
            $keterangan = "Lulus";
            $class = "result";
        } else {
            $keterangan = "Remedial";
            $class = "result remedial";
        }

        echo "<div class='$class'>";
        echo "<h3>Hasil:</h3>";
        echo "Nama: $nama <br>";
        echo "Email: $email <br>";
        echo "Nilai: $nilai <br>";
        echo "Keterangan: <b>$keterangan</b>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>