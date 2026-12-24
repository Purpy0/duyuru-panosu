<?php
require_once "ayarlar.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sorgu = $db->prepare("SELECT * FROM duyurular WHERE id = ?");
$sorgu->execute([$id]);
$duyuru = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$duyuru) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    $kategori = $_POST['kategori'];
    $tarih = $_POST['yayin_tarihi'];
    $sabitlendi = isset($_POST['sabitlendi']) ? 1 : 0;

    $guncelle = $db->prepare("UPDATE duyurular SET baslik=?, icerik=?, kategori=?, yayin_tarihi=?, sabitlendi=? WHERE id=?");
    $guncelle->execute([$baslik, $icerik, $kategori, $tarih, $sabitlendi, $id]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Duyuru Düzenle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 650px;">
    <h3 class="mb-3">Duyuru Düzenle</h3>
    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" name="baslik" class="form-control" value="<?= htmlspecialchars($duyuru['baslik']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <?php
                $kategoriler = ["Genel", "Önemli", "Ders", "Etkinlik"];
                foreach ($kategoriler as $k) {
                    $secili = ($duyuru['kategori'] === $k) ? "selected" : "";
                    echo "<option value='$k' $secili>$k</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Yayın Tarihi</label>
            <input type="date" name="yayin_tarihi" class="form-control" value="<?= htmlspecialchars($duyuru['yayin_tarihi']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">İçerik</label>
            <textarea name="icerik" rows="4" class="form-control" required><?= htmlspecialchars($duyuru['icerik']) ?></textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="sabitlendi" id="sabit" <?= $duyuru['sabitlendi'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="sabit">Panonun en üstüne sabitle</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Güncelle</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </div>
    </form>
</div>
</body>
</html>