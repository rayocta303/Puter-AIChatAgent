# CS Agent - AI Chat Customer Service

## Overview
Prototipe AI chat agent untuk customer service 24 jam menggunakan:
- **Backend**: Vanilla PHP modular (native)
- **Database**: SQLite dengan PDO driver
- **Frontend**: Tailwind CSS (CDN), GSAP animations (CDN)
- **AI Engine**: Puter.js dengan model GPT-4o untuk memproses pertanyaan berdasarkan FAQ database
- **Brand**: TokoKita - Platform E-commerce Terpercaya Indonesia

## Project Structure
```
├── config/
│   └── database.php      # Database connection (PDO SQLite)
├── models/
│   └── FAQ.php           # FAQ model dengan CRUD operations
├── controllers/
│   └── APIController.php # API endpoints handler
├── views/
│   ├── chat.php          # Chat interface (main page)
│   └── admin.php         # FAQ management page
├── helpers/
│   └── functions.php     # Utility functions
├── database/
│   └── seeder.php        # 1000 dummy FAQ seeder
├── public/
│   ├── index.php         # Main entry point
│   └── api.php           # API entry point
└── replit.md             # Project documentation
```

## Features
1. **Chat Interface**: Responsive chat UI dengan GSAP animations
2. **AI Agent**: Puter.js AI yang memproses pertanyaan berdasarkan FAQ database
3. **FAQ Management**: CRUD halaman admin tanpa autentikasi
4. **1000 Dummy FAQ**: Pre-populated data dengan 10 kategori berbeda

## How It Works
1. User mengirim pertanyaan melalui chat interface
2. Frontend mengambil context FAQ dari backend
3. Puter.js AI memproses pertanyaan dengan context FAQ
4. AI memberikan jawaban yang relevan berdasarkan FAQ database

## API Endpoints
- `GET /api.php?action=get_faqs` - Get all FAQs
- `GET /api.php?action=get_faq&id=X` - Get single FAQ
- `POST /api.php?action=create_faq` - Create new FAQ
- `POST /api.php?action=update_faq` - Update FAQ
- `POST /api.php?action=delete_faq` - Delete FAQ
- `GET /api.php?action=search_faqs&q=X` - Search FAQs
- `GET /api.php?action=get_context` - Get FAQ context for AI
- `GET /api.php?action=get_categories` - Get all categories
- `GET /api.php?action=get_stats` - Get statistics

## Running the Project
1. Start PHP built-in server on port 5000
2. Access chat at root URL
3. Access FAQ admin at `?page=admin`
4. Click "Generate 1000 FAQ" to seed database

## Security Notes (Prototype)
Ini adalah prototipe tanpa autentikasi sesuai permintaan. Untuk production:
- Tambahkan authentication/login untuk halaman admin
- Implementasi CSRF protection
- Batasi HTTP methods untuk mutating routes
- Tambahkan rate limiting
- Gunakan prepared statements (sudah diimplementasi)

## Recent Changes (December 2025)
- **AI Model**: Menggunakan GPT-4o via Puter.js (sebelumnya claude-3-5-sonnet yang tidak tersedia)
- **UI Template Buttons**: Menambahkan 8 tombol pertanyaan populer dengan ikon dan styling yang lebih baik
- **System Prompt**: Prompt AI yang lebih ketat untuk hanya menjawab dari FAQ database
- **FAQ Data**: 1000 FAQ dengan konteks TokoKita (e-commerce) dan 10 kategori
- **CSS Animations**: Menggunakan CSS animations untuk stabilitas (fallback dari GSAP)

## Technical Notes
- Puter.js menggunakan model `gpt-4o-mini` untuk AI chat (lebih cepat dan efisien)
- FAQ context di-load saat halaman dimuat (max 300 FAQ)
- Streaming response dengan typing cursor animation untuk UX yang lebih baik
- Responsive design dengan Tailwind CSS
