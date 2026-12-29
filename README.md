# ☕ Kampüs Kafe – Öğrenci Kartı Ödeme Sistemi

## 📌 Projenin Amacı

Kampüs Kafe, üniversite öğrencilerinin kafeterya alışverişlerini dijital öğrenci kartı üzerinden gerçekleştirebilmeleri amacıyla geliştirilmiş bir web projesidir. Öğrenciler bakiyelerini ve harcamalarını takip edebilir, kasiyerler ise bakiye yükleme ve ödeme işlemlerini gerçekleştirebilir.

## 🎯 Projenin Özellikleri

- Öğrenci kayıt ve giriş sistemi
- Öğrenci ve kasiyer panelleri
- Dijital öğrenci kartı
- QR kodlu öğrenci kartı
- Bakiye yükleme ve ödeme işlemleri
- Yetersiz bakiye kontrolü
- İşlem geçmişi
- Öğrenci profil bilgileri
- Fotoğraflı kafe menüsü
- Ürün arama ve kategori filtreleme
- Şifre değiştirme
- Mobil uyumlu tasarım
- Animasyonlu yan panel

## 💻 Kullanılan Teknolojiler

| Teknoloji | Kullanım Amacı |
|---|---|
| HTML | Web sayfalarının yapısını oluşturmak |
| CSS | Sayfa tasarımı, renkler ve animasyonlar |
| JavaScript | Etkileşimli butonlar ve yan panel |
| PHP | Kayıt, giriş ve ödeme işlemleri |
| MySQL | Kullanıcı ve işlem bilgilerinin saklanması |
| phpMyAdmin | Veritabanı yönetimi |
| cPanel | Sitenin yayınlanması ve dosya yönetimi |

## 📁 Dosya Yapısı

- `index.php` – Ana sayfa
- `giris.php` – Kullanıcı giriş sayfası
- `kayit.php` – Öğrenci kayıt sayfası
- `ogrenci.php` – Öğrenci paneli
- `kasiyer.php` – Kasiyer paneli
- `islem.php` – Bakiye ve ödeme işlemleri
- `ortak.php` – Ortak fonksiyonlar ve sayfa bileşenleri
- `baglanti.php` – Veritabanı bağlantısı
- `sifre.php` – Şifre değiştirme
- `cikis.php` – Oturum kapatma
- `style.css` – Tasarım kodları
- `script.js` – JavaScript kodları
- `database.sql` – Veritabanı yapısı
- `images/` – Ürün görselleri

## 🗃️ Veritabanı

Projede dört temel veritabanı tablosu bulunmaktadır.

| Tablo | Açıklama |
|---|---|
| uyeler | Kullanıcı bilgileri |
| kartlar | Öğrenci kartları ve bakiyeler |
| hareketler | Ödeme ve bakiye yükleme geçmişi |
| urunler | Kafe ürünleri ve fiyatları |

## 🔐 Güvenlik

- Kullanıcı şifrelerinin `password_hash()` ile saklanması
- Öğrenci ve kasiyer yetkilerinin kontrol edilmesi
- PDO ile parametreli SQL sorgularının kullanılması
- CSRF koruması
- Form bilgilerinin doğrulanması
- Gerçek veritabanı şifrelerinin GitHub üzerinde paylaşılmaması

## ⚙️ Kurulum

1. Proje dosyalarını bilgisayarınıza indirin.
2. MySQL üzerinden bir veritabanı oluşturun.
3. `database.sql` dosyasını phpMyAdmin üzerinden içe aktarın.
4. `baglanti.php` dosyasına kendi veritabanı bilgilerinizi girin.
5. Projeyi PHP destekleyen bir sunucuda çalıştırın.

## 🌐 Canlı Site

https://ozgebydr.site/



Bu proje eğitim amaçlı geliştirilmiş olup gerçek bir finansal ödeme sistemi değildir.
