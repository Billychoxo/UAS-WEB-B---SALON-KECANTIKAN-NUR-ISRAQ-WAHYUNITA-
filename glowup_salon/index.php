<?php 
include 'config/database.php';
include 'includes/header.php'; 

// Ambil data layanan untuk tabel harga
$query_layanan = "SELECT * FROM layanan";
$result_layanan = mysqli_query($conn, $query_layanan);

// Ambil data booking pelanggan terbaru untuk melacak status ACC
$query_status = "SELECT booking.*, layanan.nama_layanan FROM booking 
                 INNER JOIN layanan ON booking.id_layanan = layanan.id 
                 ORDER BY booking.id DESC LIMIT 5";
$result_status = mysqli_query($conn, $query_status);
?>

<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active" style="background: url('https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1200') center/cover;">
            <div class="carousel-img-overlay"></div>
            <div class="carousel-caption d-flex flex-column h-100 justify-content-center align-items-center text-center">
                <h2 class="display-3 fw-bold text-white mb-3">Where Luxury Meets Elegance</h2>
                <p class="fs-5 text-light mb-4">Nikmati perawatan kelas dunia dari terapis profesional untuk memancarkan kecantikan sejati Anda.</p>
                <a href="booking_buat.php" class="btn btn-gold btn-lg rounded-pill px-5 shadow">Book Appointment</a>
            </div>
        </div>
        <div class="carousel-item" style="background: url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?q=80&w=1200') center/cover;">
            <div class="carousel-img-overlay"></div>
            <div class="carousel-caption d-flex flex-column h-100 justify-content-center align-items-center text-center">
                <h2 class="display-3 fw-bold text-white mb-3">Premium Skin & Hair Treatment</h2>
                <p class="fs-5 text-light mb-4">Menggunakan produk high-end pilihan yang aman dan teruji klinis.</p>
                <a href="#daftar-harga" class="btn btn-gold btn-lg rounded-pill px-5 shadow">Explore Menu</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<section class="section-padding bg-light py-5">
    <div class="container text-center">
        <span class="text-muted text-uppercase tracking-widest fw-semibold d-block mb-2">Our Signature</span>
        <h2 class="mb-5 fw-bold text-dark">Layanan Utama Kami</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card card-luxury p-4 h-100">
                    <div class="fs-1 text-gold-premium mb-3"><i class="fa-solid fa-sparkles"></i></div>
                    <h4 class="fw-bold mb-2">Luxury Facial</h4>
                    <p class="text-muted small">Perawatan kulit wajah intensif menggunakan teknologi serum terbaik untuk hasil cerah bercahaya.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-luxury p-4 h-100">
                    <div class="fs-1 text-gold-premium mb-3"><i class="fa-solid fa-scissors"></i></div>
                    <h4 class="fw-bold mb-2">Hair Spa Premium</h4>
                    <p class="text-muted small">Nutrisi mendalam batang rambut, mengembalikan kelembapan alami, dan menenangkan kulit kepala.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-luxury p-4 h-100">
                    <div class="fs-1 text-gold-premium mb-3"><i class="fa-solid fa-hot-tub-person"></i></div>
                    <h4 class="fw-bold mb-2">Relaxing Massage</h4>
                    <p class="text-muted small">Kombinasi pijat refleksi aromaterapi untuk melancarkan sirkulasi tubuh dan meredakan letih.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-white py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <span class="text-muted text-uppercase tracking-widest fw-semibold d-block mb-2">Live Status</span>
                <h2 class="mb-4 fw-bold text-dark">Cek Status Booking Anda Di Sini</h2>
                <p class="text-muted mb-4 small">Setelah melakukan booking, cari nama Anda di bawah ini untuk melihat apakah jadwal sudah di-ACC oleh admin.</p>
                
                <div class="table-responsive table-premium">
                    <table class="table table-bordered align-middle text-start mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 8%;">No</th>
                                <th style="width: 30%;">Nama Pelanggan</th>
                                <th style="width: 32%;">Layanan Perawatan</th>
                                <th style="width: 15%;">Tanggal</th>
                                <th class="text-center" style="width: 15%;">Status Jurnal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no_s = 1;
                            if (mysqli_num_rows($result_status) > 0) {
                                while($s = mysqli_fetch_assoc($result_status)): 
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no_s++; ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($s['nama_pelanggan']); ?></td>
                                <td><?= htmlspecialchars($s['nama_layanan']); ?></td>
                                <td class="small"><?= $s['tanggal_booking']; ?></td>
                                <td class="text-center">
                                    <?php if($s['status_booking'] == 'Pending'): ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fa-solid fa-spinner fa-spin me-1"></i> Pending</span>
                                    <?php elseif($s['status_booking'] == 'Disetujui (ACC)'): ?>
                                        <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Di-ACC</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted p-4'>Belum ada riwayat permohonan booking.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar-harga" class="section-padding bg-pink-luxury py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <span class="text-muted text-uppercase tracking-widest fw-semibold d-block mb-2">Price List</span>
                <h2 class="mb-4 fw-bold text-dark">Daftar Harga Resmi Perawatan</h2>
                <div class="table-responsive table-premium">
                    <table class="table table-hover table-white align-middle text-start mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 8%;">No</th>
                                <th style="width: 32%;">Nama Perawatan</th>
                                <th style="width: 45%;">Deskripsi Manfaat</th>
                                <th class="text-end" style="width: 15%;">Tarif Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($result_layanan) > 0) {
                                while($row = mysqli_fetch_assoc($result_layanan)): 
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++; ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_layanan']); ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td class="text-end fw-bold text-success">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php 
                                endwhile;
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted p-4'>Belum ada data layanan di database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>