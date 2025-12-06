<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode POST</h2>

<?php
// Cegah error notice jika data tidak dikirim
$nim            = $_POST['nim'] ?? '';
$nama           = $_POST['nama'] ?? '';
$tempat_lahir   = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir  = $_POST['tanggal_lahir'] ?? '';
$alamat         = $_POST['alamat'] ?? '';
$email          = $_POST['email'] ?? '';
$no_hp          = $_POST['no_hp'] ?? '';
$umur           = $_POST['umur'] ?? '';
$status         = $_POST['status'] ?? '';
$kota           = $_POST['kota'] ?? '';
$jk             = $_POST['jk'] ?? '';

// Menampilkan data dasar
echo "NIM : $nim <br>";
echo "Nama : $nama <br>";
echo "Tempat Lahir : $tempat_lahir <br>";
echo "Tanggal Lahir : $tanggal_lahir <br>";
echo "Alamat : $alamat <br>";
echo "Email : $email <br>";
echo "No HP : $no_hp <br>";
echo "Umur : $umur <br>";
echo "Status : $status <br>";

/* ---- Menampilkan Hobi ---- */
if (isset($_POST['hobi']) && count($_POST['hobi']) > 0) {

    echo "Hobi : <br>";
    foreach ($_POST['hobi'] as $h) {
        echo "- " . $h . "<br>";
    }

} else {
    echo "Hobi : Musik<br>";
}

/* ---- Menampilkan Kota ---- */
if ($kota == "Semarang") {
    echo "Kota : Semarang<br>";
} elseif ($kota == "Solo") {
    echo "Kota : Solo<br>";
} elseif ($kota == "Salatiga") {
    echo "Kota : Salatiga<br>";
} elseif ($kota == "Kudus") {
    echo "Kota : Kudus<br>";
} else {
    echo "Kota : Semarang<br>";
}

/* ---- Menampilkan Jenis Kelamin ---- */
if ($jk == "Laki-laki") {
    echo "Jenis Kelamin : Laki-laki<br>";
} else {
    echo "Jenis Kelamin : Perempuan<br>";
}

?>
</body>
</html>
