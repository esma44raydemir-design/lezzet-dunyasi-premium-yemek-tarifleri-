<?php
// ============================================
// header.php - Tüm sayfalarda kullanılan üst kısım
// ============================================

// Oturum başlat (eğer daha önce başlatılmamışsa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kullanıcı giriş yapmış mı kontrol et
$girisYapildi = isset($_SESSION['kullanici']);

// Sayfa başlığı değişkeni (her sayfada tanımlanmalı)
if (!isset($sayfaBasligi)) {
    $sayfaBasligi = 'Lezzet Dünyası';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lezzet Dünyası - Premium Türk Mutfağı Tarifleri. Geleneksel ve modern Türk yemek tarifleri.">
    <title><?php echo $sayfaBasligi; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navigasyon Çubuğu -->
<nav class="navbar">
    <a href="index.php" class="nav-brand">🍽️ Lezzet Dünyası</a>
    
    <div class="nav-links" id="navLinks">
        <a href="index.php">Ana Sayfa</a>
        <a href="hakkimizda.php">Hakkımızda</a>
        <a href="iletisim.php">İletişim</a>
        <?php if ($girisYapildi): ?>
            <span class="user-info">👋 Hoş geldin, <?php echo htmlspecialchars($_SESSION['kullanici']); ?></span>
            <a href="logout.php" class="btn btn-sm btn-secondary">Çıkış Yap</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-sm btn-primary">Giriş Yap</a>
        <?php endif; ?>
    </div>
    
    <!-- Mobil Hamburger Menü -->
    <button class="hamburger" id="hamburger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
    </button>
</nav>

<script>
// Mobil menü aç/kapa
function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('active');
}
</script>
