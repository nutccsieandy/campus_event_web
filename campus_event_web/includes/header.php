<?php
$user = current_user();
?>
<!doctype html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title ?? '校園活動管理資訊系統') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/campus_event_web/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-nav sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="/campus_event_web/index.php"><span class="brand-mark">E</span> 校園活動系統</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto ms-lg-3">
        <li class="nav-item"><a class="nav-link" href="/campus_event_web/index.php">活動探索</a></li>
        <?php if ($user && $user['role'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="/campus_event_web/admin/dashboard.php">管理後台</a></li>
        <?php elseif ($user && $user['role'] === 'organizer'): ?>
          <li class="nav-item"><a class="nav-link" href="/campus_event_web/organizer/dashboard.php">承辦後台</a></li>
        <?php elseif ($user): ?>
          <li class="nav-item"><a class="nav-link" href="/campus_event_web/student/dashboard.php">我的活動</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex gap-2 align-items-center text-white flex-wrap">
        <?php if ($user): ?>
          <span class="small opacity-75">您好，<?= htmlspecialchars($user['name']) ?>（<?= htmlspecialchars($user['role']) ?>）</span>
          <a href="/campus_event_web/logout.php" class="btn btn-light btn-sm">登出</a>
        <?php else: ?>
          <a href="/campus_event_web/login.php" class="btn btn-light btn-sm">登入</a>
          <a href="/campus_event_web/register.php" class="btn btn-outline-light btn-sm">註冊</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
