
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
</head>
<body>

<header>
    <h3>Formulir Pendaftaran Siswa Baru</h3>
</header>

<?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses') {
        echo "<p> Pendaftaran berhasil disimpan!</p>";
    } elseif ($_GET['status'] == 'gagal') {
        echo "<p> Pendaftaran gagal. Silakan coba lagi.</p>";
    }
}
?>

<form action="proses-pendaftaran-2.php" method="POST">
    <fieldset>
        <p>
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama"
                   placeholder="Nama lengkap" required>
        </p>

        <p>
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required></textarea>
        </p>

        <p>
            Jenis Kelamin:
            <label>
                <input type="radio" name="jenis_kelamin"
                       value="laki-laki" required>
                Laki-laki
            </label>

            <label>
                <input type="radio" name="jenis_kelamin"
                       value="perempuan">
                Perempuan
            </label>
        </p>

        <p>
            <label for="agama">Agama:</label>
            <select id="agama" name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Atheis">Atheis</option>
            </select>
        </p>

        <p>
            <label for="sekolah_asal">Sekolah Asal:</label>
            <input type="text" id="sekolah_asal"
                   name="sekolah_asal"
                   placeholder="Nama sekolah" required>
        </p>

        <p>
            <input type="submit" value="Daftar" name="daftar">
        </p>
    </fieldset>
</form>

</body>
</html>
