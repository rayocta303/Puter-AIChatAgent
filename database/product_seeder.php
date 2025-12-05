<?php

require_once __DIR__ . '/../models/Product.php';

class ProductSeeder {
    private $product;
    
    public function __construct() {
        $this->product = new Product();
    }
    
    public function seed() {
        echo "Seeding products...\n";
        
        $this->product->truncate();
        
        $products = array_merge(
            $this->getSmartphones(),
            $this->getLaptops(),
            $this->getTablets(),
            $this->getAudio(),
            $this->getTVs(),
            $this->getFashionPria(),
            $this->getFashionWanita(),
            $this->getKecantikan(),
            $this->getRumahTangga(),
            $this->getMakanan()
        );
        
        $count = 0;
        foreach ($products as $p) {
            $this->product->create($p);
            $count++;
        }
        
        echo "Seeded {$count} products successfully!\n";
        return $count;
    }
    
    private function getSmartphones() {
        return [
            ['name' => 'iPhone 15 Pro Max 256GB', 'category' => 'Smartphone', 'brand' => 'Apple', 'price' => 21999000, 'original_price' => 24999000, 'discount_percent' => 12, 'rating' => 4.9, 'sold' => 15420, 'stock' => 250, 'specs' => 'A17 Pro, 6.7" Super Retina XDR, 48MP Camera, 5G, Titanium Design'],
            ['name' => 'iPhone 15 Pro 128GB', 'category' => 'Smartphone', 'brand' => 'Apple', 'price' => 18499000, 'original_price' => 19999000, 'discount_percent' => 8, 'rating' => 4.9, 'sold' => 12350, 'stock' => 180, 'specs' => 'A17 Pro, 6.1" Super Retina XDR, 48MP Camera, 5G'],
            ['name' => 'iPhone 15 128GB', 'category' => 'Smartphone', 'brand' => 'Apple', 'price' => 14999000, 'original_price' => 15999000, 'discount_percent' => 6, 'rating' => 4.8, 'sold' => 18900, 'stock' => 320, 'specs' => 'A16 Bionic, 6.1" Super Retina XDR, 48MP Camera'],
            ['name' => 'iPhone 14 128GB', 'category' => 'Smartphone', 'brand' => 'Apple', 'price' => 12499000, 'original_price' => 14999000, 'discount_percent' => 17, 'rating' => 4.8, 'sold' => 25600, 'stock' => 450, 'specs' => 'A15 Bionic, 6.1" Super Retina XDR, Dual Camera'],
            ['name' => 'Samsung Galaxy S24 Ultra 256GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 19999000, 'original_price' => 22999000, 'discount_percent' => 13, 'rating' => 4.9, 'sold' => 8920, 'stock' => 200, 'specs' => 'Snapdragon 8 Gen 3, 6.8" Dynamic AMOLED, 200MP Camera, S Pen, AI Features'],
            ['name' => 'Samsung Galaxy S24+ 256GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 14999000, 'original_price' => 16999000, 'discount_percent' => 12, 'rating' => 4.8, 'sold' => 6540, 'stock' => 180, 'specs' => 'Snapdragon 8 Gen 3, 6.7" Dynamic AMOLED, 50MP Camera'],
            ['name' => 'Samsung Galaxy S24 128GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 11999000, 'original_price' => 13999000, 'discount_percent' => 14, 'rating' => 4.7, 'sold' => 11200, 'stock' => 350, 'specs' => 'Exynos 2400, 6.2" Dynamic AMOLED, 50MP Camera'],
            ['name' => 'Samsung Galaxy A55 5G 256GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 5999000, 'original_price' => 6999000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 28500, 'stock' => 500, 'specs' => 'Exynos 1480, 6.6" Super AMOLED, 50MP OIS Camera'],
            ['name' => 'Samsung Galaxy A35 5G 128GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 4499000, 'original_price' => 5299000, 'discount_percent' => 15, 'rating' => 4.5, 'sold' => 35200, 'stock' => 620, 'specs' => 'Exynos 1380, 6.6" Super AMOLED, 50MP OIS Camera'],
            ['name' => 'Samsung Galaxy A15 5G 128GB', 'category' => 'Smartphone', 'brand' => 'Samsung', 'price' => 2799000, 'original_price' => 3299000, 'discount_percent' => 15, 'rating' => 4.4, 'sold' => 52000, 'stock' => 800, 'specs' => 'Dimensity 6100+, 6.5" Super AMOLED, 50MP Camera'],
            ['name' => 'Xiaomi 14 Ultra 512GB', 'category' => 'Smartphone', 'brand' => 'Xiaomi', 'price' => 17999000, 'original_price' => 19999000, 'discount_percent' => 10, 'rating' => 4.8, 'sold' => 3200, 'stock' => 80, 'specs' => 'Snapdragon 8 Gen 3, 6.73" LTPO AMOLED, Leica Camera 50MP'],
            ['name' => 'Xiaomi 14 256GB', 'category' => 'Smartphone', 'brand' => 'Xiaomi', 'price' => 11999000, 'original_price' => 13499000, 'discount_percent' => 11, 'rating' => 4.7, 'sold' => 5800, 'stock' => 150, 'specs' => 'Snapdragon 8 Gen 3, 6.36" LTPO AMOLED, Leica Camera'],
            ['name' => 'Xiaomi Redmi Note 13 Pro+ 5G 256GB', 'category' => 'Smartphone', 'brand' => 'Xiaomi', 'price' => 4999000, 'original_price' => 5799000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 42000, 'stock' => 700, 'specs' => 'Dimensity 7200 Ultra, 6.67" AMOLED 120Hz, 200MP Camera'],
            ['name' => 'Xiaomi Redmi Note 13 5G 128GB', 'category' => 'Smartphone', 'brand' => 'Xiaomi', 'price' => 2999000, 'original_price' => 3499000, 'discount_percent' => 14, 'rating' => 4.5, 'sold' => 65000, 'stock' => 900, 'specs' => 'Dimensity 6080, 6.67" AMOLED 120Hz, 108MP Camera'],
            ['name' => 'Xiaomi POCO X6 Pro 256GB', 'category' => 'Smartphone', 'brand' => 'Xiaomi', 'price' => 4499000, 'original_price' => 5299000, 'discount_percent' => 15, 'rating' => 4.6, 'sold' => 28000, 'stock' => 450, 'specs' => 'Dimensity 8300 Ultra, 6.67" AMOLED 120Hz, 64MP OIS'],
            ['name' => 'OPPO Find X7 Ultra 256GB', 'category' => 'Smartphone', 'brand' => 'OPPO', 'price' => 16999000, 'original_price' => 18999000, 'discount_percent' => 11, 'rating' => 4.8, 'sold' => 2100, 'stock' => 60, 'specs' => 'Snapdragon 8 Gen 3, 6.82" LTPO AMOLED, Hasselblad Camera'],
            ['name' => 'OPPO Reno 11 Pro 5G 256GB', 'category' => 'Smartphone', 'brand' => 'OPPO', 'price' => 7499000, 'original_price' => 8499000, 'discount_percent' => 12, 'rating' => 4.6, 'sold' => 12500, 'stock' => 280, 'specs' => 'Dimensity 8200, 6.7" AMOLED 120Hz, 50MP OIS Camera'],
            ['name' => 'OPPO Reno 11 5G 256GB', 'category' => 'Smartphone', 'brand' => 'OPPO', 'price' => 5499000, 'original_price' => 6299000, 'discount_percent' => 13, 'rating' => 4.5, 'sold' => 18900, 'stock' => 380, 'specs' => 'Dimensity 7050, 6.7" AMOLED 120Hz, 64MP Camera'],
            ['name' => 'OPPO A79 5G 128GB', 'category' => 'Smartphone', 'brand' => 'OPPO', 'price' => 3299000, 'original_price' => 3799000, 'discount_percent' => 13, 'rating' => 4.4, 'sold' => 32000, 'stock' => 550, 'specs' => 'Dimensity 6020, 6.72" LCD 90Hz, 50MP Camera'],
            ['name' => 'Vivo X100 Pro 256GB', 'category' => 'Smartphone', 'brand' => 'Vivo', 'price' => 14999000, 'original_price' => 16999000, 'discount_percent' => 12, 'rating' => 4.8, 'sold' => 4500, 'stock' => 100, 'specs' => 'Dimensity 9300, 6.78" LTPO AMOLED, ZEISS Camera 50MP'],
            ['name' => 'Vivo V30 Pro 5G 256GB', 'category' => 'Smartphone', 'brand' => 'Vivo', 'price' => 6999000, 'original_price' => 7999000, 'discount_percent' => 13, 'rating' => 4.6, 'sold' => 9800, 'stock' => 220, 'specs' => 'Snapdragon 7 Gen 3, 6.78" AMOLED, ZEISS Portrait Camera'],
            ['name' => 'Vivo V30 5G 256GB', 'category' => 'Smartphone', 'brand' => 'Vivo', 'price' => 5499000, 'original_price' => 6299000, 'discount_percent' => 13, 'rating' => 4.5, 'sold' => 15200, 'stock' => 340, 'specs' => 'Snapdragon 7 Gen 1, 6.78" AMOLED, 50MP OIS Camera'],
            ['name' => 'Vivo Y28 5G 128GB', 'category' => 'Smartphone', 'brand' => 'Vivo', 'price' => 2499000, 'original_price' => 2899000, 'discount_percent' => 14, 'rating' => 4.3, 'sold' => 45000, 'stock' => 750, 'specs' => 'Dimensity 6020, 6.56" LCD 90Hz, 50MP Camera'],
            ['name' => 'Realme GT 5 Pro 256GB', 'category' => 'Smartphone', 'brand' => 'Realme', 'price' => 8999000, 'original_price' => 10499000, 'discount_percent' => 14, 'rating' => 4.7, 'sold' => 6200, 'stock' => 150, 'specs' => 'Snapdragon 8 Gen 3, 6.78" LTPO AMOLED, 50MP OIS'],
            ['name' => 'Realme 12 Pro+ 5G 256GB', 'category' => 'Smartphone', 'brand' => 'Realme', 'price' => 5999000, 'original_price' => 6999000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 11500, 'stock' => 260, 'specs' => 'Snapdragon 7s Gen 2, 6.7" AMOLED 120Hz, Periscope Camera'],
            ['name' => 'Realme C67 128GB', 'category' => 'Smartphone', 'brand' => 'Realme', 'price' => 1999000, 'original_price' => 2499000, 'discount_percent' => 20, 'rating' => 4.3, 'sold' => 68000, 'stock' => 950, 'specs' => 'Snapdragon 685, 6.72" IPS 90Hz, 108MP Camera'],
            ['name' => 'Google Pixel 8 Pro 128GB', 'category' => 'Smartphone', 'brand' => 'Google', 'price' => 14999000, 'original_price' => 16999000, 'discount_percent' => 12, 'rating' => 4.8, 'sold' => 2800, 'stock' => 70, 'specs' => 'Tensor G3, 6.7" LTPO OLED, 50MP Camera, AI Features'],
            ['name' => 'Google Pixel 8 128GB', 'category' => 'Smartphone', 'brand' => 'Google', 'price' => 10999000, 'original_price' => 12499000, 'discount_percent' => 12, 'rating' => 4.7, 'sold' => 4100, 'stock' => 90, 'specs' => 'Tensor G3, 6.2" OLED 120Hz, 50MP Camera'],
            ['name' => 'OnePlus 12 256GB', 'category' => 'Smartphone', 'brand' => 'OnePlus', 'price' => 12999000, 'original_price' => 14999000, 'discount_percent' => 13, 'rating' => 4.8, 'sold' => 3500, 'stock' => 85, 'specs' => 'Snapdragon 8 Gen 3, 6.82" LTPO AMOLED, Hasselblad Camera'],
            ['name' => 'Nothing Phone (2) 256GB', 'category' => 'Smartphone', 'brand' => 'Nothing', 'price' => 9499000, 'original_price' => 10999000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 5200, 'stock' => 120, 'specs' => 'Snapdragon 8+ Gen 1, 6.7" LTPO OLED, Glyph Interface'],
        ];
    }
    
    private function getLaptops() {
        return [
            ['name' => 'MacBook Pro 14" M3 Pro 512GB', 'category' => 'Laptop', 'brand' => 'Apple', 'price' => 32999000, 'original_price' => 35999000, 'discount_percent' => 8, 'rating' => 4.9, 'sold' => 3200, 'stock' => 80, 'specs' => 'M3 Pro, 18GB RAM, 14.2" Liquid Retina XDR, 17 jam baterai'],
            ['name' => 'MacBook Air 15" M3 256GB', 'category' => 'Laptop', 'brand' => 'Apple', 'price' => 21999000, 'original_price' => 23999000, 'discount_percent' => 8, 'rating' => 4.9, 'sold' => 5800, 'stock' => 150, 'specs' => 'M3, 8GB RAM, 15.3" Liquid Retina, 18 jam baterai'],
            ['name' => 'MacBook Air 13" M3 256GB', 'category' => 'Laptop', 'brand' => 'Apple', 'price' => 18499000, 'original_price' => 19999000, 'discount_percent' => 8, 'rating' => 4.9, 'sold' => 12500, 'stock' => 280, 'specs' => 'M3, 8GB RAM, 13.6" Liquid Retina, 18 jam baterai'],
            ['name' => 'ASUS ROG Zephyrus G14 RTX 4070', 'category' => 'Laptop', 'brand' => 'ASUS', 'price' => 28999000, 'original_price' => 32999000, 'discount_percent' => 12, 'rating' => 4.8, 'sold' => 1800, 'stock' => 45, 'specs' => 'Ryzen 9 8945HS, RTX 4070, 32GB RAM, 14" OLED 120Hz'],
            ['name' => 'ASUS ROG Strix G16 RTX 4060', 'category' => 'Laptop', 'brand' => 'ASUS', 'price' => 22999000, 'original_price' => 25999000, 'discount_percent' => 12, 'rating' => 4.7, 'sold' => 2400, 'stock' => 60, 'specs' => 'Intel Core i7-13650HX, RTX 4060, 16GB RAM, 16" 165Hz'],
            ['name' => 'ASUS VivoBook 15 OLED', 'category' => 'Laptop', 'brand' => 'ASUS', 'price' => 9999000, 'original_price' => 11999000, 'discount_percent' => 17, 'rating' => 4.6, 'sold' => 8500, 'stock' => 200, 'specs' => 'Intel Core i5-1335U, 16GB RAM, 512GB SSD, 15.6" OLED'],
            ['name' => 'Lenovo ThinkPad X1 Carbon Gen 11', 'category' => 'Laptop', 'brand' => 'Lenovo', 'price' => 27999000, 'original_price' => 31999000, 'discount_percent' => 13, 'rating' => 4.8, 'sold' => 1200, 'stock' => 35, 'specs' => 'Intel Core i7-1365U vPro, 16GB RAM, 512GB SSD, 14" 2.8K OLED'],
            ['name' => 'Lenovo Legion Pro 5i RTX 4070', 'category' => 'Laptop', 'brand' => 'Lenovo', 'price' => 26999000, 'original_price' => 29999000, 'discount_percent' => 10, 'rating' => 4.7, 'sold' => 1650, 'stock' => 40, 'specs' => 'Intel Core i9-13900HX, RTX 4070, 32GB RAM, 16" 240Hz'],
            ['name' => 'Lenovo IdeaPad Slim 5', 'category' => 'Laptop', 'brand' => 'Lenovo', 'price' => 8999000, 'original_price' => 10499000, 'discount_percent' => 14, 'rating' => 4.5, 'sold' => 9200, 'stock' => 220, 'specs' => 'AMD Ryzen 5 7530U, 16GB RAM, 512GB SSD, 14" IPS'],
            ['name' => 'HP Spectre x360 14', 'category' => 'Laptop', 'brand' => 'HP', 'price' => 24999000, 'original_price' => 27999000, 'discount_percent' => 11, 'rating' => 4.7, 'sold' => 980, 'stock' => 30, 'specs' => 'Intel Core Ultra 7, 16GB RAM, 1TB SSD, 14" 2.8K OLED Touch'],
            ['name' => 'HP Victus 16 RTX 4060', 'category' => 'Laptop', 'brand' => 'HP', 'price' => 16999000, 'original_price' => 19999000, 'discount_percent' => 15, 'rating' => 4.5, 'sold' => 3800, 'stock' => 95, 'specs' => 'Intel Core i7-13700H, RTX 4060, 16GB RAM, 16.1" 144Hz'],
            ['name' => 'Dell XPS 15', 'category' => 'Laptop', 'brand' => 'Dell', 'price' => 28999000, 'original_price' => 32999000, 'discount_percent' => 12, 'rating' => 4.8, 'sold' => 850, 'stock' => 25, 'specs' => 'Intel Core i7-13700H, RTX 4060, 32GB RAM, 15.6" OLED 3.5K'],
            ['name' => 'Acer Nitro V Gaming Laptop', 'category' => 'Laptop', 'brand' => 'Acer', 'price' => 12999000, 'original_price' => 14999000, 'discount_percent' => 13, 'rating' => 4.5, 'sold' => 6500, 'stock' => 180, 'specs' => 'Intel Core i5-13420H, RTX 4050, 16GB RAM, 15.6" 144Hz'],
            ['name' => 'MSI Katana 15 RTX 4060', 'category' => 'Laptop', 'brand' => 'MSI', 'price' => 17999000, 'original_price' => 20999000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 2900, 'stock' => 75, 'specs' => 'Intel Core i7-13620H, RTX 4060, 16GB RAM, 15.6" 144Hz'],
        ];
    }
    
    private function getTablets() {
        return [
            ['name' => 'iPad Pro 12.9" M4 256GB WiFi', 'category' => 'Tablet', 'brand' => 'Apple', 'price' => 18999000, 'original_price' => 20999000, 'discount_percent' => 10, 'rating' => 4.9, 'sold' => 4200, 'stock' => 100, 'specs' => 'M4 Chip, 12.9" Ultra Retina XDR, Face ID, Apple Pencil Pro support'],
            ['name' => 'iPad Pro 11" M4 256GB WiFi', 'category' => 'Tablet', 'brand' => 'Apple', 'price' => 14999000, 'original_price' => 16499000, 'discount_percent' => 9, 'rating' => 4.9, 'sold' => 5800, 'stock' => 140, 'specs' => 'M4 Chip, 11" Ultra Retina XDR, Face ID'],
            ['name' => 'iPad Air 11" M2 128GB WiFi', 'category' => 'Tablet', 'brand' => 'Apple', 'price' => 10499000, 'original_price' => 11499000, 'discount_percent' => 9, 'rating' => 4.8, 'sold' => 8900, 'stock' => 220, 'specs' => 'M2 Chip, 11" Liquid Retina, Touch ID'],
            ['name' => 'iPad 10th Gen 64GB WiFi', 'category' => 'Tablet', 'brand' => 'Apple', 'price' => 7499000, 'original_price' => 8499000, 'discount_percent' => 12, 'rating' => 4.7, 'sold' => 15600, 'stock' => 350, 'specs' => 'A14 Bionic, 10.9" Liquid Retina, Touch ID'],
            ['name' => 'Samsung Galaxy Tab S9 Ultra 256GB', 'category' => 'Tablet', 'brand' => 'Samsung', 'price' => 17999000, 'original_price' => 19999000, 'discount_percent' => 10, 'rating' => 4.8, 'sold' => 2100, 'stock' => 55, 'specs' => 'Snapdragon 8 Gen 2, 14.6" Dynamic AMOLED, S Pen included'],
            ['name' => 'Samsung Galaxy Tab S9+ 256GB', 'category' => 'Tablet', 'brand' => 'Samsung', 'price' => 14499000, 'original_price' => 15999000, 'discount_percent' => 9, 'rating' => 4.7, 'sold' => 3400, 'stock' => 85, 'specs' => 'Snapdragon 8 Gen 2, 12.4" Dynamic AMOLED, S Pen included'],
            ['name' => 'Samsung Galaxy Tab S9 FE 128GB', 'category' => 'Tablet', 'brand' => 'Samsung', 'price' => 7999000, 'original_price' => 8999000, 'discount_percent' => 11, 'rating' => 4.6, 'sold' => 6800, 'stock' => 180, 'specs' => 'Exynos 1380, 10.9" TFT LCD, S Pen included, IP68'],
            ['name' => 'Xiaomi Pad 6 Pro 256GB', 'category' => 'Tablet', 'brand' => 'Xiaomi', 'price' => 5999000, 'original_price' => 6999000, 'discount_percent' => 14, 'rating' => 4.6, 'sold' => 9500, 'stock' => 240, 'specs' => 'Snapdragon 8+ Gen 1, 11" 144Hz LCD, 8600mAh'],
        ];
    }
    
    private function getAudio() {
        return [
            ['name' => 'AirPods Pro 2nd Gen USB-C', 'category' => 'Audio', 'brand' => 'Apple', 'price' => 3999000, 'original_price' => 4299000, 'discount_percent' => 7, 'rating' => 4.9, 'sold' => 25000, 'stock' => 500, 'specs' => 'Active Noise Cancellation, Spatial Audio, USB-C, 6 jam baterai'],
            ['name' => 'AirPods 3rd Gen', 'category' => 'Audio', 'brand' => 'Apple', 'price' => 2799000, 'original_price' => 3099000, 'discount_percent' => 10, 'rating' => 4.7, 'sold' => 18000, 'stock' => 400, 'specs' => 'Spatial Audio, Sweat resistant, 6 jam baterai'],
            ['name' => 'AirPods Max', 'category' => 'Audio', 'brand' => 'Apple', 'price' => 8999000, 'original_price' => 9999000, 'discount_percent' => 10, 'rating' => 4.8, 'sold' => 3500, 'stock' => 80, 'specs' => 'Active Noise Cancellation, Spatial Audio, Premium aluminum'],
            ['name' => 'Samsung Galaxy Buds3 Pro', 'category' => 'Audio', 'brand' => 'Samsung', 'price' => 3299000, 'original_price' => 3699000, 'discount_percent' => 11, 'rating' => 4.7, 'sold' => 8900, 'stock' => 220, 'specs' => 'ANC, 360 Audio, Galaxy AI features, IP57'],
            ['name' => 'Samsung Galaxy Buds FE', 'category' => 'Audio', 'brand' => 'Samsung', 'price' => 1499000, 'original_price' => 1799000, 'discount_percent' => 17, 'rating' => 4.5, 'sold' => 22000, 'stock' => 450, 'specs' => 'Active Noise Cancellation, IPX2, 6 jam baterai'],
            ['name' => 'Sony WH-1000XM5', 'category' => 'Audio', 'brand' => 'Sony', 'price' => 5499000, 'original_price' => 5999000, 'discount_percent' => 8, 'rating' => 4.9, 'sold' => 6200, 'stock' => 150, 'specs' => 'Industry-leading ANC, 30 jam baterai, LDAC'],
            ['name' => 'Sony WF-1000XM5', 'category' => 'Audio', 'brand' => 'Sony', 'price' => 4499000, 'original_price' => 4999000, 'discount_percent' => 10, 'rating' => 4.8, 'sold' => 5800, 'stock' => 140, 'specs' => 'Best-in-class ANC, LDAC, IPX4, 8 jam baterai'],
            ['name' => 'JBL Tour One M2', 'category' => 'Audio', 'brand' => 'JBL', 'price' => 4999000, 'original_price' => 5499000, 'discount_percent' => 9, 'rating' => 4.7, 'sold' => 2800, 'stock' => 70, 'specs' => 'True Adaptive ANC, Spatial Sound, 50 jam baterai'],
            ['name' => 'JBL Tune 770NC', 'category' => 'Audio', 'brand' => 'JBL', 'price' => 1499000, 'original_price' => 1799000, 'discount_percent' => 17, 'rating' => 4.5, 'sold' => 15000, 'stock' => 350, 'specs' => 'Adaptive ANC, 44 jam baterai, JBL Pure Bass'],
        ];
    }
    
    private function getTVs() {
        return [
            ['name' => 'Samsung Neo QLED 8K 65" QN900C', 'category' => 'TV', 'brand' => 'Samsung', 'price' => 54999000, 'original_price' => 64999000, 'discount_percent' => 15, 'rating' => 4.9, 'sold' => 280, 'stock' => 15, 'specs' => '8K AI Upscaling, Neural Quantum Processor, Infinity Screen'],
            ['name' => 'Samsung OLED 4K 55" S90C', 'category' => 'TV', 'brand' => 'Samsung', 'price' => 21999000, 'original_price' => 25999000, 'discount_percent' => 15, 'rating' => 4.8, 'sold' => 850, 'stock' => 45, 'specs' => '4K OLED, Neural Quantum Processor, Dolby Atmos'],
            ['name' => 'Samsung Crystal UHD 4K 55" CU8000', 'category' => 'TV', 'brand' => 'Samsung', 'price' => 8999000, 'original_price' => 10999000, 'discount_percent' => 18, 'rating' => 4.6, 'sold' => 3500, 'stock' => 150, 'specs' => '4K Crystal Processor, Smart TV, HDR'],
            ['name' => 'LG OLED evo 4K 55" C4', 'category' => 'TV', 'brand' => 'LG', 'price' => 22999000, 'original_price' => 26999000, 'discount_percent' => 15, 'rating' => 4.9, 'sold' => 920, 'stock' => 50, 'specs' => 'a9 AI Processor 4K Gen7, Dolby Vision, webOS 24'],
            ['name' => 'LG NanoCell 4K 55" NANO81', 'category' => 'TV', 'brand' => 'LG', 'price' => 9499000, 'original_price' => 11499000, 'discount_percent' => 17, 'rating' => 4.5, 'sold' => 2800, 'stock' => 120, 'specs' => 'NanoCell Technology, a5 AI Processor, HDR10 Pro'],
            ['name' => 'Sony BRAVIA XR 55" A80L OLED', 'category' => 'TV', 'brand' => 'Sony', 'price' => 24999000, 'original_price' => 28999000, 'discount_percent' => 14, 'rating' => 4.9, 'sold' => 680, 'stock' => 35, 'specs' => 'Cognitive Processor XR, XR OLED Contrast Pro, Acoustic Surface Audio+'],
            ['name' => 'Xiaomi TV A Pro 55"', 'category' => 'TV', 'brand' => 'Xiaomi', 'price' => 5999000, 'original_price' => 7499000, 'discount_percent' => 20, 'rating' => 4.5, 'sold' => 8500, 'stock' => 280, 'specs' => '4K UHD, Dolby Vision, Google TV, 60Hz'],
        ];
    }
    
    private function getFashionPria() {
        return [
            ['name' => 'Kemeja Flanel Premium Pria', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 189000, 'original_price' => 299000, 'discount_percent' => 37, 'rating' => 4.6, 'sold' => 45000, 'stock' => 800, 'specs' => 'Bahan katun premium, tersedia ukuran M-XXL, berbagai warna'],
            ['name' => 'Jaket Bomber Pria Waterproof', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 299000, 'original_price' => 450000, 'discount_percent' => 34, 'rating' => 4.7, 'sold' => 28000, 'stock' => 500, 'specs' => 'Bahan parasut waterproof, ukuran M-XXL'],
            ['name' => 'Celana Chino Slim Fit', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 159000, 'original_price' => 249000, 'discount_percent' => 36, 'rating' => 4.5, 'sold' => 52000, 'stock' => 900, 'specs' => 'Bahan katun stretch, ukuran 28-36'],
            ['name' => 'Sepatu Sneakers Pria Casual', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 279000, 'original_price' => 399000, 'discount_percent' => 30, 'rating' => 4.6, 'sold' => 38000, 'stock' => 650, 'specs' => 'Sol karet anti slip, ukuran 39-44'],
            ['name' => 'Kaos Polos Premium Cotton', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 79000, 'original_price' => 129000, 'discount_percent' => 39, 'rating' => 4.5, 'sold' => 125000, 'stock' => 2000, 'specs' => 'Katun combed 30s, ukuran S-XXL, 15 pilihan warna'],
            ['name' => 'Tas Ransel Laptop 15.6"', 'category' => 'Fashion Pria', 'brand' => 'TokoKita Fashion', 'price' => 199000, 'original_price' => 350000, 'discount_percent' => 43, 'rating' => 4.7, 'sold' => 32000, 'stock' => 550, 'specs' => 'Bahan polyester waterproof, slot laptop 15.6", USB port'],
        ];
    }
    
    private function getFashionWanita() {
        return [
            ['name' => 'Dress Casual Wanita Elegant', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 189000, 'original_price' => 299000, 'discount_percent' => 37, 'rating' => 4.7, 'sold' => 35000, 'stock' => 600, 'specs' => 'Bahan premium, ukuran S-XL, berbagai motif'],
            ['name' => 'Blouse Kerja Wanita', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 149000, 'original_price' => 229000, 'discount_percent' => 35, 'rating' => 4.6, 'sold' => 42000, 'stock' => 700, 'specs' => 'Bahan katun, ukuran S-XL, cocok untuk kerja'],
            ['name' => 'Rok Midi A-Line', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 129000, 'original_price' => 199000, 'discount_percent' => 35, 'rating' => 4.5, 'sold' => 28000, 'stock' => 500, 'specs' => 'Bahan premium, ukuran S-XL'],
            ['name' => 'Tas Selempang Wanita Mini', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 159000, 'original_price' => 279000, 'discount_percent' => 43, 'rating' => 4.6, 'sold' => 55000, 'stock' => 850, 'specs' => 'Bahan kulit sintetis, tali adjustable'],
            ['name' => 'Sepatu Heels Wanita 5cm', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 199000, 'original_price' => 329000, 'discount_percent' => 40, 'rating' => 4.5, 'sold' => 22000, 'stock' => 400, 'specs' => 'Heels 5cm, ukuran 36-40, berbagai warna'],
            ['name' => 'Hijab Segi Empat Voal Premium', 'category' => 'Fashion Wanita', 'brand' => 'TokoKita Fashion', 'price' => 59000, 'original_price' => 99000, 'discount_percent' => 40, 'rating' => 4.8, 'sold' => 180000, 'stock' => 3000, 'specs' => 'Bahan voal premium, 115x115cm, 50+ pilihan warna'],
        ];
    }
    
    private function getKecantikan() {
        return [
            ['name' => 'Somethinc Niacinamide Serum', 'category' => 'Kecantikan', 'brand' => 'Somethinc', 'price' => 89000, 'original_price' => 125000, 'discount_percent' => 29, 'rating' => 4.8, 'sold' => 95000, 'stock' => 1500, 'specs' => '10% Niacinamide + Zinc, 20ml, untuk kulit berminyak & berjerawat'],
            ['name' => 'Skintific 5X Ceramide Moisturizer', 'category' => 'Kecantikan', 'brand' => 'Skintific', 'price' => 99000, 'original_price' => 149000, 'discount_percent' => 34, 'rating' => 4.8, 'sold' => 120000, 'stock' => 2000, 'specs' => '5X Ceramide, 80g, untuk semua jenis kulit'],
            ['name' => 'Wardah UV Shield Sunscreen SPF50', 'category' => 'Kecantikan', 'brand' => 'Wardah', 'price' => 49000, 'original_price' => 69000, 'discount_percent' => 29, 'rating' => 4.6, 'sold' => 85000, 'stock' => 1800, 'specs' => 'SPF50 PA++++, 30ml, lightweight'],
            ['name' => 'Avoskin Miraculous Retinol Toner', 'category' => 'Kecantikan', 'brand' => 'Avoskin', 'price' => 169000, 'original_price' => 199000, 'discount_percent' => 15, 'rating' => 4.7, 'sold' => 45000, 'stock' => 800, 'specs' => 'Retinol + Niacinamide, 100ml'],
            ['name' => 'Maybelline Superstay Matte Ink', 'category' => 'Kecantikan', 'brand' => 'Maybelline', 'price' => 109000, 'original_price' => 145000, 'discount_percent' => 25, 'rating' => 4.7, 'sold' => 68000, 'stock' => 1200, 'specs' => 'Lipstik matte tahan 16 jam, berbagai shade'],
            ['name' => 'Implora Urban Lip Cream Matte', 'category' => 'Kecantikan', 'brand' => 'Implora', 'price' => 29000, 'original_price' => 45000, 'discount_percent' => 36, 'rating' => 4.5, 'sold' => 250000, 'stock' => 5000, 'specs' => 'Lip cream matte, berbagai shade, halal'],
        ];
    }
    
    private function getRumahTangga() {
        return [
            ['name' => 'Philips Air Fryer HD9200', 'category' => 'Rumah Tangga', 'brand' => 'Philips', 'price' => 1299000, 'original_price' => 1599000, 'discount_percent' => 19, 'rating' => 4.7, 'sold' => 15000, 'stock' => 350, 'specs' => '4.1L capacity, Rapid Air Technology, 1400W'],
            ['name' => 'Miyako Rice Cooker 1.8L MCM-508', 'category' => 'Rumah Tangga', 'brand' => 'Miyako', 'price' => 289000, 'original_price' => 399000, 'discount_percent' => 28, 'rating' => 4.5, 'sold' => 42000, 'stock' => 800, 'specs' => '1.8 Liter, 3in1 function, anti lengket'],
            ['name' => 'Sharp Kulkas 2 Pintu 225L', 'category' => 'Rumah Tangga', 'brand' => 'Sharp', 'price' => 3299000, 'original_price' => 3999000, 'discount_percent' => 18, 'rating' => 4.6, 'sold' => 8500, 'stock' => 200, 'specs' => '225 Liter, No Frost, Inverter Technology'],
            ['name' => 'LG Mesin Cuci Front Load 8.5kg', 'category' => 'Rumah Tangga', 'brand' => 'LG', 'price' => 5999000, 'original_price' => 7499000, 'discount_percent' => 20, 'rating' => 4.7, 'sold' => 4200, 'stock' => 120, 'specs' => '8.5kg, AI DD Technology, Steam Wash'],
            ['name' => 'Dyson V8 Slim Vacuum Cleaner', 'category' => 'Rumah Tangga', 'brand' => 'Dyson', 'price' => 5499000, 'original_price' => 6499000, 'discount_percent' => 15, 'rating' => 4.8, 'sold' => 3800, 'stock' => 100, 'specs' => 'Cordless, 40 menit runtime, HEPA filter'],
            ['name' => 'Electrolux Blender EBR3646', 'category' => 'Rumah Tangga', 'brand' => 'Electrolux', 'price' => 599000, 'original_price' => 799000, 'discount_percent' => 25, 'rating' => 4.5, 'sold' => 18000, 'stock' => 450, 'specs' => '1.5L glass jar, 450W, 2 speed + pulse'],
        ];
    }
    
    private function getMakanan() {
        return [
            ['name' => 'Indomie Goreng 1 Dus (40 pcs)', 'category' => 'Makanan & Minuman', 'brand' => 'Indomie', 'price' => 115000, 'original_price' => 140000, 'discount_percent' => 18, 'rating' => 4.9, 'sold' => 250000, 'stock' => 5000, 'specs' => '40 bungkus per dus, rasa original'],
            ['name' => 'Good Day Cappuccino 1 Karton', 'category' => 'Makanan & Minuman', 'brand' => 'Good Day', 'price' => 89000, 'original_price' => 110000, 'discount_percent' => 19, 'rating' => 4.6, 'sold' => 85000, 'stock' => 2000, 'specs' => '24 botol @250ml per karton'],
            ['name' => 'Chitato Lite All Variant 1 Dus', 'category' => 'Makanan & Minuman', 'brand' => 'Chitato', 'price' => 95000, 'original_price' => 120000, 'discount_percent' => 21, 'rating' => 4.5, 'sold' => 45000, 'stock' => 1200, 'specs' => '12 pcs per dus, berbagai rasa'],
            ['name' => 'Oreo Vanilla 1 Karton', 'category' => 'Makanan & Minuman', 'brand' => 'Oreo', 'price' => 125000, 'original_price' => 156000, 'discount_percent' => 20, 'rating' => 4.7, 'sold' => 38000, 'stock' => 900, 'specs' => '24 pcs per karton, rasa vanilla'],
            ['name' => 'Aqua Botol 600ml 1 Dus', 'category' => 'Makanan & Minuman', 'brand' => 'Aqua', 'price' => 62000, 'original_price' => 78000, 'discount_percent' => 21, 'rating' => 4.8, 'sold' => 180000, 'stock' => 4000, 'specs' => '24 botol @600ml per dus'],
            ['name' => 'Kopi Kapal Api Special Mix 1 Renceng', 'category' => 'Makanan & Minuman', 'brand' => 'Kapal Api', 'price' => 28000, 'original_price' => 35000, 'discount_percent' => 20, 'rating' => 4.6, 'sold' => 95000, 'stock' => 2500, 'specs' => '10 sachet per renceng, 25g per sachet'],
        ];
    }
}

if (php_sapi_name() === 'cli') {
    $seeder = new ProductSeeder();
    $seeder->seed();
}
