<?php
// delete_event.php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
    $_SESSION['msg']     = '🗑️ تم حذف الفعالية بنجاح. / Event deleted successfully.';
    $_SESSION['msgType'] = 'danger';
}
header('Location: dashboard.php');
exit;