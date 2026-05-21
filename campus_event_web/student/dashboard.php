<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['student']);
$stmt = $pdo->prepare("SELECT r.*, a.title, a.location, a.start_time, c.id AS checkin_id FROM registrations r JOIN activities a ON r.activity_id=a.id LEFT JOIN checkins c ON c.registration_id=r.id WHERE r.user_id=? ORDER BY r.registered_at DESC");
$stmt->execute([current_user()['id']]); $rows = $stmt->fetchAll();
$page_title='我的活動'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">STUDENT</div><h2 class="fw-bold mb-1">我的報名紀錄</h2><p class="text-muted mb-0">查看你已報名的活動與狀態。</p></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>活動</th><th>時間</th><th>地點</th><th>狀態</th><th>報到</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= htmlspecialchars($r['title']) ?></td><td><?= htmlspecialchars($r['start_time']) ?></td><td><?= htmlspecialchars($r['location']) ?></td>
<td><span class="badge bg-<?= $r['status']==='registered'?'success':'secondary' ?>"><?= htmlspecialchars($r['status']) ?></span></td>
<td><?= $r['checkin_id'] ? '已報到' : '未報到' ?></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
