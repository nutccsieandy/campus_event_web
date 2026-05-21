<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT a.*, c.name AS category_name, u.name AS organizer_name,
(SELECT COUNT(*) FROM registrations r WHERE r.activity_id=a.id AND r.status='registered') AS reg_count
FROM activities a JOIN categories c ON a.category_id=c.id JOIN users u ON a.organizer_id=u.id WHERE a.id=?");
$stmt->execute([$id]); $a = $stmt->fetch(); if (!$a) die('活動不存在');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role(['student']);
    $uid = current_user()['id'];
    if ($_POST['action'] === 'register') {
        if ((int)$a['reg_count'] >= (int)$a['capacity']) $msg = '名額已滿';
        else {
            $stmt = $pdo->prepare("INSERT INTO registrations (activity_id,user_id,status) VALUES (?,?,'registered') ON DUPLICATE KEY UPDATE status='registered', registered_at=CURRENT_TIMESTAMP");
            $stmt->execute([$id,$uid]); $msg='報名成功';
        }
    } elseif ($_POST['action'] === 'cancel') {
        $pdo->prepare("UPDATE registrations SET status='cancelled' WHERE activity_id=? AND user_id=?")->execute([$id,$uid]); $msg='已取消報名';
    }
}
$registered = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE activity_id=? AND user_id=? AND status='registered'");
    $stmt->execute([$id, current_user()['id']]); $registered = $stmt->fetchColumn() > 0;
}
$page_title = $a['title']; include __DIR__ . '/includes/header.php';
?>
<div class="card"><div class="card-body p-4 p-md-5">
<?php if ($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<span class="badge bg-info mb-3"><?= htmlspecialchars($a['category_name']) ?></span>
<h2 class="fw-bold mt-2"><?= htmlspecialchars($a['title']) ?></h2>
<p class="text-muted">承辦：<?= htmlspecialchars($a['organizer_name']) ?>｜地點：<?= htmlspecialchars($a['location']) ?></p>
<p>時間：<?= htmlspecialchars($a['start_time']) ?> ~ <?= htmlspecialchars($a['end_time']) ?></p>
<p><?= nl2br(htmlspecialchars($a['description'])) ?></p>
<p>名額：<?= (int)$a['reg_count'] ?>/<?= (int)$a['capacity'] ?></p>
<?php if (!is_logged_in()): ?>
  <a class="btn btn-primary" href="login.php">登入後報名</a>
<?php elseif (current_user()['role'] === 'student'): ?>
  <form method="post">
    <?php if ($registered): ?><button name="action" value="cancel" class="btn btn-outline-danger">取消報名</button>
    <?php else: ?><button name="action" value="register" class="btn btn-primary">立即報名</button><?php endif; ?>
  </form>
<?php endif; ?>
</div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
