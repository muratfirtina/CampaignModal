# Kampanya Modal Eklentisi Pro v3.0

WordPress ve WooCommerce için profesyonel kampanya modal eklentisi. Yüklediğiniz görsellerdeki gibi etkileyici kampanya modalları oluşturun.

## ✨ Özellikler

### 🎨 Tasarım & Görsellik
- **5 Hazır Şablon**: Profesyonel olarak tasarlanmış, animasyonlu SVG arka planlar
- **Özel Arka Plan Yükleme**: Kendi tasarımınızı yükleyebilme
- **3 Modal Pozisyon Seçeneği**: Üst, orta veya alt konumlandırma
- **Responsive Tasarım**: Tüm cihazlarda mükemmel görünüm
- **Animasyonlu Geçişler**: Smooth açılma ve kapanma efektleri

### 📝 İçerik Yönetimi
- **Zengin Metin Editörü**: TinyMCE ile tam özellikli içerik düzenleme
- **Örnek Mesaj Şablonları**: Tek tıkla hazır kampanya mesajları
- **Görsel Ürün Seçimi**: Thumbnail'lı ürün kartları ile kolay seçim
- **Otomatik İndirim Hesaplama**: Ürün indirim oranları otomatik gösterilir

### ⚙️ Gelişmiş Ayarlar
- **2 Gösterim Modu**:
  - Her Ziyarette Göster: Modal her sayfa yüklemesinde açılır
  - Sadece Bir Kez Göster: Cookie ile kontrol, bir kez gösterilir
- **"Bir Daha Gösterme" Seçeneği**: Kullanıcılar modalı kapatabilir
- **Sayfa Filtreleme**: Belirli sayfalarda gösterme seçeneği
- **Mobil Kontrol**: Sadece masaüstünde gösterme seçeneği
- **Otomatik Kapanma**: İsteğe bağlı zamanlayıcı

### 🛍️ WooCommerce Entegrasyonu
- **Ürün Görsel ve Bilgileri**: Otomatik ürün resmi, isim ve fiyat gösterimi
- **İndirim Gösterimi**: İndirimsiz ve indirimli fiyat karşılaştırması
- **İndirim Rozeti**: Otomatik hesaplanan indirim oranı rozetleri
- **Direkt Ürün Bağlantıları**: Ürünlere direkt geçiş

## 📦 Kurulum

1. Eklenti klasörünü `/wp-content/plugins/` dizinine yükleyin
2. WordPress admin panelinden eklentiyi etkinleştirin
3. WooCommerce'in kurulu ve aktif olduğundan emin olun
4. Sol menüden "Kampanya Modal" sekmesine gidin

## 🚀 Kullanım

### Adım 1: Genel Ayarlar
1. **Kampanya Mesajı**: TinyMCE editörü ile kampanyanızı yazın
2. **Örnek Mesajlar**: Hazır şablonlardan birini seçerek hızlıca başlayın

### Adım 2: Tasarım & Şablonlar
1. **5 Hazır Şablon**:
   - Turuncu Gradient (Efsane Kasım teması)
   - Kırmızı Işıltı (İndirim kodu teması)
   - Mavi Professional
   - Mor Lüks
   - Yeşil Fresh
2. **Özel Arka Plan**: "Görsel Seç" butonu ile kendi tasarımınızı yükleyin
3. **Modal Pozisyonu**: Üst, orta veya alt pozisyon seçin

### Adım 3: Ürün Seçimi
1. Kampanyada gösterilecek ürünleri görsel kartlardan seçin
2. Ürün resimleri, isimleri ve fiyatları otomatik gösterilir
3. İndirimli ürünlerde % oranı otomatik hesaplanır

### Adım 4: Gösterim Ayarları
1. **Gösterim Sıklığı**:
   - Her Ziyarette Göster: Her sayfa yüklemesinde modal açılır
   - Sadece Bir Kez Göster: Cookie ile kontrol, kullanıcı "bir daha gösterme" seçebilir
2. **Otomatik Kapanma**: İsteğe bağlı saniye cinsinden süre
3. **Cihaz Ayarı**: Mobilde gizleme seçeneği
4. **Sayfa Seçimi**: Modalın hangi sayfalarda gösterileceğini seçin

### Adım 5: Kaydet
"Ayarları Kaydet" butonuna tıklayın ve "Önizleme" ile sonucu görün.

## 🎯 Örnek Kullanım Senaryoları

### Senaryo 1: Efsane Kasım Kampanyası
```
- Şablon: Turuncu Gradient
- Mesaj: "🎉 10. Yıla Özel Efsane Kasım! Televizyonlarda sepette %10 Net İndirim"
- Ürünler: TV kategorisinden seçilen ürünler
- Gösterim: Her ziyarette göster, 10 saniye sonra otomatik kapan
```

### Senaryo 2: İndirim Kodu Kampanyası
```
- Şablon: Kırmızı Işıltı
- Mesaj: "🔥 İNDİRİM KODU: SELAM100 - İlk alışverişinize özel 100 TL indirim"
- Ürünler: Yeni ürünler
- Gösterim: Sadece bir kez göster, anasayfada
```

### Senaryo 3: Premium Ürün Tanıtımı
```
- Şablon: Mor Lüks
- Mesaj: "💎 Premium Ürünler - Seçili ürünlerde %25 indirim"
- Ürünler: Premium kategori
- Gösterim: Her ziyarette göster, sadece masaüstü
```

## 🔧 Klavye Kısayolları (Admin Panel)

- `Ctrl/Cmd + S`: Ayarları kaydet
- `Ctrl/Cmd + 1-4`: Sekmeler arası geçiş

## 🐛 Debug Modu

Modalın neden görünmediğini test etmek için URL'ye `?kampanya_debug=1` ekleyin:
```
https://siteniz.com/?kampanya_debug=1
```
Bu mod cookie'yi siler ve console'da debug bilgileri gösterir.

## 📱 Responsive Özellikler

- **Masaüstü**: Tam genişlik modal, yatay slider
- **Tablet**: Orta genişlik, yatay slider
- **Mobil**: Tam genişlik, dikey scroll

## 🎨 Özelleştirme

### CSS ile Özelleştirme
`style.css` dosyasını düzenleyerek renk, font ve boyutları özelleştirebilirsiniz.

### Hazır Şablon Ekleme
`assets/backgrounds/` klasörüne yeni SVG dosyaları ekleyip `kampanya-modal.php` dosyasındaki `$sablonlar` array'ini güncelleyin.

## ⚠️ Gereksinimler

- WordPress 5.0+
- WooCommerce 5.0+
- PHP 7.4+

## 📄 Dosya Yapısı

```
kampanya-modal-eklentisiv2/
├── kampanya-modal.php          # Ana plugin dosyası
├── admin-page.php              # Admin panel
├── style.css                   # Frontend stilleri
├── script.js                   # Frontend JavaScript
├── assets/
│   ├── admin-style.css        # Admin panel stilleri
│   ├── admin-script.js        # Admin panel JavaScript
│   └── backgrounds/           # Hazır şablonlar
│       ├── template1.svg
│       ├── template2.svg
│       ├── template3.svg
│       ├── template4.svg
│       └── template5.svg
└── README.md                   # Bu dosya
```

## 🔄 Güncelleme Notları (v3.0)

### Yeni Özellikler
- ✅ 5 profesyonel hazır şablon
- ✅ Özel arka plan yükleme
- ✅ Modal pozisyon seçimi
- ✅ Görsel ürün seçimi
- ✅ Zengin metin editörü
- ✅ Gösterim sıklığı kontrolü
- ✅ "Bir daha gösterme" özelliği
- ✅ Otomatik indirim hesaplama
- ✅ Responsive tasarım iyileştirmeleri
- ✅ Animasyonlu geçişler
- ✅ Debug modu

### İyileştirmeler
- Admin panel tamamen yenilendi
- Tab sistemi eklendi
- Klavye kısayolları eklendi
- Form validasyonu eklendi
- Loading state'leri eklendi
- Accessibility iyileştirmeleri

## 🆘 Destek

Sorunlarınız için:
1. Debug modunu aktif edin
2. Browser console'u kontrol edin
3. WooCommerce ve WordPress versiyonlarını kontrol edin

## 📝 Lisans

Bu eklenti GPL v2 veya üzeri lisansı altında lisanslanmıştır.

## 👨‍💻 Geliştirici

Murat Fırtına

---

**Not**: Eklentiyi kullanmadan önce mutlaka yedek alın ve test ortamında deneyin.
