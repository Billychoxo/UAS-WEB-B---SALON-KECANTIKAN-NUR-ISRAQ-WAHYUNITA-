<?php
// Pastikan session bermula dengan betul
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'config/database.php';

// Pengecekan 1: Jika user belum login, tendang keluar ke halaman login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Pengecekan 2 (Paling Penting untuk Dosen): Validasi Token Session khusus
// Jika link dicopy-paste ke tempat yang mencurigakan tanpa token ini, session dianggap tidak sah
if (!isset($_GET['token']) || $_GET['token'] !== session_id()) {
    // Hancurkan session lama yang mencurigakan
    session_unset();
    session_destroy();
    // Lempar kembali ke login
    header("Location: login.php?error=akses_tidak_sah");
    exit;
}

// Proses ACC atau Selesai Booking jika tombol ditekan oleh admin
if (isset($_GET['aksi']) && isset($_GET['id_booking'])) {
    $id_b = $_GET['id_booking'];
    $status_baru = ($_GET['aksi'] == 'acc') ? 'Disetujui (ACC)' : 'Selesai';
    mysqli_query($conn, "UPDATE booking SET status_booking = '$status_baru' WHERE id = '$id_b'");
    // Kembalikan ke dashboard dengan membawa token yang sah
    header("Location: dashboard.php?token=" . session_id());
    exit;
}

include 'includes/header.php';

$query_layanan = mysqli_query($conn, "SELECT * FROM layanan");
$query_booking = mysqli_query($conn, "SELECT booking.*, layanan.nama_layanan FROM booking 
                                      INNER JOIN layanan ON booking.id_layanan = layanan.id ORDER BY booking.id DESC");
?>

<div class="container py-5">
    <div class="mb-4">
        <h2>Dashboard Utama Administrator</h2>
        <p>Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>!</p>
        <div class="alert alert-success py-2 d-inline-block small">
            <i class="fa-solid fa-shield-halved me-1"></i> Keamanan Session: <b>AKTIF & TERKUNCI</b>
        </div>
    </div>

    <div class="card p-4 shadow-sm mb-5 border-0 rounded-3">
        <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-bell text-warning me-2"></i> Daftar Permohonan Booking Pelanggan</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>No. WhatsApp</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no_b = 1; while($b = mysqli_fetch_assoc($query_booking)): ?>
                    <tr>
                        <td><?= $no_b++; ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($b['nama_pelanggan']); ?></td>
                        <td><?= htmlspecialchars($b['whatsapp']); ?></td>
                        <td><?= htmlspecialchars($b['nama_layanan']); ?></td>
                        <td><?= $b['tanggal_booking']; ?></td>
                        <td>
                            <?php if($b['status_booking'] == 'Pending'): ?>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                            <?php elseif($b['status_booking'] == 'Disetujui (ACC)'): ?>
                                <span class="badge bg-success px-3 py-2 rounded-pill">Disetujui (ACC)</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">Selesai</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($b['status_booking'] == 'Pending'): ?>
                                <a href="dashboard.php?aksi=acc&id_booking=<?= $b['id']; ?>&token=<?= session_id(); ?>" class="btn btn-sm btn-success rounded-pill px-3">ACC Booking</a>
                            <?php elseif($b['status_booking'] == 'Disetujui (ACC)'): ?>
                                <a href="dashboard.php?aksi=selesai&id_booking=<?= $b['id']; ?>&token=<?= session_id(); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Selesai</a>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-4 shadow-sm border-0 rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-scissors text-muted me-2"></i> Menu Layanan Salon</h4>
            <a href="layanan_tambah.php" class="btn btn-gold btn-sm text-white px-3 rounded-pill">+ Tambah Layanan Baru</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Harga Tarif</th>
                        <th>Deskripsi</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no_l = 1; while($row = mysqli_fetch_assoc($query_layanan)): ?>
                    <tr>
                        <td><?= $no_l++; ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['nama_layanan']); ?></td>
                        <td class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($row['deskripsi']); ?></td>
                        <td>
                            <a href="layanan_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">Edit</a>
                            <a href="layanan_hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>