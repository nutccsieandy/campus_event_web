<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT u.*, r.name AS role FROM users u JOIN roles r ON u.role_id=r.id WHERE u.email=? AND u.status='active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
        redirect_by_role($user['role']);
    } else { $error = '帳號或密碼錯誤'; }
}
$page_title = '登入'; include __DIR__ . '/includes/header.php';
?>
<div class="auth-card"><div class="card"><div class="card-body p-4 p-md-5">
<div class="hero-kicker text-primary border bg-light">ACCOUNT</div><h3 class="fw-bold mb-2">系統登入</h3><p class="text-muted mb-4">請使用 Email 與密碼進入校園活動平台。</p>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">密碼</label><input name="password" type="password" class="form-control" required></div>
  <button class="btn btn-primary w-100">登入</button>
</form>
<p class="small text-muted mt-3 mb-0"></p>
</div></div></div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
