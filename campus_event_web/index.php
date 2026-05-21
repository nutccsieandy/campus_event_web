<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$page_title = '活動列表';
$keyword = trim($_GET['q'] ?? '');
$sql = "SELECT a.*, c.name AS category_name, u.name AS organizer_name,
        (SELECT COUNT(*) FROM registrations r WHERE r.activity_id=a.id AND r.status='registered') AS reg_count
        FROM activities a
        JOIN categories c ON a.category_id=c.id
        JOIN users u ON a.organizer_id=u.id
        WHERE a.status='published'";
$params = [];
if ($keyword !== '') { $sql .= " AND (a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ?)"; $params = ["%$keyword%", "%$keyword%", "%$keyword%"];} 
$sql .= " ORDER BY a.start_time ASC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $activities = $stmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="hero mb-4">
  <h1 class="fw-bold">智慧校園活動管理平台</h1>
  <p class="mb-4"></p>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-light" href="login.php">立即登入</a>
    <a class="btn btn-outline-light" href="register.php">學生註冊</a>
  </div>
</section>
<form class="row g-2 mb-4 search-panel">
  <div class="col-md-10"><input class="form-control" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="搜尋活動、地點或關鍵字"></div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary">搜尋</button></div>
</form>
<div class="row g-3">
<?php foreach ($activities as $a): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card activity-card">
      <div class="card-body d-flex flex-column">
        <span class="badge bg-info mb-3 align-self-start"><?= htmlspecialchars($a['category_name']) ?></span>
        <h5 class="fw-bold"><?= htmlspecialchars($a['title']) ?></h5>
        <p class="activity-meta">📍 <?= htmlspecialchars($a['location']) ?></p>
        <p class="activity-meta">🕒 <?= htmlspecialchars($a['start_time']) ?></p>
        <p class="small text-muted flex-grow-1"><?= htmlspecialchars(mb_strimwidth($a['description'], 0, 90, '...')) ?></p>
        <div class="d-flex justify-content-between align-items-center">
          <span class="small text-muted">已報名 <?= (int)$a['reg_count'] ?>/<?= (int)$a['capacity'] ?></span>
          <a class="btn btn-primary btn-sm" href="activity.php?id=<?= (int)$a['id'] ?>">查看</a>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
