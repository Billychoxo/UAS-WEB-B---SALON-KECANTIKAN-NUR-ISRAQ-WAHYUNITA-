<?php 
// 1. Pastikan session dimulai di baris paling atas sebelum ada output HTML
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'config/database.php';
include 'includes/header.php'; 

// Jika ternyata session username sudah ada dan sah, langsung alihkan ke dashboard beserta tokennya
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php?token=" . session_id());
    exit;
}

$error = '';

// Menangkap pesan eror dari URL jika ditendang dari dashboard
if (isset($_GET['error']) && $_GET['error'] == 'akses_tidak_sah') {
    $error = "Akses ditolak! Anda harus masuk kembali secara sah untuk membuat session baru.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (md5($password) === $row['password']) {
            // 2. Regenerate ID Session agar browser membuat ID baru yang segar dan aman
            session_regenerate_id(true);
            
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            
            // Alihkan ke dashboard membawa ID session baru yang sah
            header("Location: dashboard.php?token=" . session_id());
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="form-box shadow p-4 bg-white rounded-3" style="width: 100%; max-width: 450px; margin-top: 50px;">
        <h2 class="text-center mb-4 fw-bold text-dark">Login Admin</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger py-2 text-center small" role="alert">
                <?= $error; ?>
            </div>
        <?php endif; ?>
        
        <form id="loginForm" action="" method="POST" onsubmit="return validasiLogin()">
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" autocomplete="off">
            </div>
            <div class="form-group mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" autocomplete="off">
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2 text-white fw-bold rounded-pill">Masuk</button>
        </form>
    </div>
</div>

<script>
function validasiLogin() {
    var user = document.getElementById('username').value;
    var pass = document.getElementById('password').value;
    
    if (user == "" || pass == "") {
        alert("Username dan Password tidak boleh kosong!");
        return false;
    }
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>