<?php
require_once "ayarlar.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $sil = $db->prepare("DELETE FROM duyurular WHERE id = ?");
    $sil->execute([$id]);
}
header("Location: index.php");
exit;