<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['organizer','admin']);
$where = current_user()['role']==='organizer' ? 'WHERE a.organizer_id='.(int)current_user()['id'] : '';
$acts = $pdo->query("SELECT a.*, (SELECT COUNT(*) FROM registrations r WHERE r.activity_id=a.id AND r.status='registered') reg_count FROM activities a $where ORDER BY a.created_at DESC")->fetchAll();
$page_title='承辦後台'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">ORGANIZER</div><h2 class="fw-bold mb-1">活動承辦後台</h2><p class="text-muted mb-0">建立活動、查看報名數與處理報到。</p></div><a href="activity_form.php" class="btn btn-primary">新增活動</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>活動</th><th>時間</th><th>狀態</th><th>報名</th><th>操作</th></tr></thead><tbody>
<?php foreach ($acts as $a): ?><tr><td><?= htmlspecialchars($a['title']) ?></td><td><?= htmlspecialchars($a['start_time']) ?></td><td><?= htmlspecialchars($a['status']) ?></td><td><?= (int)$a['reg_count'] ?>/<?= (int)$a['capacity'] ?></td><td><a class="btn btn-sm btn-outline-primary" href="registrations.php?id=<?= (int)$a['id'] ?>">名單/報到</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
