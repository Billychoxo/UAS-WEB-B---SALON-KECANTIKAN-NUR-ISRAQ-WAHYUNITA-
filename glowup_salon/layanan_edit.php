<?php
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM layanan WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_layanan']);
    $harga = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $updateQuery = "UPDATE layanan SET nama_layanan='$nama', harga='$harga', deskripsi='$deskripsi' WHERE id='$id'";
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: dashboard.php");
        exit;
    }
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="form-box w-100">
        <h2 class="text-center mb-4 fw-bold text-dark">Edit Layanan Salon</h2>
        <form action="" method="POST">
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" value="<?= htmlspecialchars($data['nama_layanan']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label fw-semibold">Deskripsi Perawatan</label>
                <textarea name="deskripsi" rows="4" class="form-control" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100 text-white py-2 fw-bold rounded-pill">Update Layanan</button>
            <div class="text-center mt-3">
                <a href="dashboard.php" class="text-decoration-none text-muted small">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>