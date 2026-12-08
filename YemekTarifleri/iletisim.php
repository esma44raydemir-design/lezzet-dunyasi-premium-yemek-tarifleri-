<?php
// ============================================
// iletisim.php - İletişim Sayfası
// ============================================

$sayfaBasligi = 'İletişim - Lezzet Dünyası';
include 'header.php';
?>

<!-- Sayfa İçeriği -->
<div class="container page-content">
    <h1>İletişim</h1>
    <p class="subtitle">Bizimle iletişime geçmekten çekinmeyin</p>
    
    <!-- İki Sütunlu Düzen -->
    <div class="contact-grid">
        <!-- Sol: İletişim Formu -->
        <div class="contact-form">
            <h2>Bize Yazın</h2>
            <form action="#" method="post">
                <div class="form-group">
                    <label for="ad">Ad Soyad</label>
                    <input type="text" id="ad" name="ad" placeholder="Adınızı ve soyadınızı girin" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-posta</label>
                    <input type="email" id="email" name="email" placeholder="E-posta adresinizi girin" required>
                </div>
                
                <div class="form-group">
                    <label for="konu">Konu</label>
                    <input type="text" id="konu" name="konu" placeholder="Mesajınızın konusu" required>
                </div>
                
                <div class="form-group">
                    <label for="mesaj">Mesaj</label>
                    <textarea id="mesaj" name="mesaj" placeholder="Mesajınızı buraya yazın..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Gönder</button>
            </form>
        </div>
        
        <!-- Sağ: İletişim Bilgileri -->
        <div class="contact-info-cards">
            <div class="contact-card">
                <span class="icon">📧</span>
                <h3>E-posta</h3>
                <p>info@lezzetdunyasi.com</p>
            </div>
            
            <div class="contact-card">
                <span class="icon">📞</span>
                <h3>Telefon</h3>
                <p>+90 212 555 01 23</p>
            </div>
            
            <div class="contact-card">
                <span class="icon">📍</span>
                <h3>Adres</h3>
                <p>İstanbul, Türkiye</p>
            </div>
            
            <div class="contact-card">
                <span class="icon">🕐</span>
                <h3>Çalışma Saatleri</h3>
                <p>Pazartesi - Cuma, 09:00 - 18:00</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
