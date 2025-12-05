<?php

require_once __DIR__ . '/../models/FAQ.php';

class APIController {
    private FAQ $faqModel;

    public function __construct() {
        $this->faqModel = new FAQ();
    }

    public function handleRequest(): void {
        header('Content-Type: application/json');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        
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
                case 'search_faqs':
                    $this->searchFAQs();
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
                default:
                    $this->sendError('Invalid action', 400);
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
            'total' => $this->faqModel->count()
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
        $query = $_GET['q'] ?? '';
        if (empty($query)) {
            $this->sendError('Search query is required', 400);
            return;
        }

        $faqs = $this->faqModel->search($query);
        $this->sendSuccess(['faqs' => $faqs]);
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
        $this->sendSuccess(['categories' => $categories]);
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

    private function getJsonInput(): array {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }

    private function sendSuccess(array $data): void {
        echo json_encode(array_merge(['success' => true], $data));
        exit;
    }

    private function sendError(string $message, int $code = 400): void {
        http_response_code($code);
        echo json_encode(['success' => false, 'error' => $message]);
        exit;
    }
}
