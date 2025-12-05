<?php

class Database {
    private static ?PDO $instance = null;
    private static string $dbPath = __DIR__ . '/../database/chat_agent.db';

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dbDir = dirname(self::$dbPath);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0755, true);
            }

            self::$instance = new PDO('sqlite:' . self::$dbPath);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            self::createTables();
        }
        return self::$instance;
    }

    private static function createTables(): void {
        $sql = "
            CREATE TABLE IF NOT EXISTS faqs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                question TEXT NOT NULL,
                answer TEXT NOT NULL,
                category VARCHAR(100) DEFAULT 'General',
                keywords TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE INDEX IF NOT EXISTS idx_faqs_category ON faqs(category);
            CREATE INDEX IF NOT EXISTS idx_faqs_keywords ON faqs(keywords);
        ";
        
        self::$instance->exec($sql);
    }

    public static function getPath(): string {
        return self::$dbPath;
    }
}
