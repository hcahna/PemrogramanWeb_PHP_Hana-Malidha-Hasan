<?php
include 'koneksi.php'; // Memanggil koneksi database

if (isset($_POST['submit'])) {
    // Menangkap data dari form
    $nim    = $_POST['nim'];
    $nama   = $_POST['nama'];
    $prodi  = $_POST['prodi'];
    $jk     = $_POST['jk'];
    $alamat = $_POST['alamat'];

    // Query untuk menyimpan data ke tabel mahasiswa
    $query = "INSERT INTO mahasiswa (nim, nama, prodi, jenis_kelamin, alamat) 
              VALUES ('$nim', '$nama', '$prodi', '$jk', '$alamat')";
    
    // Eksekusi query
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // Jika berhasil, tampilkan halaman hasil
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Data Berhasil Disimpan</title>
            <style>
                body { font-family: sans-serif; text-align: center; padding: 50px; background-color: #e9ecef; }
                .card { display: inline-block; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: left; width: 400px; }
                h2 { color: #28a745; text-align: center; }
                .btn { display: block; text-align: center; background: #007bff; color: white; padding: 10px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="card">
                <h2>Data Berhasil Disimpan!</h2>
                <hr>
                <p><strong>NIM:</strong> <?php echo $nim; ?></p>
                <p><strong>Nama:</strong> <?php echo $nama; ?></p>
                <p><strong>Prodi:</strong> <?php echo $prodi; ?></p>
                <p><strong>Jenis Kelamin:</strong> <?php echo $jk; ?></p>
                <p><strong>Alamat:</strong> <?php echo $alamat; ?></p>
                
                <a href="index.php" class="btn">Kembali ke Form Input</a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    echo "Akses dilarang!";
}
?>