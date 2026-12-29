<?php
require 'ortak.php';

yetki('ogrenci');

$q = $pdo->prepare(
    'SELECT k.*, u.ad, u.ogrenci_no, u.email
     FROM kartlar k
     JOIN uyeler u ON u.id = k.uye_id
     WHERE u.id = ?'
);

$q->execute([$_SESSION['uid']]);
$k = $q->fetch();

if (!$k) {
    exit('Öğrenci kartı bulunamadı.');
}
$ozet = $pdo->prepare(
    'SELECT
        COALESCE(SUM(CASE WHEN tutar > 0 THEN tutar ELSE 0 END), 0) AS yukleme,
        COALESCE(SUM(CASE WHEN tutar < 0 THEN -tutar ELSE 0 END), 0) AS harcama
     FROM hareketler
     WHERE kart_id = ?'
);

$ozet->execute([$k['id']]);
$sonuc = $ozet->fetch();
baslik('Hoş geldin, ' . $k['ad']);
?>

<style>
.profil-alani {
    display: grid;
    grid-template-columns: repeat(
        auto-fit, minmax(250px, 1fr)
    );
    gap: 20px;
    margin-bottom: 25px;
}

.profil-kutu {
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px #00000010;
}

.profil-simge {
    width: 70px;
    height: 70px;
    background: #217f59;
    color: white;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 32px;
    margin-bottom: 20px;
}

.profil-satir {
    padding: 12px 0;
    border-bottom: 1px solid #e0eae3;
    overflow-wrap: anywhere;
}

.profil-satir small {
    display: block;
    color: #60756a;
    margin-bottom: 5px;
}

.kart-alani {
    margin-bottom: 25px;
}
.ozet-alani {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.ozet-kutu {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 5px 20px #00000010;
    border-left: 5px solid #217f59;
    transition: transform 0.3s ease;
}

.ozet-kutu:hover {
    transform: translateY(-5px);
}

.ozet-kutu small {
    color: #60756a;
    font-size: 15px;
}

.ozet-kutu h2 {
    margin: 12px 0 0;
    color: #217f59;
}

.ozet-harcama {
    border-left-color: #c0392b;
}

.ozet-harcama h2 {
    color: #c0392b;
}

@media (max-width: 760px) {
    .ozet-alani {
        grid-template-columns: 1fr;
        gap: 12px;
    }
}
</style>

<div class="kart-alani" style="display:flex;flex-wrap:wrap;gap:20px;align-items:center;">

    <div style="flex:1;min-width:240px;">
        <?php kart($k); ?>
    </div>

    <div style="background:white;padding:25px;border-radius:20px;text-align:center;">

        <h3>QR Kodlu Kartım</h3>

        <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=KAMPUS-KART-<?= (int)$k['id'] ?>"
            width="150"
            height="150"
            alt="Kampüs Kart QR kodu"
        >

        <p>Kart No: #<?= e($k['id']) ?></p>

        <small>Kasiyere kart kodunu göster.</small>

    </div>

</div>
<div class="ozet-alani">

    <div class="ozet-kutu">
        <small>💳 Mevcut Bakiye</small>
        <h2><?= para($k['bakiye']) ?></h2>
    </div>

    <div class="ozet-kutu">
        <small>📈 Toplam Yükleme</small>
        <h2><?= para($sonuc['yukleme']) ?></h2>
    </div>

    <div class="ozet-kutu ozet-harcama">
        <small>🛒 Toplam Harcama</small>
        <h2><?= para($sonuc['harcama']) ?></h2>
    </div>

</div>
<div class="profil-alani">

    <div class="profil-kutu" id="profil">
        <div class="profil-simge">👤</div>

        <h2>Profilim</h2>

        <div class="profil-satir">
            <small>Ad Soyad</small>
            <strong><?= e($k['ad']) ?></strong>
        </div>

        <div class="profil-satir">
            <small>Öğrenci Numarası</small>
            <strong><?= e($k['ogrenci_no']) ?></strong>
        </div>

        <div class="profil-satir">
            <small>E-posta</small>
            <strong><?= e($k['email']) ?></strong>
        </div>
    </div>

    <div class="profil-kutu">
        <div class="profil-simge">💳</div>

        <h2>Kart Bilgilerim</h2>

        <div class="profil-satir">
            <small>Kart Numarası</small>
            <strong>#<?= e($k['id']) ?></strong>
        </div>

        <div class="profil-satir">
            <small>Mevcut Bakiye</small>
            <strong><?= para($k['bakiye']) ?></strong>
        </div>

        <div class="profil-satir">
            <small>Hesap Türü</small>
            <strong>Öğrenci</strong>
        </div>
    </div>

</div>

<?php
menu($pdo);
gecmis($pdo, $k['id']);
son();
?>