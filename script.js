
// Öğrenci kartları
let kartlar = JSON.parse(localStorage.getItem("kartlar")) || {
    "1001": { bakiye: 100, gecmis: [] },
    "1002": { bakiye: 50, gecmis: [] },
    "1003": { bakiye: 0, gecmis: [] }
};

// Kafeterya ürünleri
const urunler = [
    {
        ad: "Tost",
        fiyat: 40,
        resim: "https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600"
    },
    {
        ad: "Hamburger",
        fiyat: 75,
        resim: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600"
    },
    {
        ad: "Çay",
        fiyat: 10,
        resim: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600"
    },
    {
        ad: "Kahve",
        fiyat: 30,
        resim: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600"
    },
    {
        ad: "Su",
        fiyat: 5,
        resim: "https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=600"
    },
    {
        ad: "Kek",
        fiyat: 25,
        resim: "https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600"
    }
];

// Ürünleri ekranda göster
function urunleriGoster(liste = urunler) {
    let alan = document.getElementById("urunler");
    alan.innerHTML = "";

    liste.forEach(function(urun) {
        alan.innerHTML += `
            <div class="urun">
                <img src="${urun.resim}" alt="${urun.ad}">
                <div class="urun-bilgi">
                    <h3>${urun.ad}</h3>
                    <p class="fiyat">${urun.fiyat} TL</p>
                    <button onclick="satinAl('${urun.ad}', ${urun.fiyat})">
                        Satın Al
                    </button>
                </div>
            </div>
        `;
    });

    if (liste.length === 0) {
        alan.textContent = "Aradığınız ürün bulunamadı.";
    }
}

// Ürün arama
function urunAra() {
    let aranan = document.getElementById("arama")
        .value.toLocaleLowerCase("tr-TR");

    let sonuc = urunler.filter(function(urun) {
        return urun.ad.toLocaleLowerCase("tr-TR")
            .includes(aranan);
    });

    urunleriGoster(sonuc);
}

// Seçili öğrenci kartı
function seciliKart() {
    let numara = document.getElementById("kart").value;
    return kartlar[numara];
}

// Hızlı bakiye tutarı seçme
function tutarSec(tutar) {
    document.getElementById("miktar").value = tutar;
}

// Verileri kaydet
function kaydet() {
    localStorage.setItem("kartlar", JSON.stringify(kartlar));
}

// Ekranı güncelle
function guncelle() {
    let secim = document.getElementById("kart");
    let kart = seciliKart();

    document.getElementById("bakiye").textContent =
        kart.bakiye.toFixed(2);

    document.getElementById("kartNo").textContent =
        "•••• " + secim.value;

    document.getElementById("ogrenciAdi").textContent =
        secim.options[secim.selectedIndex].text.split(" - ")[1];

    let tablo = document.getElementById("gecmis");
    tablo.innerHTML = "";

    if (kart.gecmis.length === 0) {
        tablo.innerHTML =
            '<tr><td colspan="3">Henüz işlem yapılmadı.</td></tr>';
    }

    kart.gecmis.forEach(function(islem) {
        let satir = document.createElement("tr");

        // Önceki siteden kalan işlemleri de göster
        if (typeof islem === "string") {
            let hucre = satir.insertCell();
            hucre.colSpan = 3;
            hucre.textContent = islem;
        } else {
            satir.insertCell().textContent = islem.tarih;
            satir.insertCell().textContent = islem.ad;

            let tutar = satir.insertCell();

            tutar.textContent =
                (islem.tutar > 0 ? "+" : "") +
                islem.tutar.toFixed(2) + " TL";

            tutar.className =
                islem.tutar > 0 ? "artis" : "azalis";
        }

        tablo.appendChild(satir);
    });

    document.getElementById("mesaj").textContent = "";
}

// Bakiye yükleme
function bakiyeYukle() {
    let miktar = Number(
        document.getElementById("miktar").value
    );

    miktar = Math.round(miktar * 100) / 100;

    if (!Number.isFinite(miktar) || miktar <= 0) {
        mesajGoster("Geçerli bir tutar giriniz!", false);
        return;
    }

    let kart = seciliKart();

    kart.bakiye = Math.round(
        (kart.bakiye + miktar) * 100
    ) / 100;

    islemEkle("Bakiye yükleme", miktar);

    kaydet();
    guncelle();

    mesajGoster("Bakiye başarıyla yüklendi.", true);

    document.getElementById("miktar").value = "";
}

// Satın alma
function satinAl(urun, fiyat) {
    let kart = seciliKart();

    if (kart.bakiye < fiyat) {
        mesajGoster("Yetersiz bakiye! Satış yapılamadı.", false);
        return;
    }

    kart.bakiye = Math.round(
        (kart.bakiye - fiyat) * 100
    ) / 100;

    islemEkle(urun + " satın alındı", -fiyat);

    kaydet();
    guncelle();

    mesajGoster(urun + " satışı başarıyla tamamlandı.", true);
}

// İşlem geçmişine ekle
function islemEkle(ad, tutar) {
    seciliKart().gecmis.unshift({
        tarih: new Date().toLocaleString("tr-TR"),
        ad: ad,
        tutar: tutar
    });
}

// Uyarı mesajı
function mesajGoster(metin, basarili) {
    let mesaj = document.getElementById("mesaj");

    mesaj.textContent = metin;
    mesaj.className = basarili ? "basarili" : "hata";
}

// Sayfa açıldığında çalıştır
urunleriGoster();
guncelle();
