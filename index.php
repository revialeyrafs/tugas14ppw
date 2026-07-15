<?php 
include "koneksi.php"; 
include "header.php"; 
?>

<div class="container container-wide">
    <h2>Daftar Mahasiswa</h2>

    <table cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Semester</th>
            <th>Email</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) {
            echo "<tr>
                    <td>$no</td>
                    <td>{$data['nim']}</td>
                    <td>{$data['nama']}</td>
                    <td>{$data['jurusan']}</td>
                    <td>{$data['semester']}</td>
                    <td>{$data['email']}</td>
                  </tr>";
            $no++;
        }
        ?>
    </table>
</div>

<?php 
include "footer.php"; 
?>