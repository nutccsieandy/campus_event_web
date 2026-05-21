<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("UPDATE users SET status=? WHERE id=?")->execute([$_POST['status'], (int)$_POST['id']]);
}
$users = $pdo->query("SELECT u.*, r.name role FROM users u JOIN roles r ON u.role_id=r.id ORDER BY u.created_at DESC")->fetchAll();
$page_title='使用者管理'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">USERS</div><h2 class="fw-bold mb-1">使用者管理</h2><p class="text-muted mb-0">管理學生、承辦人與管理員帳號狀態。</p></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>姓名</th><th>Email</th><th>角色</th><th>狀態</th><th>操作</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= htmlspecialchars($u['name']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><?= htmlspecialchars($u['role']) ?></td><td><?= htmlspecialchars($u['status']) ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><select name="status" class="form-select form-select-sm"><option value="active">active</option><option value="disabled">disabled</option></select><button class="btn btn-sm btn-primary">更新</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
