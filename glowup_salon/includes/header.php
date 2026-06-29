<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowUp Salon Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 custom-nav">
    <div class="container-fluid px-5">
        <a class="navbar-brand text-uppercase text-gold-premium fw-bold" href="index.php">✨ GLOWUP SALON</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link mx-2 fw-semibold" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link mx-2 fw-semibold text-danger" href="booking_buat.php"><i class="fa-solid fa-calendar-check me-1"></i> Booking Perawatan</a></li>
                <?php if(isset($_SESSION['username'])): ?>
                    <li class="nav-item"><a class="nav-link mx-2 fw-semibold text-dark" href="dashboard.php">Dashboard Admin</a></li>
                    <li class="nav-item"><a class="btn btn-outline-danger btn-sm ms-3 px-3 rounded-pill" href="logout.php">Logout (<?= htmlspecialchars($_SESSION['nama_lengkap']); ?>)</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-gold px-4 ms-3 rounded-pill text-white fw-medium" href="login.php"><i class="fa-solid fa-right-to-bracket me-2"></i>Login Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>