<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$error = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $student_no = trim($_POST['student_no'] ?? ''); $password = $_POST['password'] ?? '';
    if ($name === '' || $email === '' || strlen($password) < 6) $error = '請完整填寫，密碼至少 6 碼';
    else {
        try {
            $roleId = $pdo->query("SELECT id FROM roles WHERE name='student'")->fetchColumn();
            $stmt = $pdo->prepare("INSERT INTO users (role_id, student_no, name, email, password_hash) VALUES (?,?,?,?,?)");
            $stmt->execute([$roleId, $student_no, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $ok = '註冊成功，請登入。';
        } catch (Exception $e) { $error = '註冊失敗：Email 可能已被使用'; }
    }
}
$page_title = '學生註冊'; include __DIR__ . '/includes/header.php';
?>
<div class="auth-card"><div class="card"><div class="card-body p-4 p-md-5">
<div class="hero-kicker text-primary border bg-light">NEW USER</div><h3 class="fw-bold mb-2">學生註冊</h3><p class="text-muted mb-4">建立學生帳號後即可線上報名活動。</p>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">姓名</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">學號</label><input name="student_no" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">密碼</label><input name="password" type="password" class="form-control" required></div>
  <button class="btn btn-primary w-100">註冊</button>
</form>
</div></div></div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
