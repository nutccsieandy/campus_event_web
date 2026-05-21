<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['organizer','admin']);
$activity_id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT * FROM activities WHERE id=?"); $stmt->execute([$activity_id]); $act=$stmt->fetch(); if(!$act) die('活動不存在');
if (current_user()['role']==='organizer' && (int)$act['organizer_id'] !== (int)current_user()['id']) die('權限不足');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $rid=(int)$_POST['registration_id'];
    $pdo->prepare("INSERT IGNORE INTO checkins (registration_id, method) VALUES (?, 'manual')")->execute([$rid]);
}
$stmt=$pdo->prepare("SELECT r.*, u.name, u.email, u.student_no, c.id checkin_id, c.checked_in_at FROM registrations r JOIN users u ON r.user_id=u.id LEFT JOIN checkins c ON c.registration_id=r.id WHERE r.activity_id=? AND r.status='registered' ORDER BY r.registered_at ASC");
$stmt->execute([$activity_id]); $rows=$stmt->fetchAll();
$page_title='報名名單'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">CHECK-IN</div><h2 class="fw-bold mb-1"><?= htmlspecialchars($act['title']) ?></h2><p class="text-muted mb-0">報名名單與手動報到管理。</p></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>學號</th><th>姓名</th><th>Email</th><th>報名時間</th><th>報到</th><th>操作</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['student_no'] ?? '') ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['email']) ?></td><td><?= htmlspecialchars($r['registered_at']) ?></td><td><?= $r['checkin_id'] ? htmlspecialchars($r['checked_in_at']) : '未報到' ?></td><td><?php if(!$r['checkin_id']): ?><form method="post"><input type="hidden" name="registration_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-success">手動報到</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
