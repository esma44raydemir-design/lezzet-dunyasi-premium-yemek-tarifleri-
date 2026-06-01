<?php
// ============================================
// index.php - Ana Sayfa
// 20 Türk yemek tarifi listesi (gerçek fotoğraflarla)
// ============================================

$sayfaBasligi = 'Lezzet Dünyası - Premium Yemek Tarifleri';
include 'header.php';
include 'tarifler.php';

// Tüm kategorileri bul
$kategoriler = array_unique(array_column($tarifler, 'kategori'));
sort($kategoriler);
?>

<!-- Hero Bölümü -->
<section class="hero">
    <h1>Lezzet Dünyası</h1>
    <p>Premium Türk Mutfağı Tarifleri</p>
    <?php if (!$girisYapildi): ?>
        <a href="login.php" class="btn btn-primary">&#10024; Premium Tariflere Erişin</a>
    <?php else: ?>
        <p style="color: var(--accent-secondary); font-weight: 500;">&#127881; Premium üye olarak tüm tariflere erişebilirsiniz!</p>
    <?php endif; ?>
</section>

<!-- Kategori Filtreleri -->
<section class="filter-section">
    <div class="filter-buttons">
        <button class="filter-btn active" onclick="filtrele('Tümü')">Tümü</button>
        <?php foreach ($kategoriler as $kat): ?>
            <button class="filter-btn" onclick="filtrele('<?php echo $kat; ?>')"><?php echo $kat; ?></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- Tarifler Grid -->
<section class="recipe-section">
    <h2 class="section-title">Tüm Tarifler</h2>
    <div class="recipe-grid">
        <?php foreach ($tarifler as $id => $tarif): ?>
            <a href="tarif.php?id=<?php echo $id; ?>" 
               class="recipe-card" 
               data-kategori="<?php echo $tarif['kategori']; ?>"
               target="_blank"
            >
                <!-- Kart Görseli (Gerçek Fotoğraf) -->
                <div class="card-image">
                    <img src="<?php echo $tarif['resim']; ?>" alt="<?php echo htmlspecialchars($tarif['ad']); ?>" loading="lazy">
                    <?php if ($tarif['premium']): ?>
                        <span class="badge badge-premium">&#9733; Premium</span>
                    <?php else: ?>
                        <span class="badge badge-free">Ücretsiz</span>
                    <?php endif; ?>
                </div>
                
                <!-- Kart İçeriği -->
                <div class="card-content">
                    <h3 class="card-title"><?php echo $tarif['ad']; ?></h3>
                    <p class="card-desc"><?php echo $tarif['aciklama']; ?></p>
                    <div class="card-meta">
                        <span class="kategori"><?php echo $tarif['kategori']; ?></span>
                        <span><?php echo $tarif['sure']; ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Kategori Filtreleme Scripti -->
<script>
function filtrele(kategori) {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent === kategori) {
            btn.classList.add('active');
        }
    });
    
    document.querySelectorAll('.recipe-card').forEach(card => {
        if (kategori === 'Tümü' || card.getAttribute('data-kategori') === kategori) {
            card.classList.remove('hidden');
            card.style.display = '';
        } else {
            card.classList.add('hidden');
            card.style.display = 'none';
        }
    });
}
</script>

<?php include 'footer.php'; ?>
