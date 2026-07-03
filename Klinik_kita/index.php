<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin/dashboard.php");
    elseif ($_SESSION['role'] == 'dokter') header("Location: dokter/dashboard.php");
    else header("Location: pasien/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Kita - Layanan Kesehatan Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        /* Khusus halaman depan agar lebih menonjol */
        .hero {
            padding: 120px 5%; display: flex; align-items: center; justify-content: space-between; gap: 60px; min-height: calc(100vh - 76px);
        }
        .hero-text h1 { font-size: 56px; font-weight: 800; line-height: 1.1; margin-bottom: 24px; letter-spacing: -1.5px; }
        .hero-text h1 span { background: linear-gradient(135deg, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-text p { font-size: 18px; color: var(--text-muted); margin-bottom: 40px; max-width: 500px; font-weight: 500; }
        .section { padding: 100px 5%; }
        .section-title { font-size: 36px; font-weight: 800; text-align: center; margin-bottom: 16px; letter-spacing: -0.5px; }
        .section-subtitle { font-size: 18px; color: var(--text-muted); text-align: center; margin-bottom: 64px; }
        .footer { background: var(--glass-bg); backdrop-filter: blur(24px); border-top: 1px solid var(--glass-border); padding: 32px 5%; text-align: center; font-weight: 600; color: var(--text-muted); }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="logo"><i class="ph-bold ph-heartbeat"></i></div>
        <span>Klinik Kita</span>
    </a>
    <ul class="navbar-menu" style="display:flex; gap:32px; list-style:none;">
        <li><a href="#beranda" style="text-decoration:none; color:var(--text-main); font-weight:600;">Beranda</a></li>
        <li><a href="#dokter" style="text-decoration:none; color:var(--text-main); font-weight:600;">Dokter Spesialis</a></li>
        <li><a href="#cara-kerja" style="text-decoration:none; color:var(--text-main); font-weight:600;">Cara Kerja</a></li>
    </ul>
    <div style="display: flex; gap: 12px;">
        <a href="auth/login.php" class="btn btn-outline"><i class="ph-bold ph-sign-in"></i> Masuk</a>
        <a href="auth/register.php" class="btn btn-primary">Daftar <i class="ph-bold ph-arrow-right"></i></a>
    </div>
</nav>

<section class="hero" id="beranda">
    <div class="hero-text">
        <div style="display:inline-block; padding:8px 16px; background:white; border-radius:30px; font-size:13px; font-weight:700; color:var(--primary); margin-bottom:24px; box-shadow:var(--glass-shadow); border: 1px solid var(--glass-border);">
            <i class="ph-fill ph-star"></i> Layanan Kesehatan Terpercaya
        </div>
        <h1>Booking Dokter <span>Mudah & Cepat</span> Tanpa Antrian</h1>
        <p>Akses layanan kesehatan terbaik dalam genggaman Anda. Pilih dokter, tentukan jadwal, dan dapatkan kepastian kunjungan secara *real-time*.</p>
        <div style="display: flex; gap: 16px;">
            <a href="auth/register.php" class="btn btn-primary" style="padding: 16px 32px; font-size: 16px;">Buat Reservasi <i class="ph-bold ph-calendar-plus"></i></a>
            <a href="#dokter" class="btn btn-outline" style="padding: 16px 32px; font-size: 16px;">Lihat Dokter</a>
        </div>
    </div>
    <div style="width: 480px; height: 480px; background: rgba(255,255,255,0.4); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 40px; display: flex; align-items: center; justify-content: center; font-size: 180px; color: var(--primary); box-shadow: 0 20px 40px rgba(15, 118, 110, 0.1); transform: rotate(-5deg); transition: transform 0.5s ease;">
        <i class="ph-fill ph-first-aid"></i>
    </div>
</section>

<section class="section" id="dokter">
    <div class="section-title">Dokter Spesialis Kami</div>
    <div class="section-subtitle">Didukung oleh tenaga medis profesional dan berpengalaman di bidangnya</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
        <?php
        require_once 'config/database.php';
        $query = "SELECT u.name, d.specialization FROM doctors d 
                  JOIN users u ON d.user_id = u.id 
                  WHERE d.is_active = 1 LIMIT 3";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)):
            $inisial = strtoupper(substr($row['name'], 4, 1));
        ?>
        <div class="card" style="text-align: center; padding: 40px 32px;">
            <div style="width: 88px; height: 88px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; margin: 0 auto 24px; box-shadow: 0 8px 16px rgba(14, 165, 233, 0.3);">
                <?= $inisial ?>
            </div>
            <h3 style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-bottom: 8px;"><?= htmlspecialchars($row['name']) ?></h3>
            <p style="font-size: 15px; color: var(--text-muted); margin-bottom: 24px; font-weight: 600;"><?= htmlspecialchars($row['specialization']) ?></p>
            <a href="auth/register.php" class="btn btn-outline btn-block">Pilih Jadwal <i class="ph-bold ph-caret-right"></i></a>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="section" id="cara-kerja" style="background: rgba(255,255,255,0.3);">
    <div class="section-title">Cara Kerja Sistem</div>
    <div class="section-subtitle">Hanya butuh 3 langkah sederhana untuk memastikan kesehatan Anda</div>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px;">
        <div class="step" style="text-align: center;">
            <div style="width: 64px; height: 64px; border-radius: 20px; background: white; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 24px; box-shadow: var(--glass-shadow);">
                <i class="ph-fill ph-user-circle-plus"></i>
            </div>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 12px;">1. Buat Akun</h3>
            <p style="color: var(--text-muted);">Daftarkan diri Anda untuk merekam riwayat medis secara aman dan privat.</p>
        </div>
        <div class="step" style="text-align: center;">
            <div style="width: 64px; height: 64px; border-radius: 20px; background: white; color: var(--secondary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 24px; box-shadow: var(--glass-shadow);">
                <i class="ph-fill ph-calendar"></i>
            </div>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 12px;">2. Pilih Jadwal</h3>
            <p style="color: var(--text-muted);">Tentukan dokter dan pilih waktu kunjungan yang paling sesuai untuk Anda.</p>
        </div>
        <div class="step" style="text-align: center;">
            <div style="width: 64px; height: 64px; border-radius: 20px; background: white; color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 24px; box-shadow: var(--glass-shadow);">
                <i class="ph-fill ph-check-circle"></i>
            </div>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 12px;">3. Konfirmasi</h3>
            <p style="color: var(--text-muted);">Datang ke klinik sesuai jadwal yang telah dikonfirmasi oleh sistem admin.</p>
        </div>
    </div>
</section>

<footer class="footer">
    <p>© 2026 Klinik Kita. Dibangun dengan <i class="ph-fill ph-heart" style="color: var(--primary);"></i> untuk Indonesia yang lebih sehat.</p>
</footer>

</body>
</html>