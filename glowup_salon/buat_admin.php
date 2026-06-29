<?php
include 'config/database.php';

// Mengosongkan tabel user agar tidak duplikat
mysqli_query($conn, "TRUNCATE TABLE users");

// Memasukkan akun admin baru dengan enkripsi MD5 yang sesuai dengan login.php
$username = 'admin';
$password = md5('admin123');
$nama = 'Admin GlowUp';

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";

if (mysqli_query($conn, $query)) {
    echo "<h3 style='color: green; text-align: center; margin-top: 50px;'>🚀 Akun Admin Berhasil Dibuat!</h3>";
    echo "<p style='text-align: center;'>Username: <b>admin</b> | Password: <b>admin123</b></p>";
    echo "<p style='text-align: center;'><a href='login.php'>Klik di sini untuk kembali ke halaman login</a></p>";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}
?>