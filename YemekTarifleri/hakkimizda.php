<?php
// ============================================
// hakkimizda.php - Hakkımızda Sayfası
// ============================================

$sayfaBasligi = 'Hakkımızda - Lezzet Dünyası';
include 'header.php';
?>

<!-- Sayfa İçeriği -->
<div class="container page-content">
    <h1>Hakkımızda</h1>
    <p class="subtitle">Türk mutfağının en özel lezzetlerini keşfedin</p>
    
    <!-- Giriş Bölümü -->
    <p>
        <strong>Lezzet Dünyası</strong>, 2024 yılında Türk mutfağına tutkuyla bağlı bir grup şef tarafından 
        kurulmuştur. Amacımız, nesilden nesile aktarılan geleneksel Türk mutfağı tariflerini dijital çağa 
        taşımak ve bu eşsiz lezzetleri herkesin sofralarına ulaştırmaktır.
    </p>
    <p>
        Anadolu'nun bereketli topraklarından ilham alarak, yüzlerce yıllık mutfak kültürümüzü modern 
        tekniklerle harmanlıyor ve sizlere unutulmaz tatlar sunuyoruz.
    </p>
    
    <!-- Özellik Kartları -->
    <div class="features-grid">
        <div class="feature-card">
            <span class="icon">📖</span>
            <h3>500+ Tarif</h3>
            <p>Profesyonel şeflerimiz tarafından özenle hazırlanmış ve test edilmiş yüzlerce tarif.</p>
        </div>
        <div class="feature-card">
            <span class="icon">👨‍🍳</span>
            <h3>Profesyonel Şefler</h3>
            <p>Alanında uzman, ödüllü şeflerimiz her tarifi bizzat hazırlayıp onaylıyor.</p>
        </div>
        <div class="feature-card">
            <span class="icon">⭐</span>
            <h3>Premium İçerik</h3>
            <p>Osmanlı saray mutfağından bölgesel lezzetlere, özel tariflere erişim imkânı.</p>
        </div>
    </div>
    
    <!-- Ekibimiz -->
    <h2 style="font-size: 2rem; margin-top: 60px; margin-bottom: 12px;">Ekibimiz</h2>
    <p>Lezzet Dünyası'nın arkasındaki yetenekli şeflerimizle tanışın.</p>
    
    <div class="team-grid">
        <!-- Şef 1 -->
        <div class="team-card">
            <div class="team-avatar" style="background: linear-gradient(135deg, #ff8c42, #ffd166);">
                👨‍🍳
            </div>
            <h3>Ahmet Yılmaz</h3>
            <p class="title">Baş Şef & Kurucu</p>
            <p>20 yılı aşkın deneyimiyle İstanbul'un en prestijli restoranlarında çalışmış, uluslararası mutfak ödülleri kazanmış bir usta.</p>
        </div>
        
        <!-- Şef 2 -->
        <div class="team-card">
            <div class="team-avatar" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                👩‍🍳
            </div>
            <h3>Elif Kaya</h3>
            <p class="title">Pastane Şefi</p>
            <p>Fransa'da pastacılık eğitimi almış, Türk tatlı kültürünü modern tekniklerle buluşturan yaratıcı bir şef.</p>
        </div>
        
        <!-- Şef 3 -->
        <div class="team-card">
            <div class="team-avatar" style="background: linear-gradient(135deg, #27ae60, #1e8449);">
                🧑‍🍳
            </div>
            <h3>Mehmet Demir</h3>
            <p class="title">Kebap Ustası</p>
            <p>Güneydoğu Anadolu mutfağında uzmanlaşmış, geleneksel mangal ve kebap tekniklerinin yaşayan efsanesi.</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
