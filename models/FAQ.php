<?php

require_once __DIR__ . '/../config/database.php';

class FAQ {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $limit = 100, int $offset = 0): array {
        $stmt = $this->db->prepare("SELECT * FROM faqs ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM faqs WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(string $question, string $answer, string $category = 'General', string $keywords = ''): int {
        $stmt = $this->db->prepare("
            INSERT INTO faqs (question, answer, category, keywords, created_at, updated_at)
            VALUES (:question, :answer, :category, :keywords, datetime('now'), datetime('now'))
        ");
        $stmt->execute([
            ':question' => $question,
            ':answer' => $answer,
            ':category' => $category,
            ':keywords' => $keywords
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $question, string $answer, string $category = 'General', string $keywords = ''): bool {
        $stmt = $this->db->prepare("
            UPDATE faqs 
            SET question = :question, answer = :answer, category = :category, keywords = :keywords, updated_at = datetime('now')
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':question' => $question,
            ':answer' => $answer,
            ':category' => $category,
            ':keywords' => $keywords
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM faqs WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function search(string $query, int $limit = 50): array {
        $searchTerm = '%' . $query . '%';
        $stmt = $this->db->prepare("
            SELECT * FROM faqs 
            WHERE question LIKE :query1 OR answer LIKE :query2 OR keywords LIKE :query3 OR category LIKE :query4
            ORDER BY 
                CASE 
                    WHEN question LIKE :query5 THEN 1
                    WHEN keywords LIKE :query6 THEN 2
                    ELSE 3
                END
            LIMIT :limit
        ");
        $stmt->bindValue(':query1', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':query2', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':query3', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':query4', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':query5', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':query6', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllForContext(int $limit = 200): array {
        $stmt = $this->db->prepare("
            SELECT id, question, answer, category, keywords 
            FROM faqs 
            ORDER BY category, id 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM faqs");
        return (int) $stmt->fetch()['total'];
    }

    public function getCategories(): array {
        $stmt = $this->db->query("SELECT DISTINCT category FROM faqs ORDER BY category");
        return array_column($stmt->fetchAll(), 'category');
    }

    public function getByCategory(string $category, int $limit = 100): array {
        $stmt = $this->db->prepare("SELECT * FROM faqs WHERE category = :category ORDER BY id DESC LIMIT :limit");
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
