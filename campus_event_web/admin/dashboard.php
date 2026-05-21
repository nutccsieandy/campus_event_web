<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
$stats = [
 'users'=>$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
 'activities'=>$pdo->query("SELECT COUNT(*) FROM activities")->fetchColumn(),
 'regs'=>$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='registered'")->fetchColumn(),
 'checkins'=>$pdo->query("SELECT COUNT(*) FROM checkins")->fetchColumn()
];
$acts = $pdo->query("SELECT a.*, u.name organizer, (SELECT COUNT(*) FROM registrations r WHERE r.activity_id=a.id AND r.status='registered') reg_count FROM activities a JOIN users u ON a.organizer_id=u.id ORDER BY a.created_at DESC LIMIT 10")->fetchAll();
$page_title='管理後台'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">ADMIN</div><h2 class="fw-bold mb-1">管理後台</h2><p class="text-muted mb-0">掌握活動、使用者與報名資料概況。</p></div></div>
<div class="row g-3 mb-4">
<?php foreach ([['使用者',$stats['users']],['活動',$stats['activities']],['報名',$stats['regs']],['報到',$stats['checkins']]] as $s): ?>
<div class="col-6 col-md-3"><div class="stat-card"><div class="text-muted small"><?= $s[0] ?></div><div class="fs-3 fw-bold"><?= $s[1] ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="d-flex gap-2 mb-3"><a class="btn btn-primary" href="users.php">使用者管理</a><a class="btn btn-outline-primary" href="../organizer/activity_form.php">新增活動</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>活動</th><th>承辦</th><th>狀態</th><th>報名</th></tr></thead><tbody>
<?php foreach ($acts as $a): ?><tr><td><?= htmlspecialchars($a['title']) ?></td><td><?= htmlspecialchars($a['organizer']) ?></td><td><?= htmlspecialchars($a['status']) ?></td><td><?= (int)$a['reg_count'] ?>/<?= (int)$a['capacity'] ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
