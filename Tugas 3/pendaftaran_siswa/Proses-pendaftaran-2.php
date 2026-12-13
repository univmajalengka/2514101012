
<?php

include("koneksi.php");

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST['daftar'])) {

    // Mengambil dan membersihkan data
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data
    if (
        $nama == '' ||
        $alamat == '' ||
        $jk == '' ||
        $agama == '' ||
        $sekolah == ''
    ) {
        die("Error: Semua data harus diisi!");
    }

    if (!in_array($jk, ['laki-laki', 'perempuan'])) {
        die("Error: Jenis kelamin tidak valid!");
    }

    // Menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {
        header("Location: form-daftar.php?status=sukses");
        exit;
    } else {
        header("Location: form-daftar.php?status=gagal");
        exit;
    }

    mysqli_stmt_close($stmt);

} else {
    die("Akses dilarang!");
}

?>
