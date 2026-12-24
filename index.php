<?php
require_once "ayarlar.php";

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$ara = isset($_GET['ara']) ? trim($_GET['ara']) : '';

$kosullar = [];
$params = [];

if ($kategori !== '') {
    $kosullar[] = "kategori = ?";
    $params[] = $kategori;
}
if ($ara !== '') {
    $kosullar[] = "(baslik LIKE ? OR icerik LIKE ?)";
    $params[] = "%$ara%";
    $params[] = "%$ara%";
}

$where = count($kosullar) > 0 ? "WHERE " . implode(" AND ", $kosullar) : "";

$sorgu = $db->prepare("SELECT * FROM duyurular $where ORDER BY sabitlendi DESC, yayin_tarihi DESC, id DESC");
$sorgu->execute($params);
$duyurular = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Duyuru Panosu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Duyuru Panosu</h2>
        <a href="ekle.php" class="btn btn-primary">+ Yeni Duyuru</a>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="ara" class="form-control" placeholder="Başlık veya içerikte ara..." value="<?= htmlspecialchars($ara) ?>">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Tüm Kategoriler</option>
                <?php
                $kategoriler = ["Genel", "Önemli", "Ders", "Etkinlik"];
                foreach ($kategoriler as $k) {
                    $secili = ($kategori === $k) ? "selected" : "";
                    echo "<option value='$k' $secili>$k</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100">Filtrele</button>
            <a href="index.php" class="btn btn-outline-secondary">Sıfırla</a>
        </div>
    </form>

    <?php if (count($duyurular) === 0): ?>
        <div class="alert alert-warning">Gösterilecek duyuru bulunamadı.</div>
    <?php endif; ?>

    <div class="row g-3">
        <?php foreach ($duyurular as $d): ?>
            <div class="col-12">
                <div class="card shadow-sm <?= $d['sabitlendi'] ? 'border-warning border-2' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1">
                                    <?php if ($d['sabitlendi']): ?>
                                        <span class="badge bg-warning text-dark me-1">Sabit</span>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($d['baslik']) ?>
                                </h5>
                                <span class="badge bg-secondary"><?= htmlspecialchars($d['kategori']) ?></span>
                                <small class="text-muted ms-2"><?= htmlspecialchars($d['yayin_tarihi']) ?></small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="duzenle.php?id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                <a href="sil.php?id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bu duyuru silinsin mi?')">Sil</a>
                            </div>
                        </div>
                        <p class="card-text mt-3 mb-0"><?= nl2br(htmlspecialchars($d['icerik'])) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>