<?php
// ============================================
// tarif.php - Tarif Detay Sayfasi
// Premium tarifler giris gerektirir
// Her tarif yeni sayfada acilir
// ============================================

// Tarif ID kontrol
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Tarif verilerini dahil et
include 'tarifler.php';

// Tarif var mi kontrol et
if (!isset($tarifler[$id])) {
    $sayfaBasligi = 'Tarif Bulunamadi - Lezzet Dunyasi';
    include 'header.php';
    echo '<div class="error-page">';
    echo '<h1>Tarif Bulunamadi</h1>';
    echo '<p>Aradiginiz tarif mevcut degil.</p>';
    echo '<a href="index.php" class="btn btn-primary">Ana Sayfaya Don</a>';
    echo '</div>';
    include 'footer.php';
    exit;
}

$tarif = $tarifler[$id];
$sayfaBasligi = $tarif['ad'] . ' - Lezzet Dunyasi';
include 'header.php';

// Giris kontrolu: Premium tarif ve kullanici giris yapmamissa
if ($tarif['premium'] && !$girisYapildi) {
?>

<!-- Premium Tarif - Kilitli Icerik -->
<div class="locked-overlay">
    <div class="detail-image" style="max-width: 900px; margin: 0 auto 40px;">
        <img src="<?php echo $tarif['resim']; ?>" alt="<?php echo htmlspecialchars($tarif['ad']); ?>" style="filter: blur(8px); opacity: 0.5;">
    </div>
    
    <div class="locked-card">
        <span class="lock-icon">&#128274;</span>
        <h2><?php echo $tarif['ad']; ?></h2>
        <p>Bu tarif <strong>premium uyelere</strong> ozeldir.<br>Goruntulemek icin lutfen giris yapin.</p>
        <a href="login.php" class="btn btn-primary">Giris Yap</a>
    </div>
</div>

<?php
} else {
?>

<!-- Tarif Detayi -->
<div class="recipe-detail">
    <!-- Tarif Gorseli (Gercek Fotograf) -->
    <div class="detail-image">
        <img src="<?php echo $tarif['resim']; ?>" alt="<?php echo htmlspecialchars($tarif['ad']); ?>">
        <?php if ($tarif['premium']): ?>
            <span class="badge badge-premium">&#9733; Premium</span>
        <?php else: ?>
            <span class="badge badge-free">Ucretsiz</span>
        <?php endif; ?>
    </div>
    
    <!-- Tarif Basligi ve Meta Bilgi -->
    <div class="detail-header">
        <h1><?php echo $tarif['ad']; ?></h1>
        <div class="detail-meta">
            <span class="kategori"><?php echo $tarif['kategori']; ?></span>
            <span>Hazirlik Suresi: <?php echo $tarif['sure']; ?></span>
        </div>
    </div>
    
    <!-- Malzemeler -->
    <div class="detail-section">
        <h2>Malzemeler</h2>
        <ul class="ingredients-list">
            <?php foreach ($tarif['malzemeler'] as $malzeme): ?>
                <li><?php echo $malzeme; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- Hazirlanisi -->
    <div class="detail-section">
        <h2>Hazirlanisi</h2>
        <ol class="instructions-list">
            <?php foreach ($tarif['hazirlanis'] as $adim): ?>
                <li><?php echo $adim; ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
    
    <!-- YouTube Videosu -->
    <div class="detail-section">
        <h2>Video Tarif</h2>
        <div class="video-container">
            <iframe 
                src="<?php echo $tarif['youtube']; ?>" 
                title="<?php echo htmlspecialchars($tarif['ad']); ?> Tarifi" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                allowfullscreen>
            </iframe>
        </div>
    </div>
    
    <!-- Geri Don Butonu -->
    <a href="index.php" class="back-link">Ana Sayfaya Don</a>
</div>

<?php
}
include 'footer.php';
?>
