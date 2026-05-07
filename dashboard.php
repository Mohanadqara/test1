<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db.php';

$total  = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$cats   = $pdo->query("SELECT category, COUNT(*) as cnt FROM events GROUP BY category ORDER BY cnt DESC")->fetchAll();
$events = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();

$msg     = $_SESSION['msg']     ?? '';
$msgType = $_SESSION['msgType'] ?? 'success';
unset($_SESSION['msg'], $_SESSION['msgType']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم — الفعاليات | Dashboard — Events</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    /* ===== Admin-specific overrides ===== */
    body { background: #e8f4fd; direction: rtl; }
    .topbar {
      background: linear-gradient(135deg,#01579b,#0288d1,#29b6f6);
      padding: 14px 28px;
      display: flex; align-items: center; justify-content: space-between;
      box-shadow: 0 3px 18px rgba(1,87,155,.3);
      border-bottom: 2px solid rgba(249,168,37,.4);
    }
    .topbar h1 { color:#fff; font-size:18px; font-weight:900; margin:0; }
    .stat-card {
      background:#fff; border-radius:14px; padding:20px;
      box-shadow:0 4px 16px rgba(2,136,209,.1);
      border:1px solid rgba(41,182,246,.15);
      transition:transform .25s;
    }
    .stat-card:hover { transform:translateY(-4px); }
    .panel {
      background:#fff; border-radius:16px;
      box-shadow:0 4px 18px rgba(2,136,209,.08);
      border:1px solid rgba(41,182,246,.1); margin-top:24px;
    }
    .ph {
      padding:16px 22px; border-bottom:1px solid #edf2f8;
      display:flex; align-items:center; justify-content:space-between;
    }
    .ph h2 { font-size:15px; font-weight:800; color:#01579b; margin:0; }
    .pb { padding:20px; }
    table { width:100%; border-collapse:collapse; font-size:13px; }
    thead tr { background:linear-gradient(135deg,#e8f4fd,#f0f9ff); }
    thead th { padding:11px 14px; font-weight:800; color:#01579b; text-align:right; border-bottom:2px solid #d0e8f8; }
    tbody tr { border-bottom:1px solid #edf2f8; transition:background .15s; }
    tbody tr:hover { background:#f5fbff; }
    tbody td { padding:11px 14px; vertical-align:middle; }
    .ev-img { width:50px; height:38px; object-fit:cover; border-radius:8px; border:1.5px solid #d0e8f8; }
    .cb { display:inline-block; padding:3px 10px; border-radius:18px; font-size:11px; font-weight:700; }
  </style>
</head>
<body>

<div class="topbar">
  <h1>🎓 لوحة التحكم — فعاليات الجامعة الافتراضية</h1>
  <div class="d-flex align-items-center gap-3">
    <span style="color:#e3f2fd;font-size:13px;">
      مرحباً / Hello, <strong style="color:#fdd835;"><?= htmlspecialchars($_SESSION['admin']) ?></strong>
    </span>
    <a href="../index.php" class="btn btn-sm"
       style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);">
       🌐 <span data-ar="الموقع" data-en="Site">الموقع</span>
    </a>
    <a href="logout.php" class="btn btn-sm btn-danger">
      🚪 <span data-ar="خروج" data-en="Logout">خروج</span>
    </a>
  </div>
</div>

<div class="container-fluid py-4 px-4">

  <?php if ($msg): ?>
  <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show"
       style="border-radius:12px;">
    <?= htmlspecialchars($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- إحصائيات -->
  <div class="row g-3 mb-2">
    <div class="col-md-3">
      <div class="stat-card">
        <div style="font-size:28px;margin-bottom:8px;">📅</div>
        <div style="font-size:12px;color:#4a6080;font-weight:600;">
          <span data-ar="إجمالي الفعاليات" data-en="Total Events">إجمالي الفعاليات</span>
        </div>
        <div style="font-size:30px;font-weight:900;color:#01579b;"><?= $total ?></div>
      </div>
    </div>
    <?php foreach (array_slice($cats, 0, 3) as $c): ?>
    <div class="col-md-3">
      <div class="stat-card">
        <div style="font-size:28px;margin-bottom:8px;">🏷️</div>
        <div style="font-size:12px;color:#4a6080;font-weight:600;"><?= htmlspecialchars($c['category']) ?></div>
        <div style="font-size:30px;font-weight:900;color:#0288d1;"><?= $c['cnt'] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- جدول الفعاليات -->
  <div class="panel">
    <div class="ph">
      <h2>📅 <span data-ar="إدارة الفعاليات" data-en="Manage Events">إدارة الفعاليات</span></h2>
      <a href="add_event.php" class="btn btn-primary btn-sm">
        ➕ <span data-ar="إضافة فعالية" data-en="Add Event">إضافة فعالية</span>
      </a>
    </div>
    <div class="pb">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th data-ar="الصورة"    data-en="Image">الصورة</th>
              <th data-ar="العنوان"   data-en="Title">العنوان</th>
              <th data-ar="التصنيف"  data-en="Category">التصنيف</th>
              <th data-ar="التاريخ"  data-en="Date">التاريخ</th>
              <th data-ar="الموقع"   data-en="Location">الموقع</th>
              <th data-ar="إجراءات" data-en="Actions">إجراءات</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($events)): ?>
            <tr>
              <td colspan="7" class="text-center py-4">
                <span data-ar="لا توجد فعاليات." data-en="No events yet.">لا توجد فعاليات.</span>
                <a href="add_event.php" data-ar="أضف الأولى الآن" data-en="Add the first one now">أضف الأولى الآن</a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($events as $i => $ev): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td>
                <img class="ev-img" src="../<?= htmlspecialchars($ev['image']) ?>"
                     onerror="this.src='../assets/img/2.jpg'">
              </td>
              <td style="font-weight:700;color:#01579b;max-width:160px;">
                <?= htmlspecialchars($ev['title']) ?>
              </td>
              <td>
                <span class="cb" style="background:#e3f2fd;color:#01579b;">
                  <?= htmlspecialchars($ev['category']) ?>
                </span>
              </td>
              <td><?= date('d/m/Y', strtotime($ev['event_date'])) ?></td>
              <td><?= htmlspecialchars($ev['location']) ?></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="edit_event.php?id=<?= $ev['id'] ?>" class="btn btn-warning btn-sm">
                    ✏️ <span data-ar="تعديل" data-en="Edit">تعديل</span>
                  </a>
                  <a href="delete_event.php?id=<?= $ev['id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('<?= addslashes(__('هل أنت متأكد من حذف هذه الفعالية؟', 'Are you sure you want to delete this event?')) ?>')">
                    🗑️ <span data-ar="حذف" data-en="Delete">حذف</span>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/main.js"></script>
<?php
// helper — not used in PHP output directly but avoids undefined function warning
function __($ar, $en) { return $ar; }
?>
</body>
</html>