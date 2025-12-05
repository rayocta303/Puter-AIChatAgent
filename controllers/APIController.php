<?php

require_once __DIR__ . '/../models/FAQ.php';
require_once __DIR__ . '/../models/Product.php';

class APIController {
    private FAQ $faqModel;
    private Product $productModel;

    public function __construct() {
        $this->faqModel = new FAQ();
        $this->productModel = new Product();
    }

    public function handleRequest(): void {
        header('Content-Type: application/json');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
        
        $method = $_SERVER['REQUEST_METHOD'];
        $action = $_GET['action'] ?? '';

        try {
            switch ($action) {
                case 'get_faqs':
                    $this->getFAQs();
                    break;
                case 'get_faq':
                    $this->getFAQ();
                    break;
                case 'create_faq':
                    $this->createFAQ();
                    break;
                case 'update_faq':
                    $this->updateFAQ();
                    break;
                case 'delete_faq':
                    $this->deleteFAQ();
                    break;
                case 'search':
                case 'search_faqs':
                    $this->searchFAQs();
                    break;
                case 'smart_search':
                    $this->smartSearchFAQs();
                    break;
                case 'find_answer':
                    $this->findAnswer();
                    break;
                case 'get_context':
                    $this->getContext();
                    break;
                case 'get_categories':
                    $this->getCategories();
                    break;
                case 'get_stats':
                    $this->getStats();
                    break;
                case 'get_popular':
                    $this->getPopularQuestions();
                    break;
                case 'get_by_category':
                    $this->getByCategory();
                    break;
                case 'api_docs':
                    $this->getApiDocs();
                    break;
                case 'search_products':
                    $this->searchProducts();
                    break;
                case 'get_products':
                    $this->getProducts();
                    break;
                case 'get_product':
                    $this->getProduct();
                    break;
                case 'get_product_categories':
                    $this->getProductCategories();
                    break;
                case 'get_product_brands':
                    $this->getProductBrands();
                    break;
                case 'create_product':
                    $this->createProduct();
                    break;
                case 'update_product':
                    $this->updateProduct();
                    break;
                case 'delete_product':
                    $this->deleteProduct();
                    break;
                case 'combined_search':
                    $this->combinedSearch();
                    break;
                default:
                    $this->sendError('Invalid action. Use action=api_docs to see available endpoints.', 400);
            }
        } catch (Exception $e) {
            $this->sendError($e->getMessage(), 500);
        }
    }

    private function getFAQs(): void {
        $limit = (int) ($_GET['limit'] ?? 100);
        $offset = (int) ($_GET['offset'] ?? 0);
        $category = $_GET['category'] ?? '';

        if ($category) {
            $faqs = $this->faqModel->getByCategory($category, $limit);
        } else {
            $faqs = $this->faqModel->getAll($limit, $offset);
        }

        $this->sendSuccess([
            'faqs' => $faqs,
            'count' => count($faqs),
            'total' => $this->faqModel->count(),
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    private function getFAQ(): void {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            $this->sendError('FAQ ID is required', 400);
            return;
        }

        $faq = $this->faqModel->getById($id);
        if (!$faq) {
            $this->sendError('FAQ not found', 404);
            return;
        }

        $this->sendSuccess(['faq' => $faq]);
    }

    private function createFAQ(): void {
        $data = $this->getJsonInput();
        
        if (empty($data['question']) || empty($data['answer'])) {
            $this->sendError('Question and answer are required', 400);
            return;
        }

        $id = $this->faqModel->create(
            $data['question'],
            $data['answer'],
            $data['category'] ?? 'General',
            $data['keywords'] ?? ''
        );

        $this->sendSuccess([
            'message' => 'FAQ created successfully',
            'id' => $id
        ]);
    }

    private function updateFAQ(): void {
        $data = $this->getJsonInput();
        $id = (int) ($data['id'] ?? 0);

        if (!$id) {
            $this->sendError('FAQ ID is required', 400);
            return;
        }

        if (empty($data['question']) || empty($data['answer'])) {
            $this->sendError('Question and answer are required', 400);
            return;
        }

        $success = $this->faqModel->update(
            $id,
            $data['question'],
            $data['answer'],
            $data['category'] ?? 'General',
            $data['keywords'] ?? ''
        );

        if ($success) {
            $this->sendSuccess(['message' => 'FAQ updated successfully']);
        } else {
            $this->sendError('Failed to update FAQ', 500);
        }
    }

    private function deleteFAQ(): void {
        $data = $this->getJsonInput();
        $id = (int) ($data['id'] ?? $_GET['id'] ?? 0);

        if (!$id) {
            $this->sendError('FAQ ID is required', 400);
            return;
        }

        $success = $this->faqModel->delete($id);

        if ($success) {
            $this->sendSuccess(['message' => 'FAQ deleted successfully']);
        } else {
            $this->sendError('Failed to delete FAQ', 500);
        }
    }

    private function searchFAQs(): void {
        $query = $_GET['q'] ?? $_GET['query'] ?? '';
        $limit = (int) ($_GET['limit'] ?? 20);
        
        if (empty($query)) {
            $this->sendError('Search query is required. Use ?q=your+query', 400);
            return;
        }

        $faqs = $this->faqModel->search($query, $limit);
        
        $this->sendSuccess([
            'query' => $query,
            'faqs' => $faqs,
            'count' => count($faqs)
        ]);
    }

    private function smartSearchFAQs(): void {
        $query = $_GET['q'] ?? $_GET['query'] ?? '';
        $limit = (int) ($_GET['limit'] ?? 10);
        
        if (empty($query)) {
            $this->sendError('Search query is required. Use ?q=your+query', 400);
            return;
        }

        $faqs = $this->faqModel->smartSearch($query, $limit);
        
        $formattedFaqs = array_map(function($faq) {
            return [
                'id' => $faq['id'],
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'category' => $faq['category'],
                'relevance_score' => $faq['relevance_score'] ?? 0
            ];
        }, $faqs);
        
        $this->sendSuccess([
            'query' => $query,
            'results' => $formattedFaqs,
            'count' => count($formattedFaqs),
            'best_match' => !empty($formattedFaqs) ? $formattedFaqs[0] : null
        ]);
    }

    private function findAnswer(): void {
        $query = $_GET['q'] ?? $_GET['query'] ?? '';
        
        if (empty($query)) {
            $this->sendError('Query is required. Use ?q=your+question', 400);
            return;
        }

        $bestMatch = $this->faqModel->findBestMatch($query);
        $relatedFaqs = $this->faqModel->findRelatedFAQs($query, 5);
        
        if ($bestMatch) {
            $this->sendSuccess([
                'query' => $query,
                'found' => true,
                'answer' => [
                    'id' => $bestMatch['id'],
                    'question' => $bestMatch['question'],
                    'answer' => $bestMatch['answer'],
                    'category' => $bestMatch['category'],
                    'confidence' => $bestMatch['relevance_score'] ?? 0
                ],
                'related_questions' => array_slice(array_map(function($faq) {
                    return [
                        'id' => $faq['id'],
                        'question' => $faq['question'],
                        'category' => $faq['category']
                    ];
                }, $relatedFaqs), 1, 4)
            ]);
        } else {
            $this->sendSuccess([
                'query' => $query,
                'found' => false,
                'message' => 'No matching FAQ found. Please contact our customer service at 021-1500-888 or WhatsApp 0812-8888-9999.',
                'contact' => [
                    'phone' => '021-1500-888',
                    'whatsapp' => '0812-8888-9999',
                    'email' => 'cs@tokokita.id'
                ]
            ]);
        }
    }

    private function getContext(): void {
        $limit = (int) ($_GET['limit'] ?? 200);
        $faqs = $this->faqModel->getAllForContext($limit);
        
        $context = "Berikut adalah daftar FAQ (Frequently Asked Questions) yang tersedia:\n\n";
        foreach ($faqs as $faq) {
            $context .= "Kategori: {$faq['category']}\n";
            $context .= "Q: {$faq['question']}\n";
            $context .= "A: {$faq['answer']}\n";
            $context .= "---\n";
        }

        $this->sendSuccess([
            'context' => $context,
            'count' => count($faqs)
        ]);
    }

    private function getCategories(): void {
        $categories = $this->faqModel->getCategories();
        $this->sendSuccess([
            'categories' => $categories,
            'count' => count($categories)
        ]);
    }

    private function getStats(): void {
        $total = $this->faqModel->count();
        $categories = $this->faqModel->getCategories();
        
        $this->sendSuccess([
            'total_faqs' => $total,
            'total_categories' => count($categories),
            'categories' => $categories
        ]);
    }

    private function getPopularQuestions(): void {
        $limit = (int) ($_GET['limit'] ?? 10);
        $faqs = $this->faqModel->getPopularQuestions($limit);
        
        $this->sendSuccess([
            'popular_questions' => array_map(function($faq) {
                return [
                    'id' => $faq['id'],
                    'question' => $faq['question'],
                    'category' => $faq['category']
                ];
            }, $faqs),
            'count' => count($faqs)
        ]);
    }

    private function getByCategory(): void {
        $category = $_GET['category'] ?? '';
        $limit = (int) ($_GET['limit'] ?? 20);
        
        if (empty($category)) {
            $this->sendError('Category is required', 400);
            return;
        }

        $faqs = $this->faqModel->getByCategory($category, $limit);
        
        $this->sendSuccess([
            'category' => $category,
            'faqs' => $faqs,
            'count' => count($faqs)
        ]);
    }

    private function searchProducts(): void {
        $query = $_GET['q'] ?? $_GET['query'] ?? '';
        $limit = (int) ($_GET['limit'] ?? 10);
        
        if (empty($query)) {
            $this->sendError('Search query is required. Use ?q=your+query', 400);
            return;
        }

        $products = $this->productModel->search($query, $limit);
        
        $formattedProducts = array_map(function($p) {
            return [
                'id' => $p['id'],
                'name' => $p['name'],
                'category' => $p['category'],
                'brand' => $p['brand'],
                'price' => $p['price'],
                'price_formatted' => $this->productModel->formatPrice($p['price']),
                'original_price' => $p['original_price'],
                'discount_percent' => $p['discount_percent'],
                'rating' => $p['rating'],
                'sold' => $p['sold'],
                'stock' => $p['stock'],
                'specs' => $p['specs']
            ];
        }, $products);
        
        $this->sendSuccess([
            'query' => $query,
            'products' => $formattedProducts,
            'count' => count($formattedProducts),
            'context' => $this->productModel->getProductContext($products)
        ]);
    }

    private function getProducts(): void {
        $limit = (int) ($_GET['limit'] ?? 20);
        $offset = (int) ($_GET['offset'] ?? 0);
        $category = $_GET['category'] ?? null;
        
        $products = $this->productModel->getAll($limit, $offset, $category);
        
        $this->sendSuccess([
            'products' => $products,
            'count' => count($products),
            'total' => $this->productModel->count()
        ]);
    }

    private function getProduct(): void {
        $id = (int) ($_GET['id'] ?? 0);
        
        if (!$id) {
            $this->sendError('Product ID is required', 400);
            return;
        }

        $product = $this->productModel->getById($id);
        
        if (!$product) {
            $this->sendError('Product not found', 404);
            return;
        }

        $product['price_formatted'] = $this->productModel->formatPrice($product['price']);
        $this->sendSuccess(['product' => $product]);
    }

    private function getProductCategories(): void {
        $categories = $this->productModel->getCategories();
        $totalProducts = $this->productModel->count();
        $this->sendSuccess([
            'categories' => $categories,
            'count' => count($categories),
            'total_products' => $totalProducts
        ]);
    }

    private function createProduct(): void {
        $data = $this->getJsonInput();
        
        if (empty($data['name']) || empty($data['category']) || !isset($data['price'])) {
            $this->sendError('Name, category, and price are required', 400);
            return;
        }

        $productData = [
            'name' => $data['name'],
            'category' => $data['category'],
            'brand' => $data['brand'] ?? '',
            'price' => (int)$data['price'],
            'original_price' => isset($data['original_price']) ? (int)$data['original_price'] : (int)$data['price'],
            'discount_percent' => $data['discount_percent'] ?? 0,
            'description' => $data['description'] ?? '',
            'stock' => isset($data['stock']) ? (int)$data['stock'] : 100,
            'rating' => $data['rating'] ?? 4.5,
            'sold' => $data['sold'] ?? 0,
            'specs' => $data['specs'] ?? ''
        ];

        $success = $this->productModel->create($productData);

        if ($success) {
            $this->sendSuccess(['message' => 'Product created successfully']);
        } else {
            $this->sendError('Failed to create product', 500);
        }
    }

    private function updateProduct(): void {
        $data = $this->getJsonInput();
        $id = (int)($data['id'] ?? 0);

        if (!$id) {
            $this->sendError('Product ID is required', 400);
            return;
        }

        if (empty($data['name']) || empty($data['category']) || !isset($data['price'])) {
            $this->sendError('Name, category, and price are required', 400);
            return;
        }

        $success = $this->productModel->update(
            $id,
            $data['name'],
            $data['category'],
            $data['brand'] ?? '',
            (int)$data['price'],
            isset($data['original_price']) ? (int)$data['original_price'] : (int)$data['price'],
            $data['discount_percent'] ?? 0,
            $data['description'] ?? '',
            isset($data['stock']) ? (int)$data['stock'] : 100,
            $data['rating'] ?? 4.5,
            $data['sold'] ?? 0,
            $data['specs'] ?? ''
        );

        if ($success) {
            $this->sendSuccess(['message' => 'Product updated successfully']);
        } else {
            $this->sendError('Failed to update product', 500);
        }
    }

    private function deleteProduct(): void {
        $data = $this->getJsonInput();
        $id = (int)($data['id'] ?? $_GET['id'] ?? 0);

        if (!$id) {
            $this->sendError('Product ID is required', 400);
            return;
        }

        $success = $this->productModel->delete($id);

        if ($success) {
            $this->sendSuccess(['message' => 'Product deleted successfully']);
        } else {
            $this->sendError('Failed to delete product', 500);
        }
    }

    private function getProductBrands(): void {
        $category = $_GET['category'] ?? null;
        $brands = $this->productModel->getBrands($category);
        $this->sendSuccess([
            'brands' => $brands,
            'count' => count($brands)
        ]);
    }

    private function combinedSearch(): void {
        $query = $_GET['q'] ?? $_GET['query'] ?? '';
        $limit = (int) ($_GET['limit'] ?? 10);
        
        if (empty($query)) {
            $this->sendError('Search query is required. Use ?q=your+query', 400);
            return;
        }

        $faqs = $this->faqModel->smartSearch($query, $limit);
        $products = $this->productModel->search($query, $limit);
        
        $faqContext = '';
        foreach ($faqs as $i => $faq) {
            $faqContext .= "[FAQ " . ($i + 1) . "] Kategori: {$faq['category']}\n";
            $faqContext .= "Q: {$faq['question']}\n";
            $faqContext .= "A: {$faq['answer']}\n\n";
        }
        
        $productContext = $this->productModel->getProductContext($products);
        
        $this->sendSuccess([
            'query' => $query,
            'faqs' => [
                'results' => array_map(function($f) {
                    return [
                        'id' => $f['id'],
                        'question' => $f['question'],
                        'answer' => $f['answer'],
                        'category' => $f['category']
                    ];
                }, $faqs),
                'count' => count($faqs),
                'context' => $faqContext
            ],
            'products' => [
                'results' => array_map(function($p) {
                    return [
                        'id' => $p['id'],
                        'name' => $p['name'],
                        'category' => $p['category'],
                        'brand' => $p['brand'],
                        'price' => $p['price'],
                        'price_formatted' => $this->productModel->formatPrice($p['price']),
                        'discount_percent' => $p['discount_percent'],
                        'rating' => $p['rating'],
                        'sold' => $p['sold']
                    ];
                }, $products),
                'count' => count($products),
                'context' => $productContext
            ],
            'combined_context' => "=== FAQ RELEVAN ===\n{$faqContext}\n=== PRODUK RELEVAN ===\n{$productContext}"
        ]);
    }

    private function getApiDocs(): void {
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}";
        
        $docs = [
            'api_name' => 'TokoKita FAQ API',
            'version' => '1.0.0',
            'description' => 'Public REST API for TokoKita FAQ and Customer Service',
            'base_url' => $baseUrl . '/api.php',
            'endpoints' => [
                [
                    'action' => 'search',
                    'method' => 'GET',
                    'description' => 'Search FAQs by keyword',
                    'params' => ['q' => 'Search query (required)', 'limit' => 'Max results (default: 20)'],
                    'example' => $baseUrl . '/api.php?action=search&q=pengiriman'
                ],
                [
                    'action' => 'smart_search',
                    'method' => 'GET',
                    'description' => 'Smart search with relevance scoring',
                    'params' => ['q' => 'Search query (required)', 'limit' => 'Max results (default: 10)'],
                    'example' => $baseUrl . '/api.php?action=smart_search&q=cara+belanja'
                ],
                [
                    'action' => 'find_answer',
                    'method' => 'GET',
                    'description' => 'Find best matching answer for a question',
                    'params' => ['q' => 'Question (required)'],
                    'example' => $baseUrl . '/api.php?action=find_answer&q=apa+itu+tokokita'
                ],
                [
                    'action' => 'get_faqs',
                    'method' => 'GET',
                    'description' => 'Get all FAQs with pagination',
                    'params' => ['limit' => 'Max results (default: 100)', 'offset' => 'Offset (default: 0)', 'category' => 'Filter by category'],
                    'example' => $baseUrl . '/api.php?action=get_faqs&limit=10'
                ],
                [
                    'action' => 'get_faq',
                    'method' => 'GET',
                    'description' => 'Get single FAQ by ID',
                    'params' => ['id' => 'FAQ ID (required)'],
                    'example' => $baseUrl . '/api.php?action=get_faq&id=1'
                ],
                [
                    'action' => 'get_categories',
                    'method' => 'GET',
                    'description' => 'Get all FAQ categories',
                    'params' => [],
                    'example' => $baseUrl . '/api.php?action=get_categories'
                ],
                [
                    'action' => 'get_by_category',
                    'method' => 'GET',
                    'description' => 'Get FAQs by category',
                    'params' => ['category' => 'Category name (required)', 'limit' => 'Max results (default: 20)'],
                    'example' => $baseUrl . '/api.php?action=get_by_category&category=Pengiriman'
                ],
                [
                    'action' => 'get_popular',
                    'method' => 'GET',
                    'description' => 'Get popular/common questions',
                    'params' => ['limit' => 'Max results (default: 10)'],
                    'example' => $baseUrl . '/api.php?action=get_popular'
                ],
                [
                    'action' => 'get_stats',
                    'method' => 'GET',
                    'description' => 'Get FAQ statistics',
                    'params' => [],
                    'example' => $baseUrl . '/api.php?action=get_stats'
                ]
            ],
            'contact' => [
                'company' => 'TokoKita',
                'phone' => '021-1500-888',
                'whatsapp' => '0812-8888-9999',
                'email' => 'cs@tokokita.id',
                'website' => 'www.tokokita.id'
            ]
        ];
        
        $this->sendSuccess($docs);
    }

    private function getJsonInput(): array {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }

    private function sendSuccess(array $data): void {
        echo json_encode(array_merge(['success' => true], $data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function sendError(string $message, int $code = 400): void {
        http_response_code($code);
        echo json_encode(['success' => false, 'error' => $message], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
