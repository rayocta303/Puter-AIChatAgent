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

    public function smartSearch(string $query, int $limit = 20): array {
        $words = preg_split('/\s+/', strtolower(trim($query)));
        $words = array_filter($words, fn($w) => strlen($w) > 2);
        
        if (empty($words)) {
            return $this->search($query, $limit);
        }
        
        $conditions = [];
        $params = [];
        $scoreCalc = [];
        
        foreach ($words as $i => $word) {
            $paramName = ":word{$i}";
            $params[$paramName] = "%{$word}%";
            
            $conditions[] = "(LOWER(question) LIKE {$paramName} OR LOWER(answer) LIKE {$paramName} OR LOWER(keywords) LIKE {$paramName})";
            
            $scoreCalc[] = "(CASE WHEN LOWER(question) LIKE {$paramName} THEN 10 ELSE 0 END)";
            $scoreCalc[] = "(CASE WHEN LOWER(keywords) LIKE {$paramName} THEN 5 ELSE 0 END)";
            $scoreCalc[] = "(CASE WHEN LOWER(answer) LIKE {$paramName} THEN 2 ELSE 0 END)";
        }
        
        $whereClause = implode(' OR ', $conditions);
        $scoreClause = implode(' + ', $scoreCalc);
        
        $sql = "
            SELECT *, ({$scoreClause}) as relevance_score
            FROM faqs 
            WHERE {$whereClause}
            ORDER BY relevance_score DESC, id ASC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function findBestMatch(string $query): ?array {
        $results = $this->smartSearch($query, 1);
        return !empty($results) ? $results[0] : null;
    }

    public function findRelatedFAQs(string $query, int $limit = 5): array {
        return $this->smartSearch($query, $limit);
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

    public function getPopularQuestions(int $limit = 10): array {
        $stmt = $this->db->prepare("
            SELECT * FROM faqs 
            WHERE category IN ('Tentang TokoKita', 'Produk & Layanan', 'Cara Belanja', 'Pengiriman', 'Pembayaran')
            ORDER BY RANDOM()
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRandomByCategory(string $category, int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT * FROM faqs 
            WHERE category = :category
            ORDER BY RANDOM()
            LIMIT :limit
        ");
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
