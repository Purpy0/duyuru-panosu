<?php
require_once "ayarlar.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    $kategori = $_POST['kategori'];
    $tarih = $_POST['yayin_tarihi'];
    $sabitlendi = isset($_POST['sabitlendi']) ? 1 : 0;

    $ekle = $db->prepare("INSERT INTO duyurular (baslik, icerik, kategori, yayin_tarihi, sabitlendi) VALUES (?, ?, ?, ?, ?)");
    $ekle->execute([$baslik, $icerik, $kategori, $tarih, $sabitlendi]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Duyuru Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 650px;">
    <h3 class="mb-3">Yeni Duyuru Ekle</h3>
    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" name="baslik" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="Genel">Genel</option>
                <option value="Önemli">Önemli</option>
                <option value="Ders">Ders</option>
                <option value="Etkinlik">Etkinlik</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Yayın Tarihi</label>
            <input type="date" name="yayin_tarihi" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">İçerik</label>
            <textarea name="icerik" rows="4" class="form-control" required></textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="sabitlendi" id="sabit">
            <label class="form-check-label" for="sabit">Panonun en üstüne sabitle</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Kaydet</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </div>
    </form>
</div>
</body>
</html>