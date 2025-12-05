<?php

require_once __DIR__ . '/../config/database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->createTable();
    }
    
    private function createTable() {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                category TEXT NOT NULL,
                brand TEXT,
                price INTEGER NOT NULL,
                original_price INTEGER,
                discount_percent INTEGER DEFAULT 0,
                description TEXT,
                stock INTEGER DEFAULT 100,
                rating REAL DEFAULT 4.5,
                sold INTEGER DEFAULT 0,
                specs TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }
    
    public function getAll($limit = 100, $offset = 0, $category = null) {
        $sql = "SELECT * FROM products";
        $params = [];
        
        if ($category) {
            $sql .= " WHERE category = :category";
            $params[':category'] = $category;
        }
        
        $sql .= " ORDER BY sold DESC, rating DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        if ($category) {
            $stmt->bindValue(':category', $category);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function search($query, $limit = 20) {
        $terms = explode(' ', strtolower(trim($query)));
        $results = [];
        
        $sql = "SELECT *, 0 as relevance FROM products WHERE 1=1";
        $conditions = [];
        $params = [];
        
        foreach ($terms as $i => $term) {
            if (strlen($term) > 1) {
                $conditions[] = "(LOWER(name) LIKE :term{$i} OR LOWER(category) LIKE :term{$i} OR LOWER(brand) LIKE :term{$i} OR LOWER(description) LIKE :term{$i})";
                $params[":term{$i}"] = "%{$term}%";
            }
        }
        
        if (!empty($conditions)) {
            $sql .= " AND (" . implode(" OR ", $conditions) . ")";
        }
        
        $sql .= " ORDER BY sold DESC, rating DESC LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($products as &$product) {
            $score = 0;
            $nameLower = strtolower($product['name']);
            $categoryLower = strtolower($product['category']);
            $brandLower = strtolower($product['brand'] ?? '');
            
            foreach ($terms as $term) {
                if (strpos($nameLower, $term) !== false) $score += 10;
                if (strpos($categoryLower, $term) !== false) $score += 5;
                if (strpos($brandLower, $term) !== false) $score += 8;
            }
            $product['relevance'] = $score;
        }
        
        usort($products, function($a, $b) {
            return $b['relevance'] - $a['relevance'];
        });
        
        return array_slice($products, 0, $limit);
    }
    
    public function getByCategory($category, $limit = 20) {
        $stmt = $this->db->prepare("
            SELECT * FROM products 
            WHERE LOWER(category) LIKE LOWER(:category)
            ORDER BY sold DESC, rating DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':category', "%{$category}%");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCategories() {
        $stmt = $this->db->query("SELECT DISTINCT category FROM products ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getBrands($category = null) {
        $sql = "SELECT DISTINCT brand FROM products";
        if ($category) {
            $sql .= " WHERE category = :category";
        }
        $sql .= " ORDER BY brand";
        
        $stmt = $this->db->prepare($sql);
        if ($category) {
            $stmt->bindValue(':category', $category);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM products");
        return $stmt->fetchColumn();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, category, brand, price, original_price, discount_percent, description, stock, rating, sold, specs)
            VALUES (:name, :category, :brand, :price, :original_price, :discount_percent, :description, :stock, :rating, :sold, :specs)
        ");
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':brand' => $data['brand'] ?? null,
            ':price' => $data['price'],
            ':original_price' => $data['original_price'] ?? $data['price'],
            ':discount_percent' => $data['discount_percent'] ?? 0,
            ':description' => $data['description'] ?? '',
            ':stock' => $data['stock'] ?? 100,
            ':rating' => $data['rating'] ?? 4.5,
            ':sold' => $data['sold'] ?? 0,
            ':specs' => $data['specs'] ?? ''
        ]);
    }

    public function update($id, $name, $category, $brand, $price, $original_price, $discount_percent, $description, $stock, $rating, $sold, $specs) {
        $stmt = $this->db->prepare("
            UPDATE products 
            SET name = :name, 
                category = :category, 
                brand = :brand, 
                price = :price, 
                original_price = :original_price,
                discount_percent = :discount_percent,
                description = :description, 
                stock = :stock,
                rating = :rating,
                sold = :sold,
                specs = :specs
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':category' => $category,
            ':brand' => $brand,
            ':price' => $price,
            ':original_price' => $original_price,
            ':discount_percent' => $discount_percent,
            ':description' => $description,
            ':stock' => $stock,
            ':rating' => $rating,
            ':sold' => $sold,
            ':specs' => $specs
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function truncate() {
        $this->db->exec("DELETE FROM products");
        $this->db->exec("DELETE FROM sqlite_sequence WHERE name='products'");
    }
    
    public function formatPrice($price) {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
    
    public function getProductContext($products) {
        $context = '';
        foreach ($products as $i => $p) {
            $price = $this->formatPrice($p['price']);
            $originalPrice = $p['original_price'] > $p['price'] ? ' (dari ' . $this->formatPrice($p['original_price']) . ')' : '';
            $discount = $p['discount_percent'] > 0 ? " - Diskon {$p['discount_percent']}%" : '';
            
            $context .= "[Produk " . ($i + 1) . "] {$p['name']}\n";
            $context .= "Kategori: {$p['category']} | Brand: {$p['brand']}\n";
            $context .= "Harga: {$price}{$originalPrice}{$discount}\n";
            $context .= "Rating: {$p['rating']}/5 | Terjual: {$p['sold']}+ | Stok: {$p['stock']}\n";
            if (!empty($p['specs'])) {
                $context .= "Spesifikasi: {$p['specs']}\n";
            }
            $context .= "\n";
        }
        return $context;
    }
}
