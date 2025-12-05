<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Management - CS Agent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 40px -10px rgba(0,0,0,0.15); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">
    <div class="min-h-screen flex flex-col">
        <header class="gradient-bg text-white p-4 sm:p-6 shadow-lg sticky top-0 z-50">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold">FAQ Management</h1>
                        <p class="text-xs sm:text-sm text-white/80">Kelola pertanyaan & jawaban</p>
                    </div>
                </div>
                <a href="?page=chat" class="flex items-center space-x-2 bg-white/20 hover:bg-white/30 transition-all duration-300 rounded-full px-3 py-2 sm:px-4 sm:py-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span class="text-sm font-medium hidden sm:inline">Kembali ke Chat</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 max-w-6xl mx-auto w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6" id="statsContainer">
                <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-slate-100 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs sm:text-sm text-slate-500">Total FAQ</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800" id="totalFAQs">0</p>
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 gradient-bg rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-slate-100 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs sm:text-sm text-slate-500">Kategori</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800" id="totalCategories">0</p>
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-500 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-slate-100 card-hover sm:col-span-2">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="text-xs sm:text-sm text-slate-500">Database</p>
                            <p class="text-sm sm:text-base font-medium text-slate-800">SQLite dengan PDO Driver</p>
                        </div>
                        <button onclick="seedDatabase()" id="seedButton" class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition-all duration-300 flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Generate 1000 FAQ</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 mb-6">
                <div class="p-4 sm:p-5 border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h2 class="text-lg font-semibold text-slate-800">Daftar FAQ</h2>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="relative flex-1 sm:flex-none">
                                <input type="text" id="searchInput" placeholder="Cari FAQ..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <select id="categoryFilter" class="px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300">
                                <option value="">Semua Kategori</option>
                            </select>
                            <button onclick="openModal()" class="gradient-bg text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition-all duration-300 flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Tambah FAQ</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pertanyaan</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider hidden md:table-cell">Jawaban</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider hidden sm:table-cell">Kategori</th>
                                <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="faqTableBody" class="divide-y divide-slate-100">
                        </tbody>
                    </table>
                </div>
                <div class="p-4 sm:p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-slate-500" id="paginationInfo">Menampilkan 0 dari 0 FAQ</p>
                    <div class="flex items-center space-x-2">
                        <button onclick="prevPage()" id="prevBtn" class="px-3 py-2 text-sm text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Sebelumnya
                        </button>
                        <span class="px-3 py-2 text-sm text-slate-600" id="pageInfo">Halaman 1</span>
                        <button onclick="nextPage()" id="nextBtn" class="px-3 py-2 text-sm text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Selanjutnya
                        </button>
                    </div>
                </div>
            </div>
        </main>

        <footer class="text-center py-4 px-4 text-xs text-slate-400">
            CS Agent - FAQ Management System
        </footer>
    </div>

    <div id="faqModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-hidden" id="modalContent">
            <div class="gradient-bg text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold" id="modalTitle">Tambah FAQ Baru</h3>
                <button onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="faqForm" class="p-6 overflow-y-auto max-h-[calc(90vh-140px)]">
                <input type="hidden" id="faqId">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea id="faqQuestion" rows="2" required class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300 resize-none" placeholder="Masukkan pertanyaan..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jawaban <span class="text-red-500">*</span></label>
                        <textarea id="faqAnswer" rows="4" required class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300 resize-none" placeholder="Masukkan jawaban..."></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                            <input type="text" id="faqCategory" class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300" placeholder="General" value="General">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Keywords</label>
                            <input type="text" id="faqKeywords" class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all duration-300" placeholder="kata, kunci, terkait">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 rounded-xl hover:bg-slate-200 transition-all duration-300">
                        Batal
                    </button>
                    <button type="submit" class="gradient-bg text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition-all duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="toast" class="fixed bottom-4 right-4 z-50 hidden">
        <div class="bg-slate-800 text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-3">
            <svg id="toastIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span id="toastMessage">Berhasil!</span>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const perPage = 20;
        let totalFAQs = 0;
        let searchTimeout = null;

        async function loadStats() {
            try {
                const response = await fetch('/api.php?action=get_stats');
                const data = await response.json();
                if (data.success) {
                    document.getElementById('totalFAQs').textContent = data.total_faqs.toLocaleString();
                    document.getElementById('totalCategories').textContent = data.total_categories;
                    totalFAQs = data.total_faqs;
                    
                    const categoryFilter = document.getElementById('categoryFilter');
                    categoryFilter.innerHTML = '<option value="">Semua Kategori</option>';
                    data.categories.forEach(cat => {
                        categoryFilter.innerHTML += `<option value="${cat}">${cat}</option>`;
                    });
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        async function loadFAQs(search = '', category = '') {
            try {
                let url = `/api.php?action=get_faqs&limit=${perPage}&offset=${(currentPage - 1) * perPage}`;
                if (category) url += `&category=${encodeURIComponent(category)}`;
                
                if (search) {
                    url = `/api.php?action=search_faqs&q=${encodeURIComponent(search)}`;
                }
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    renderFAQTable(data.faqs);
                    updatePagination(data.total || data.faqs.length);
                }
            } catch (error) {
                console.error('Error loading FAQs:', error);
            }
        }

        function renderFAQTable(faqs) {
            const tbody = document.getElementById('faqTableBody');
            
            if (faqs.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-lg font-medium">Belum ada FAQ</p>
                            <p class="text-sm mt-1">Klik tombol "Tambah FAQ" atau "Generate 1000 FAQ"</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = faqs.map((faq, index) => `
                <tr class="hover:bg-slate-50 transition-colors faq-row" style="opacity: 0; transform: translateY(10px);">
                    <td class="px-4 sm:px-6 py-4">
                        <p class="text-sm font-medium text-slate-800 line-clamp-2">${escapeHtml(faq.question)}</p>
                    </td>
                    <td class="px-4 sm:px-6 py-4 hidden md:table-cell">
                        <p class="text-sm text-slate-600 line-clamp-2">${escapeHtml(faq.answer)}</p>
                    </td>
                    <td class="px-4 sm:px-6 py-4 hidden sm:table-cell">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">${escapeHtml(faq.category)}</span>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <button onclick="editFAQ(${faq.id})" class="p-2 text-slate-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button onclick="deleteFAQ(${faq.id})" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
            
            gsap.to('.faq-row', {
                opacity: 1,
                y: 0,
                duration: 0.3,
                stagger: 0.03,
                ease: "power2.out"
            });
        }

        function updatePagination(total) {
            const totalPages = Math.ceil(total / perPage);
            const start = (currentPage - 1) * perPage + 1;
            const end = Math.min(currentPage * perPage, total);
            
            document.getElementById('paginationInfo').textContent = `Menampilkan ${start}-${end} dari ${total} FAQ`;
            document.getElementById('pageInfo').textContent = `Halaman ${currentPage} dari ${totalPages || 1}`;
            
            document.getElementById('prevBtn').disabled = currentPage <= 1;
            document.getElementById('nextBtn').disabled = currentPage >= totalPages;
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                loadFAQs(document.getElementById('searchInput').value, document.getElementById('categoryFilter').value);
            }
        }

        function nextPage() {
            currentPage++;
            loadFAQs(document.getElementById('searchInput').value, document.getElementById('categoryFilter').value);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function openModal(faq = null) {
            const modal = document.getElementById('faqModal');
            const modalContent = document.getElementById('modalContent');
            
            document.getElementById('faqId').value = faq?.id || '';
            document.getElementById('faqQuestion').value = faq?.question || '';
            document.getElementById('faqAnswer').value = faq?.answer || '';
            document.getElementById('faqCategory').value = faq?.category || 'General';
            document.getElementById('faqKeywords').value = faq?.keywords || '';
            document.getElementById('modalTitle').textContent = faq ? 'Edit FAQ' : 'Tambah FAQ Baru';
            
            modal.classList.remove('hidden');
            gsap.fromTo(modalContent, 
                { opacity: 0, scale: 0.9, y: 20 },
                { opacity: 1, scale: 1, y: 0, duration: 0.3, ease: "back.out(1.5)" }
            );
        }

        function closeModal() {
            const modal = document.getElementById('faqModal');
            const modalContent = document.getElementById('modalContent');
            
            gsap.to(modalContent, {
                opacity: 0,
                scale: 0.9,
                y: 20,
                duration: 0.2,
                ease: "power2.in",
                onComplete: () => modal.classList.add('hidden')
            });
        }

        async function editFAQ(id) {
            try {
                const response = await fetch(`/api.php?action=get_faq&id=${id}`);
                const data = await response.json();
                if (data.success) {
                    openModal(data.faq);
                }
            } catch (error) {
                showToast('Gagal memuat FAQ', false);
            }
        }

        async function deleteFAQ(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus FAQ ini?')) return;
            
            try {
                const response = await fetch('/api.php?action=delete_faq', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast('FAQ berhasil dihapus');
                    loadStats();
                    loadFAQs();
                } else {
                    showToast('Gagal menghapus FAQ', false);
                }
            } catch (error) {
                showToast('Gagal menghapus FAQ', false);
            }
        }

        async function seedDatabase() {
            const button = document.getElementById('seedButton');
            const originalText = button.innerHTML;
            
            button.disabled = true;
            button.innerHTML = `
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Generating...</span>
            `;
            
            try {
                const response = await fetch('/database/seeder.php?action=seed');
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message);
                    loadStats();
                    loadFAQs();
                } else {
                    showToast('Gagal generate FAQ', false);
                }
            } catch (error) {
                showToast('Gagal generate FAQ', false);
            }
            
            button.disabled = false;
            button.innerHTML = originalText;
        }

        function showToast(message, success = true) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = document.getElementById('toastIcon');
            
            toastMessage.textContent = message;
            toastIcon.innerHTML = success 
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
            toastIcon.classList.toggle('text-green-400', success);
            toastIcon.classList.toggle('text-red-400', !success);
            
            toast.classList.remove('hidden');
            gsap.fromTo(toast, 
                { opacity: 0, y: 20, x: 20 },
                { opacity: 1, y: 0, x: 0, duration: 0.3, ease: "back.out(1.5)" }
            );
            
            setTimeout(() => {
                gsap.to(toast, {
                    opacity: 0,
                    y: 20,
                    x: 20,
                    duration: 0.2,
                    onComplete: () => toast.classList.add('hidden')
                });
            }, 3000);
        }

        document.getElementById('faqForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const id = document.getElementById('faqId').value;
            const faqData = {
                question: document.getElementById('faqQuestion').value,
                answer: document.getElementById('faqAnswer').value,
                category: document.getElementById('faqCategory').value || 'General',
                keywords: document.getElementById('faqKeywords').value
            };
            
            if (id) faqData.id = parseInt(id);
            
            try {
                const response = await fetch(`/api.php?action=${id ? 'update_faq' : 'create_faq'}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(faqData)
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast(id ? 'FAQ berhasil diperbarui' : 'FAQ berhasil ditambahkan');
                    closeModal();
                    loadStats();
                    loadFAQs();
                } else {
                    showToast(data.error || 'Gagal menyimpan FAQ', false);
                }
            } catch (error) {
                showToast('Gagal menyimpan FAQ', false);
            }
        });

        document.getElementById('searchInput').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentPage = 1;
                loadFAQs(e.target.value, document.getElementById('categoryFilter').value);
            }, 300);
        });

        document.getElementById('categoryFilter').addEventListener('change', function(e) {
            currentPage = 1;
            loadFAQs(document.getElementById('searchInput').value, e.target.value);
        });

        gsap.from('#statsContainer > div', {
            opacity: 0,
            y: 20,
            duration: 0.5,
            stagger: 0.1,
            ease: "power2.out"
        });

        loadStats();
        loadFAQs();
    </script>
</body>
</html>
