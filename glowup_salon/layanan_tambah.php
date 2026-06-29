<?php
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_layanan']);
    $harga = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = "INSERT INTO layanan (nama_layanan, harga, deskripsi) VALUES ('$nama', '$harga', '$deskripsi')";
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
        exit;
    }
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="form-box w-100">
        <h2 class="text-center mb-4 fw-bold text-dark">Tambah Layanan Baru</h2>
        <form action="" method="POST">
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label fw-semibold">Deskripsi Perawatan</label>
                <textarea name="deskripsi" rows="4" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100 text-white py-2 fw-bold rounded-pill">Simpan Layanan</button>
            <div class="text-center mt-3">
                <a href="dashboard.php" class="text-decoration-none text-muted small">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>