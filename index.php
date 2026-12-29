<?php
require 'ortak.php';

if (isset($_SESSION['uid'])) {
    git($_SESSION['rol'] === 'kasiyer'
        ? 'kasiyer.php' : 'ogrenci.php');
}

baslik('Kampüs Kafe’ye hoş geldiniz');
?>

<style>
.karsilama {
    background: linear-gradient(
        90deg,
        rgba(10,45,30,0.95),
        rgba(10,45,30,0.45)
    ), url('images/kahve.jpg') center/cover;
    color: white;
    padding: 65px 30px;
    border-radius: 24px;
    min-height: 350px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.karsilama h2 {
    font-size: clamp(32px, 5vw, 52px);
    margin: 15px 0;
}

.karsilama p {
    font-size: 18px;
    line-height: 1.7;
    max-width: 550px;
}

.etiket {
    color: #b9efce;
    font-size: 14px;
    letter-spacing: 3px;
    font-weight: bold;
}

.butonlar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
}

.butonlar a {
    padding: 15px 30px;
    transition: transform .3s;
}

.bilgi-kutulari {
    display: grid;
    grid-template-columns: repeat(
        auto-fit, minmax(190px, 1fr)
    );
    gap: 18px;
    margin: 25px 0;
}

.bilgi-kutu {
    background: white;
    padding: 25px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 5px 20px #0000000d;
    transition: transform .3s;
}

.bilgi-kutu:hover,
.butonlar a:hover {
    transform: translateY(-5px);
}

.bilgi-kutu span {
    font-size: 36px;
}

.bilgi-kutu p {
    color: #60756a;
    line-height: 1.6;
}

.nasil-calisir {
    padding: 30px;
    text-align: center;
}

.adim-numara {
    background: #217f59;
    color: white;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    margin: auto;
    font-weight: bold;
}

@media(max-width:600px) {
    .karsilama {
        padding: 30px 20px;
    }

    .bilgi-kutulari {
        grid-template-columns: 1fr;
    }
}

@media(prefers-reduced-motion:reduce) {
    .bilgi-kutu,
    .butonlar a {
        transition: none;
    }

    .bilgi-kutu:hover,
    .butonlar a:hover {
        transform: none;
    }
}
</style>

<section class="karsilama">

    <div class="etiket">
        KAMPÜS KAFE
    </div>

    <h2>Kampüs hayatına<br>lezzet kat.</h2>

    <p>
        Kahveni al, arkadaşlarınla buluş.
        Kampüs Kart ile bakiyeni yönet,
        harcamalarını kolayca takip et.
    </p>

    <div class="butonlar">
        <a class="btn" href="giris.php">
            Giriş Yap
        </a>

        <a class="btn secondary" href="kayit.php">
            Hesap Oluştur
        </a>
    </div>

</section>

<div class="bilgi-kutulari">

    <div class="bilgi-kutu">
        <span>💳</span>
        <h3>Dijital Kampüs Kart</h3>
        <p>Bakiyeni istediğin zaman görüntüle.</p>
    </div>

    <div class="bilgi-kutu">
        <span>⚡</span>
        <h3>Hızlı Ödeme</h3>
        <p>Kampüs Kart bakiyenle alışveriş yap.</p>
    </div>

    <div class="bilgi-kutu">
        <span>📊</span>
        <h3>Harcama Takibi</h3>
        <p>Geçmiş işlemlerini tek panelden incele.</p>
    </div>

    <div class="bilgi-kutu">
        <span>📱</span>
        <h3>Mobil Uyumlu</h3>
        <p>Telefonundan kolayca erişim sağla.</p>
    </div>

</div>

<?php menu($pdo); ?>

<section class="nasil-calisir">

    <h2>Nasıl Çalışır?</h2>

    <div class="bilgi-kutulari">

        <div class="bilgi-kutu">
            <div class="adim-numara">1</div>
            <h3>Hesap Oluştur</h3>
            <p>Öğrenci bilgilerinle kayıt ol.</p>
        </div>

        <div class="bilgi-kutu">
            <div class="adim-numara">2</div>
            <h3>Bakiye Yükle</h3>
            <p>Kasiyer aracılığıyla kartına bakiye yükle.</p>
        </div>

        <div class="bilgi-kutu">
            <div class="adim-numara">3</div>
            <h3>Alışveriş Yap</h3>
            <p>Menüden ürününü seç ve kartınla öde.</p>
        </div>

    </div>

</section>

<?php son(); ?>