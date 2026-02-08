-- =========================================
-- TaskTicket Full Init SQL（最終版）
-- =========================================

-- 1. DB作成
CREATE DATABASE IF NOT EXISTS taskticket
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE taskticket;

-- 2. 既存テーブル削除（初期化用）
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS projects;

-- 3. projects テーブル
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. tasks テーブル
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status VARCHAR(20) NOT NULL DEFAULT '未完',
    priority INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_tasks_project
        FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE,

    INDEX idx_project_priority (project_id, priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. 初期データ（プロジェクト）
INSERT INTO projects (name) VALUES
('サンプルプロジェクト');

-- 6. 初期データ（タスク）
INSERT INTO tasks (project_id, title, description, status, priority) VALUES
(1, 'ログイン画面作成', 'HTMLとCSSを作成する', '未完', 1),
(1, 'DB接続処理', 'PDOでMySQL接続を実装する', '進行中', 2),
(1, 'タスク一覧表示', 'カードUIで一覧表示する', '保留', 3);

-- 7. 完了メッセージ
SELECT 'TaskTicket DB setup completed' AS message;
