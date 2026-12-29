<?php
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Lax']); session_start();
require __DIR__.'/baglanti_1.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function token(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf(){if(!hash_equals(token(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Geçersiz istek.');}}
function hidden(){echo '<input type="hidden" name="csrf" value="'.e(token()).'">';}
function git($url){header('Location: '.$url);exit;}
function yetki($rol){if(($_SESSION['rol']??'')!==$rol){git('giris.php');}}
function para($n){return number_format((float)$n,2,',','.').' TL';}
function baslik($title){?><!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> | Kampüs Kafe</title><link rel="stylesheet" href="style.css?v=5"></head><body><header><button id="toggle" aria-label="Menüyü aç" aria-expanded="false">☰</button><a class="brand" href="index.php">☕ Kampüs Kafe</a><span>Öğrenci Kartı Ödeme Sistemi</span></header><aside id="sidebar"><a href="index.php">⌂ Ana sayfa</a><?php if(isset($_SESSION['uid'])){?><a href="<?= $_SESSION['rol']==='kasiyer'?'kasiyer.php':'ogrenci.php'?>">▣ <?= $_SESSION['rol']==='kasiyer' ? 'Kasiyer Paneli' : 'Öğrenci Paneli' ?></a><a href="#menu">☕ Kafe menüsü</a><a href="#hareketler">↻ İşlem geçmişi</a><?php if (($_SESSION['rol'] ?? '') === 'ogrenci'): ?>
<a href="sifre.php">🔒 Şifremi Değiştir</a>
<?php endif; ?>
<form method="post" action="cikis.php"><?php hidden();?><button>Çıkış yap</button></form><?php }else{?><a href="giris.php">Giriş yap</a><a href="kayit.php">Üye ol</a><?php }?></aside><main><h1><?=e($title)?></h1><?php }
function son(){?><footer>© <?=date('Y')?> Kampüs Kafe · Öğrenci kartı sistemi<br>Yardım için kafe görevlisine başvurun.</footer></main><script src="/script.js?v=3"></script></body></html><?php }
function menu($pdo) {

    $resimler = [
        'Tost' => 'tost.jpg',
        'Çay' => 'cay.jpg',
        'Hamburger' => 'menu.jpg',
        'Kahve' => 'kahve.jpg',
        'Su' => 'su.jpg',
        'Sandviç' => 'sandvic.jpg'
    ];

    $icecekler = ['Çay', 'Kahve', 'Su'];

    echo '<section id="menu">

    <h2>Kafe Menüsü</h2>

    <input type="search"
        id="urunAra"
        placeholder="🔍 Ürün ara..."
        oninput="urunFiltrele()"
        style="width:100%;margin-bottom:15px;padding:14px;">

    <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">

        <button type="button" onclick="kategoriSec(\'tumu\')">
            Tümü
        </button>

        <button type="button" onclick="kategoriSec(\'yiyecek\')">
            Yiyecekler
        </button>

        <button type="button" onclick="kategoriSec(\'icecek\')">
            İçecekler
        </button>

    </div>

    <div class="urunler" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:15px;">';

    foreach ($pdo->query('SELECT * FROM urunler') as $u) {

        $resim = $resimler[$u['ad']] ?? '';

        $kategori = in_array($u['ad'], $icecekler)
            ? 'icecek' : 'yiyecek';

        echo '<article class="menu-urun"
            data-ad="' . e($u['ad']) . '"
            data-kategori="' . $kategori . '"
            style="text-align:center;overflow:hidden;">';

        if ($resim !== '') {

            echo '<img class="urun-resim"
                style="width:100%;max-width:220px;height:140px;object-fit:cover;border-radius:12px;"
                src="images/' . e($resim) . '"
                alt="' . e($u['ad']) . '">';
        }

        echo '<h3>' . e($u['ad']) . '</h3>
            <strong style="color:#217f59;">'
            . para($u['fiyat']) .
            '</strong>
        </article>';
    }

    echo '</div>

    <p id="urunYok" style="display:none;text-align:center;padding:20px;">
        Aradığınız ürün bulunamadı.
    </p>

    </section>

    <script>

    let seciliKategori = "tumu";

    function kategoriSec(kategori) {
        seciliKategori = kategori;
        urunFiltrele();
    }

    function urunFiltrele() {

        let arama = document
            .getElementById("urunAra")
            .value.toLocaleLowerCase("tr-TR").trim();

        let urunler = document.querySelectorAll(".menu-urun");

        let bulunan = 0;

        urunler.forEach(function(urun) {

            let ad = urun.dataset.ad.toLocaleLowerCase("tr-TR");

            let kategori = urun.dataset.kategori;

            let uygun =
                ad.includes(arama) &&
                (seciliKategori === "tumu" ||
                 kategori === seciliKategori);

            urun.style.display = uygun ? "" : "none";

            if (uygun) bulunan++;

        });

        document.getElementById("urunYok").style.display =
            bulunan === 0 ? "block" : "none";
    }

    </script>';
}
function gecmis($pdo,$id){$q=$pdo->prepare('SELECT * FROM hareketler WHERE kart_id=? ORDER BY id DESC LIMIT 100');$q->execute([$id]);echo '<section id="hareketler"><h2>İşlem geçmişi</h2><div class="scroll"><table><thead><tr><th>Tarih</th><th>İşlem</th><th>Tutar</th><th>Kalan</th></tr></thead><tbody>';foreach($q as $h){echo '<tr><td>'.e($h['tarih']).'</td><td>'.e($h['aciklama']).'</td><td class="'.($h['tutar']<0?'minus':'plus').'">'.para($h['tutar']).'</td><td>'.para($h['kalan']).'</td></tr>';}echo '</tbody></table></div></section>';}
function kart($k){echo '<div class="bankcard"><span>KAMPÜS CARD</span><div class="chip"></div><small>Kullanılabilir bakiye</small><h2>'.para($k['bakiye']).'</h2><div>'.e($k['ad']).' · #'.e($k['id']).'</div></div>';}
