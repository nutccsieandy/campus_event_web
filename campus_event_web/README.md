# 校園活動管理資訊系統 Web 版

本系統是將原本 JavaFX + CSV 的校園活動報名系統，升級為 PHP + MySQL 的 Web 資訊系統。

## 升級後系統需求

### 角色
- 學生：瀏覽活動、線上報名、取消報名、查詢個人報名紀錄。
- 活動承辦人：新增活動、查看報名名單、手動報到。
- 系統管理員：查看儀表板、使用者管理、活動資料總覽。

### 核心功能
- 登入與註冊
- RBAC 角色權限控管
- 活動分類與活動列表
- 活動報名與取消報名
- 報名名額控管
- 報到紀錄管理
- 管理後台統計
- RWD 響應式介面

### 資料庫設計
主要資料表：
- roles
- users
- categories
- activities
- registrations
- checkins
- announcements

## 安裝方式

1. 將資料夾放到 XAMPP 的 `htdocs` 目錄，例如：
   `C:\xampp\htdocs\campus_event_web`

2. 啟動 Apache 與 MySQL。

3. 開啟瀏覽器執行：
   `http://localhost/campus_event_web/install.php`

4. 安裝成功後進入：
   `http://localhost/campus_event_web/index.php`

## 預設帳號密碼

- 管理員：`admin@example.com` / `123456`
- 承辦人：`organizer@example.com` / `123456`
- 學生：`student@example.com` / `123456`

## 注意事項

正式部署前請：
- 刪除 install.php
- 修改 config/db.php 的資料庫帳號密碼
- 啟用 HTTPS
- 修改預設帳密
- 加入 CSRF token 與更完整的輸入驗證
