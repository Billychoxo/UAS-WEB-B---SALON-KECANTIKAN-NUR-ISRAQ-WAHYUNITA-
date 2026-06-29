<?php 
include 'config/database.php';
include 'includes/header.php'; 

$pesan_sukses = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $id_layanan = $_POST['id_layanan'];
    $tanggal = $_POST['tanggal_booking'];

    $query = "INSERT INTO booking (nama_pelanggan, whatsapp, id_layanan, tanggal_booking, status_booking) 
              VALUES ('$nama', '$whatsapp', '$id_layanan', '$tanggal', 'Pending')";
              
    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Booking Anda berhasil dikirim! Status saat ini: PENDING. Mohon tunggu konfirmasi admin.";
    }
}

$layanan_query = mysqli_query($conn, "SELECT * FROM layanan");
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="form-box w-100">
        <h2 class="text-center mb-4 fw-bold text-dark">Formulir Booking Salon</h2>
        <?php if($pesan_sukses): ?>
            <div class="alert alert-warning text-center fw-medium shadow-sm" role="alert">
                <i class="fa-solid fa-clock me-2"></i> <?= $pesan_sukses; ?>
            </div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Nama Lengkap Anda</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Anita Rahman" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp</label>
                <input type="number" name="whatsapp" class="form-control" placeholder="Contoh: 08123456789" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Pilih Jenis Perawatan</label>
                <select name="id_layanan" class="form-select" required>
                    <option value="">-- Pilih Layanan Premium --</option>
                    <?php while($layanan = mysqli_fetch_assoc($layanan_query)): ?>
                        <option value="<?= $layanan['id']; ?>"><?= htmlspecialchars($layanan['nama_layanan']); ?> (Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group mb-4">
                <label class="form-label fw-semibold">Rencana Tanggal Kedatangan</label>
                <input type="date" name="tanggal_booking" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2 text-white fw-bold rounded-pill">Kirim Permohonan Booking</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>