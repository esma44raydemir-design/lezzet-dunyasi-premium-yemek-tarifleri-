<?php
// ============================================
// login.php - Kullanıcı Giriş Sayfası
// PHP ile oturum yönetimi
// ============================================

session_start();

// Zaten giriş yapmışsa ana sayfaya yönlendir
if (isset($_SESSION['kullanici'])) {
    header('Location: index.php');
    exit;
}

// Hata mesajı değişkeni
$hata = '';

// Sabit kullanıcı listesi (veritabanı yerine dizi kullanılıyor)
$kullanicilar = [
    'admin' => 'admin123',
    'chef'  => 'chef123',
    'uye'   => 'uye123'
];

// Form gönderildiğinde kontrol et
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = trim($_POST['kullanici_adi'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    
    // Kullanıcı adı ve şifre kontrolü
    if (isset($kullanicilar[$kullanici_adi]) && $kullanicilar[$kullanici_adi] === $sifre) {
        // Başarılı giriş
        $_SESSION['kullanici'] = $kullanici_adi;
        $_SESSION['giris_zamani'] = date('H:i');
        header('Location: index.php');
        exit;
    } else {
        // Hatalı giriş
        $hata = 'Kullanıcı adı veya şifre hatalı!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Lezzet Dünyası</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-page">
    <div class="login-container">
        <!-- Site Logosu -->
        <div class="login-logo">🍽️ Lezzet Dünyası</div>
        <p class="login-subtitle">Premium Üye Girişi</p>
        
        <!-- Hata Mesajı -->
        <?php if (!empty($hata)): ?>
            <div class="alert alert-error">
                ⚠️ <?php echo htmlspecialchars($hata); ?>
            </div>
        <?php endif; ?>
        
        <!-- Giriş Formu -->
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="kullanici_adi">Kullanıcı Adı</label>
                <input 
                    type="text" 
                    id="kullanici_adi" 
                    name="kullanici_adi" 
                    placeholder="Kullanıcı adınızı girin" 
                    required
                    autocomplete="username"
                >
            </div>
            
            <div class="form-group">
                <label for="sifre">Şifre</label>
                <input 
                    type="password" 
                    id="sifre" 
                    name="sifre" 
                    placeholder="Şifrenizi girin" 
                    required
                    autocomplete="current-password"
                >
            </div>
            
            <button type="submit" class="btn btn-primary">Giriş Yap</button>
        </form>
        
        <!-- Ana Sayfaya Dön Linki -->
        <div class="login-footer">
            <a href="index.php">← Ana Sayfaya Dön</a>
        </div>
        
        <!-- Demo Kullanıcı Bilgileri -->
        <div class="demo-info">
            <strong>Demo Hesaplar:</strong><br>
            👤 admin / admin123<br>
            👨‍🍳 chef / chef123<br>
            👥 uye / uye123
        </div>
    </div>
</div>

</body>
</html>
