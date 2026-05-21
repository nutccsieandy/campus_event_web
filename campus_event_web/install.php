<?php
// 一鍵建立資料庫與測試資料。正式環境請刪除此檔案。
$host = '127.0.0.1';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($sql);
    $pdo->exec("USE campus_event_web");

    $pdo->exec("INSERT IGNORE INTO roles (name,label) VALUES ('admin','系統管理員'),('organizer','活動承辦人'),('student','學生')");
    $pdo->exec("INSERT IGNORE INTO categories (name) VALUES ('講座'),('社團'),('競賽'),('工作坊'),('志工服務')");

    $getRole = $pdo->prepare("SELECT id FROM roles WHERE name=?");
    $addUser = $pdo->prepare("INSERT IGNORE INTO users (role_id, student_no, name, email, password_hash) VALUES (?,?,?,?,?)");
    foreach ([['admin', null, '系統管理員', 'admin@example.com'], ['organizer', null, '活動承辦老師', 'organizer@example.com'], ['student', 'A11323001', '測試學生', 'student@example.com']] as $u) {
        $getRole->execute([$u[0]]);
        $roleId = $getRole->fetchColumn();
        $addUser->execute([$roleId, $u[1], $u[2], $u[3], password_hash('123456', PASSWORD_DEFAULT)]);
    }

    $adminId = $pdo->query("SELECT id FROM users WHERE email='admin@example.com'")->fetchColumn();
    $orgId = $pdo->query("SELECT id FROM users WHERE email='organizer@example.com'")->fetchColumn();
    $catId = $pdo->query("SELECT id FROM categories WHERE name='工作坊'")->fetchColumn();
    $count = $pdo->query("SELECT COUNT(*) FROM activities")->fetchColumn();
    if ((int)$count === 0) {
        $stmt = $pdo->prepare("INSERT INTO activities (category_id, organizer_id, title, location, description, start_time, end_time, capacity, status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$catId, $orgId, '生成式 AI 資安意識工作坊', '資訊管理系電腦教室', '透過情境互動與案例演練，理解社交工程與資安意識教育。', date('Y-m-d H:i:s', strtotime('+7 days 14:00')), date('Y-m-d H:i:s', strtotime('+7 days 16:00')), 40, 'published']);
        $stmt->execute([$catId, $orgId, '校園活動系統 Web 化實作講座', '管理學院 M201', '從 JavaFX 桌面系統升級到 PHP + MySQL Web 資訊系統。', date('Y-m-d H:i:s', strtotime('+10 days 10:00')), date('Y-m-d H:i:s', strtotime('+10 days 12:00')), 60, 'published']);
    }
    if ($adminId) {
        $pdo->prepare("INSERT INTO announcements (title, content, created_by) VALUES (?,?,?)")->execute(['系統上線公告', '本系統已完成 Web 化升級，支援學生報名、承辦管理、後台統計與報到管理。', $adminId]);
    }
    echo '<h2>安裝完成</h2><p>預設帳密：admin@example.com / 123456；organizer@example.com / 123456；student@example.com / 123456</p><p><a href="index.php">進入系統</a></p>';
} catch (Exception $e) {
    echo '安裝失敗：' . htmlspecialchars($e->getMessage());
}
