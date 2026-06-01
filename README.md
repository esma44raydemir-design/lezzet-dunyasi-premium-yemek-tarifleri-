# Lezzet Dünyası - Premium Yemek Tarifleri Portalı

**Lezzet Dünyası**, modern web standartlarına uygun olarak tasarlanmış, kullanıcı dostu ve premium görünümlü bir Türkçe yemek tarifleri platformudur. Bu proje, vize sınavında yapılan temel PHP üyelik yapısını geliştirerek, final projesi kapsamında estetik, modern ve kullanıcı odaklı bir arayüzle zenginleştirilerek hazırlanmıştır.

---

## 🌟 Proje Özellikleri

- **Modern ve Premium Arayüz**: Koyu tema (Dark Mode) tasarımı, cam efekti (Glassmorphism), pürüzsüz geçiş animasyonları ve göz yormayan modern tipografi (Poppins fontu, minimum 18px gövde boyutu).
- **Zengin Tarif Arşivi**: Tamamen gerçek yemek fotoğraflarıyla zenginleştirilmiş **20 adet özel Türk yemeği tarifi**.
- **Kategori Filtreleme**: Sayfa yenilenmeden dinamik olarak çalışan kategori filtreleme sistemi (Çorbalar, Ana Yemekler, Salatalar, Tatlılar vb.).
- **Detaylı Tarif Sayfaları**: Her tarifin kartına tıklandığında yeni bir sekmede (`target="_blank"`) açılan detay sayfası.
  - Malzeme listesi ve adım adım hazırlanış aşamaları.
  - Sayfa altına entegre edilmiş, YouTube üzerinden yüklenen tarif yapılış videoları (Responsive Video Container).
- **PHP Üye Giriş Kontrolü (Authentication)**: 
  - 10 adet tarif herkes tarafından görüntülenebilir (Ücretsiz).
  - 10 adet premium tarif ise yalnızca üye girişi yapmış kullanıcılar tarafından görüntülenebilir. Giriş yapmamış kullanıcılar doğrudan login sayfasına yönlendirilir veya bilgilendirme mesajı alır.
- **Responsive (Mobil Uyumlu) Tasarım**: Mobil cihazlarda mükemmel çalışan hamburger menü ve esnek ızgara (Grid) yapısı.

---

## 🔑 Demo Kullanıcı Bilgileri

Sitede test yapabilmeniz için önceden tanımlanmış 3 farklı rol ve kullanıcı hesabı bulunmaktadır:

| Rol | Kullanıcı Adı | Şifre |
| :--- | :--- | :--- |
| **Üye (Standart)** | `uye` | `uye123` |
| **Şef** | `chef` | `chef123` |
| **Yönetici (Admin)** | `admin` | `admin123` |

---

## 📂 Proje Klasör Yapısı

```text
YemekTarifleri/
├── css/
│   └── style.css          # Tüm projenin premium ve modern CSS tasarımları
├── görsel/
│   └── [Yemek Görselleri] # 20 adet yemeğin yerel yüksek çözünürlüklü fotoğrafları
├── footer.php             # Tekrarlanan dinamik alt bilgi alanı
├── header.php             # Hamburger menülü, session kontrollü navigasyon alanı
├── hakkimizda.php         # Şeflerimiz ve vizyonumuz sayfası
├── iletisim.php           # Harita destekli premium iletişim formu sayfası
├── index.php              # Dinamik filtrelemeli ana sayfa ve tarif kartları
├── login.php              # PHP tabanlı session/oturum açma ekranı
├── logout.php             # Oturum sonlandırma scripti
├── tarif.php              # Dinamik tarif detay ve YouTube video sayfası
├── tarifler.php           # 20 adet tarife ait tüm verilerin tutulduğu PHP dizisi
└── README.md              # Proje dökümantasyonu
```

---

## 🛠️ Kullanılan Teknolojiler

- **Backend Logic**: PHP (Oturum yönetimi, dinamik veri çekme, premium içerik yetkilendirme)
- **Frontend Tasarım**: HTML5, Vanilla CSS3 (Custom Properties/Değişkenler, Flexbox, CSS Grid, Glassmorphism, Keyframe Animations)
- **Dinamik İşlemler**: Vanilla JavaScript (Kategori filtreleme ve mobil menü etkileşimleri)
- **Tipografi & İkonlar**: Google Fonts (Poppins), FontAwesome (Sosyal medya ve arayüz ikonları)

---

## 🚀 Kurulum ve Çalıştırma

Projeyi yerel bilgisayarınızda çalıştırmak için aşağıdaki adımları takip edebilirsiniz:

1. **WampServer, XAMPP veya Laragon** gibi bir yerel PHP sunucu yazılımı kurun.
2. Bu proje klasörünü yerel sunucunuzun kök dizinine kopyalayın (Örn: `C:\wamp64\www\php_practies\YemekTarifleri`).
3. WampServer/XAMPP servislerini başlatın.
4. Tarayıcınızın adres çubuğuna şu adresi yazarak projeyi çalıştırın:
   ```text
   http://localhost/php_practies/YemekTarifleri/
   ```

---

## 👩‍🎓 Proje Amacı ve Final Kuralları
Bu proje, üniversite web programlama dersi **Final Ödevi** kapsamında geliştirilmiştir. Vize projesindeki PHP login ve oturum yönetimi kurallarına sadık kalınarak, modern tasarım ilkeleri (kullanılabilirlik, okunabilirlik, estetik) doğrultusunda sıfırdan hayata geçirilmiştir.
