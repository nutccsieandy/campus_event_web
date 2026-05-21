<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['organizer','admin']);
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $stmt=$pdo->prepare("INSERT INTO activities (category_id, organizer_id, title, location, description, start_time, end_time, capacity, status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([(int)$_POST['category_id'], current_user()['id'], trim($_POST['title']), trim($_POST['location']), trim($_POST['description']), $_POST['start_time'], $_POST['end_time'], (int)$_POST['capacity'], $_POST['status']]);
        header('Location: dashboard.php'); exit;
    } catch(Exception $e){ $error='新增失敗：'.$e->getMessage(); }
}
$page_title='新增活動'; include __DIR__ . '/../includes/header.php';
?>
<div class="page-title"><div><div class="hero-kicker text-primary border bg-light">CREATE</div><h2 class="fw-bold mb-1">新增活動</h2><p class="text-muted mb-0">建立活動資訊、名額、時間與發布狀態。</p></div></div>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3">
<div class="col-md-6"><label class="form-label">活動名稱</label><input name="title" class="form-control" required></div>
<div class="col-md-3"><label class="form-label">分類</label><select name="category_id" class="form-select"><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">狀態</label><select name="status" class="form-select"><option value="published">published</option><option value="draft">draft</option><option value="closed">closed</option></select></div>
<div class="col-md-6"><label class="form-label">開始時間</label><input name="start_time" type="datetime-local" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">結束時間</label><input name="end_time" type="datetime-local" class="form-control" required></div>
<div class="col-md-8"><label class="form-label">地點</label><input name="location" class="form-control" required></div>
<div class="col-md-4"><label class="form-label">名額</label><input name="capacity" type="number" class="form-control" value="50" min="1" required></div>
<div class="col-12"><label class="form-label">活動說明</label><textarea name="description" class="form-control" rows="5" required></textarea></div>
<div class="col-12"><button class="btn btn-primary">儲存</button></div>
</form></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
