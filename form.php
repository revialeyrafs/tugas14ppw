<?php 
include "koneksi.php"; 
include "header.php"; 
?>

<div class="container">
    <h2>Form Data Mahasiswa</h2>

    <form method="post">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <select name="jurusan" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
            </select>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <select name="semester" class="form-control" required>
                <option value="">-- Pilih Semester --</option>
                <?php 
                for ($i = 1; $i <= 8; $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <input type="submit" name="simpan" value="Submit" class="btn-submit">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $semester = $_POST['semester'];
        $email = $_POST['email'];

        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, semester, email) 
                VALUES ('$nim', '$nama', '$jurusan', '$semester', '$email')";
                
        $hasil = mysqli_query($koneksi, $sql);

        if ($hasil) {
            echo "<p style='color: green; text-align: center; font-weight: bold;'>Data berhasil disimpan!</p>";
        } else {
            echo "<p style='color: red; text-align: center;'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</div>

<?php 
include "footer.php"; 
?>