<?php
require 'ortak.php';

yetki('ogrenci');

$msg = '';
$basarili = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf();

    $eski = $_POST['eski'] ?? '';
    $yeni = $_POST['yeni'] ?? '';
    $tekrar = $_POST['tekrar'] ?? '';

    $q = $pdo->prepare(
        'SELECT sifre FROM uyeler WHERE id = ?'
    );

    $q->execute([$_SESSION['uid']]);
    $uye = $q->fetch();

    if (!$uye || !password_verify($eski, $uye['sifre'])) {

        $msg = 'Mevcut şifreniz yanlış.';

    } elseif (strlen($yeni) < 8 || strlen($yeni) > 72) {

        $msg = 'Yeni şifre 8-72 bayt arasında olmalıdır.';

    } elseif ($yeni !== $tekrar) {

        $msg = 'Yeni şifreler eşleşmiyor.';

    } elseif ($eski === $yeni) {

        $msg = 'Yeni şifreniz eski şifrenizden farklı olmalıdır.';

    } else {

        $q = $pdo->prepare(
            'UPDATE uyeler SET sifre = ? WHERE id = ?'
        );

        $q->execute([
            password_hash($yeni, PASSWORD_DEFAULT),
            $_SESSION['uid']
        ]);

        session_regenerate_id(true);

        $msg = 'Şifreniz başarıyla değiştirildi.';
        $basarili = true;
    }
}

baslik('Şifremi Değiştir');
?>

<style>
.sifre-kutu {
    max-width: 500px;
    margin: 30px auto;
    padding: 30px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 20px #00000010;
}

.sifre-kutu label {
    display: block;
    margin-bottom: 18px;
}

.sifre-kutu input {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #d4e3da;
    border-radius: 10px;
}

.sifre-kutu button {
    width: 100%;
    background: #217f59;
    color: white;
    padding: 14px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}

.sifre-kutu button:hover {
    background: #165c40;
}

.sifre-mesaj {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.sifre-basarili {
    background: #e0f5e7;
    color: #217f59;
}

.sifre-hata {
    background: #ffe5e5;
    color: #b32626;
}
</style>

<div class="sifre-kutu">

    <h2>🔒 Şifremi Değiştir</h2>

    <p>Hesabınızın güvenliği için güçlü bir şifre belirleyin.</p>

    <?php if ($msg !== ''): ?>

        <div class="sifre-mesaj <?= $basarili ? 'sifre-basarili' : 'sifre-hata' ?>">
            <?= e($msg) ?>
        </div>

    <?php endif; ?>

    <form method="post">

        <?php hidden(); ?>

        <label>
            Mevcut şifre
            <input type="password" name="eski"
                autocomplete="current-password" required>
        </label>

        <label>
            Yeni şifre
            <input type="password" name="yeni"
                autocomplete="new-password"
                minlength="8" maxlength="72" required>
        </label>

        <label>
            Yeni şifre tekrar
            <input type="password" name="tekrar"
                autocomplete="new-password"
                minlength="8" maxlength="72" required>
        </label>

        <button type="submit">Şifreyi Güncelle</button>

    </form>

    <p>
        <a href="ogrenci.php">← Öğrenci paneline dön</a>
    </p>

</div>

<?php son(); ?>