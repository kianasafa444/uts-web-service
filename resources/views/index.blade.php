<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Library Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #f8fafc; }
        .glass-card { background: rgba(255,255,255,0.92); backdrop-filter: blur(18px); }
        .button-primary { @apply bg-sky-600 text-white hover:bg-sky-700; }
        .button-secondary { @apply bg-emerald-600 text-white hover:bg-emerald-700; }
        .button-danger { @apply bg-red-600 text-white hover:bg-red-700; }
    </style>
</head>
<body class="min-h-screen font-sans text-slate-900">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-72 bg-slate-950 text-slate-100 flex-none">
            <div class="px-6 py-8 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-cyan-500 flex items-center justify-center text-lg font-bold">E</div>
                    <div>
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-400">E-Library</p>
                        <h1 class="text-xl font-semibold mt-1">Dashboard</h1>
                    </div>
                </div>
            </div>

            <nav class="px-4 py-6 space-y-2">
                <a href="#overview" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800">Dashboard</a>
                <a href="#books" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800">Kelola Buku</a>
                <a href="#loans" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800">Peminjaman</a>
            </nav>

            <div class="mt-auto px-6 py-8 border-t border-slate-800">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Role</p>
                <p class="mt-2 text-base font-medium">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Member' }}</p>
            </div>
        </aside>

        <div class="flex-1 bg-slate-100">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-lg px-6 py-4 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Selamat datang,</p>
                        <h2 class="text-2xl font-semibold text-slate-900">{{ auth()->user()->name }}</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-2 text-sm text-slate-700 shadow-sm">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-6 py-6 space-y-6">
                <section id="overview" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <p class="text-sm text-slate-500">Total Buku</p>
                        <p id="totalBooks" class="mt-4 text-3xl font-semibold text-slate-900">0</p>
                    </article>
                    <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <p class="text-sm text-slate-500">Total Stok Tersedia</p>
                        <p id="stockCount" class="mt-4 text-3xl font-semibold text-slate-900">0</p>
                    </article>
                    <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <p class="text-sm text-slate-500">Total Peminjaman</p>
                        <p id="loanCount" class="mt-4 text-3xl font-semibold text-slate-900">0</p>
                    </article>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
                    <div class="space-y-6">
                        <article id="books" class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-sm text-slate-500">Data Buku</p>
                                    <h3 class="mt-2 text-2xl font-semibold text-slate-900">Kelola koleksi</h3>
                                </div>
                                <div class="rounded-3xl bg-slate-100 px-4 py-2 text-sm text-slate-600">Role: {{ auth()->user()->role }}</div>
                            </div>

                            <div class="mt-6 overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-slate-700">
                                    <thead class="border-b border-slate-200 text-slate-500">
                                        <tr>
                                            <th class="py-3 px-4">Judul</th>
                                            <th class="py-3 px-4">Penulis</th>
                                            <th class="py-3 px-4">Tahun</th>
                                            <th class="py-3 px-4">Stok</th>
                                            <th class="py-3 px-4 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bookTableBody" class="divide-y divide-slate-200"></tbody>
                                </table>
                            </div>
                        </article>

                        <article id="loans" class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm text-slate-500">Riwayat Peminjaman</p>
                                    <h3 class="mt-2 text-2xl font-semibold text-slate-900">Peminjaman terbaru</h3>
                                </div>
                                <span id="loanStatus" class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-700">Aktif</span>
                            </div>

                            <div class="mt-6 overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-slate-700">
                                    <thead class="border-b border-slate-200 text-slate-500">
                                        <tr>
                                            <th class="py-3 px-4">Nama</th>
                                            <th class="py-3 px-4">Buku</th>
                                            <th class="py-3 px-4">Pinjam</th>
                                            <th class="py-3 px-4">Kembali</th>
                                        </tr>
                                    </thead>
                                    <tbody id="loanBody" class="divide-y divide-slate-200"></tbody>
                                </table>
                            </div>
                        </article>
                    </div>

                    <div class="space-y-6">
                        @if(auth()->user()->role === 'admin')
                        <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                            <div>
                                <p class="text-sm text-slate-500">Tambah Buku</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">Form Buku Baru</h3>
                            </div>

                            <form id="addBookForm" class="mt-6 space-y-4" onsubmit="createBook(event)">
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Judul</label>
                                    <input id="judul" type="text" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100" placeholder="Contoh: Pemrograman Laravel" />
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Penulis</label>
                                    <input id="penulis" type="text" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100" placeholder="Contoh: Budi Santoso" />
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Tahun</label>
                                        <input id="tahun" type="number" required min="1900" max="2099" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100" placeholder="2026" />
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Stok</label>
                                        <input id="stok" type="number" required min="0" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100" placeholder="10" />
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Cover</label>
                                    <input id="cover" type="text" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100" placeholder="cover.jpg" />
                                </div>
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Tambah Buku</button>
                            </form>
                        </article>

                        <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                            <div>
                                <p class="text-sm text-slate-500">Analisis Stok</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">AI Rekomendasi Stok</h3>
                            </div>
                            <div id="analysisBox" class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-4 min-h-[170px] text-sm text-slate-700">
                                Klik tombol <span class="font-semibold">Analisis</span> di baris buku untuk melihat rekomendasi AI.
                            </div>
                        </article>
                        @else
                        <article class="glass-card rounded-3xl border border-slate-200 p-6 shadow-sm">
                            <div>
                                <p class="text-sm text-slate-500">Chat AI</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">Bantuan Rekomendasi</h3>
                            </div>
                            <form id="chatForm" class="mt-6 space-y-4" onsubmit="sendChat(event)">
                                <textarea id="chatMessage" required rows="5" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100" placeholder="Tanyakan rekomendasi buku atau status stok..."></textarea>
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">Kirim Pesan</button>
                            </form>
                            <div id="chatHistory" class="mt-6 space-y-3 rounded-3xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700"></div>
                        </article>
                        @endif
                    </div>
                </section>
            </main>
        </div>
    </div>

    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden max-w-sm rounded-3xl border border-slate-200 bg-white px-5 py-4 shadow-xl"></div>

    <script>
        const role = @json(auth()->user()->role);
        const name = @json(auth()->user()->name);

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `fixed bottom-6 right-6 z-50 max-w-sm rounded-3xl border px-5 py-4 shadow-xl ${type === 'error' ? 'border-red-200 bg-red-50 text-red-700' : 'border-slate-200 bg-white text-slate-900'}`;
            toast.classList.remove('hidden');
            clearTimeout(window.toastTimer);
            window.toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
            }, 3500);
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }

        async function fetchJson(url, options = {}) {
            const response = await fetch(url, { credentials: 'same-origin', ...options });
            const body = await response.json().catch(() => ({}));
            if (!response.ok) {
                const errorText = body.message || body.error || (body.errors ? Object.values(body.errors).flat().join(', ') : null);
                throw new Error(errorText || 'Terjadi kesalahan saat memuat data.');
            }
            return body;
        }

        async function loadBooks() {
            try {
                const books = await fetchJson('/api/books');
                const tableBody = document.getElementById('bookTableBody');
                const totalBooks = document.getElementById('totalBooks');
                const stockCount = document.getElementById('stockCount');

                tableBody.innerHTML = books.length ? books.map(book => {
                    const badgeColor = book.stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700';
                    return `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="whitespace-nowrap py-4 px-4 font-medium text-slate-900">${book.judul}</td>
                            <td class="whitespace-nowrap py-4 px-4">${book.penulis}</td>
                            <td class="whitespace-nowrap py-4 px-4">${book.tahun}</td>
                            <td class="whitespace-nowrap py-4 px-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ${badgeColor}">${book.stok}</span>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2">
                                ${role === 'member' ? `<button type="button" onclick="borrowBook(${book.id}, '${book.judul.replace(/'/g, '&#39;')}')" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 ${book.stok <= 0 ? 'opacity-50 cursor-not-allowed' : ''}" ${book.stok <= 0 ? 'disabled' : ''}>Pinjam</button>` : ''}
                                ${role === 'admin' ? `<button type="button" onclick="analyzeStock(${book.id}, '${book.judul.replace(/'/g, '&#39;')}', ${book.stok})" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">Analisis</button>` : ''}
                                ${role === 'admin' ? `<button type="button" onclick="deleteBook(${book.id})" class="rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Hapus</button>` : ''}
                            </td>
                        </tr>
                    `;
                }).join('') : '<tr><td colspan="5" class="py-8 px-4 text-center text-sm text-slate-500">Belum ada buku. Tambahkan buku baru untuk memulai.</td></tr>';

                totalBooks.textContent = books.length;
                stockCount.textContent = books.reduce((sum, book) => sum + Number(book.stok), 0);
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        async function loadLoans() {
            try {
                const loans = await fetchJson('/api/peminjaman');
                const loanBody = document.getElementById('loanBody');
                const loanCount = document.getElementById('loanCount');
                loanCount.textContent = loans.length;

                loanBody.innerHTML = loans.length ? loans.map(item => `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="whitespace-nowrap py-4 px-4">${item.nama_peminjam}</td>
                        <td class="whitespace-nowrap py-4 px-4">${item.book.judul}</td>
                        <td class="whitespace-nowrap py-4 px-4">${formatDate(item.tanggal_pinjam)}</td>
                        <td class="whitespace-nowrap py-4 px-4">${item.tanggal_kembali ? formatDate(item.tanggal_kembali) : '<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Belum kembali</span>'}</td>
                    </tr>
                `).join('') : '<tr><td colspan="4" class="py-8 px-4 text-center text-sm text-slate-500">Belum ada peminjaman.</td></tr>';
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        async function createBook(event) {
            event.preventDefault();
            try {
                const data = {
                    judul: document.getElementById('judul').value.trim(),
                    penulis: document.getElementById('penulis').value.trim(),
                    tahun: Number(document.getElementById('tahun').value),
                    stok: Number(document.getElementById('stok').value),
                    cover: document.getElementById('cover').value.trim() || 'default-cover.jpg'
                };

                if (!data.judul || !data.penulis || isNaN(data.tahun) || isNaN(data.stok)) {
                    throw new Error('Lengkapi semua data buku terlebih dahulu.');
                }

                await fetchJson('/api/books', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                document.getElementById('addBookForm').reset();
                showToast('Buku berhasil ditambahkan.');
                loadBooks();
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        async function borrowBook(bookId, title) {
            try {
                const borrower = prompt(`Masukkan nama peminjam untuk buku ${title}`);
                if (!borrower) return;

                const result = await fetchJson('/api/peminjaman', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nama_peminjam: borrower, book_id: bookId })
                });

                showToast(result.message || 'Buku berhasil dipinjam.');
                loadBooks();
                loadLoans();
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        async function deleteBook(bookId) {
            if (!confirm('Hapus buku ini? Tindakan ini tidak bisa dibatalkan.')) return;
            try {
                await fetchJson(`/api/books/${bookId}`, { method: 'DELETE' });
                showToast('Buku berhasil dihapus.');
                loadBooks();
                loadLoans();
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        async function analyzeStock(id, title, stok) {
            try {
                const analysis = document.getElementById('analysisBox');
                analysis.innerHTML = '<p class="text-sm text-slate-500">Memproses analisis AI…</p>';

                const result = await fetchJson('/api/ai/recommend-book', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ judul: title, stok: Number(stok) })
                });

                const recommendationText = result.recommendation || 'AI tidak memberikan hasil yang valid.';
                analysis.innerHTML = `
                    <p class="text-sm text-slate-500">Rekomendasi AI untuk: <span class="font-semibold">${title}</span></p>
                    <div class="mt-4 rounded-3xl bg-slate-50 p-4 text-sm leading-7 text-slate-700 shadow-inner">${recommendationText.replace(/\n/g, '<br>')}</div>
                `;
            } catch (error) {
                showToast(error.message, 'error');
                document.getElementById('analysisBox').innerHTML = '<p class="text-sm text-slate-500">Terjadi kesalahan saat memuat analisis AI.</p>';
            }
        }

        async function sendChat(event) {
            event.preventDefault();
            try {
                const messageInput = document.getElementById('chatMessage');
                const message = messageInput.value.trim();
                if (!message) {
                    throw new Error('Tuliskan pertanyaan chat terlebih dahulu.');
                }

                appendChat('Anda', message, 'sender');
                messageInput.value = '';

                const result = await fetchJson('/api/ai/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message })
                });

                appendChat('E-Library AI', result.reply || 'Tidak ada respon dari AI.', 'assistant');
            } catch (error) {
                showToast(error.message, 'error');
            }
        }

        function appendChat(label, text, variant) {
            const container = document.getElementById('chatHistory');
            const bubbleClass = variant === 'sender' ? 'bg-sky-600 text-white self-end' : 'bg-slate-100 text-slate-800';
            const chatItem = document.createElement('div');
            chatItem.className = `flex flex-col gap-2 ${variant === 'sender' ? 'items-end' : 'items-start'}`;
            chatItem.innerHTML = `
                <span class="text-xs uppercase tracking-[0.2em] text-slate-500">${label}</span>
                <div class="max-w-[24rem] rounded-3xl px-4 py-3 text-sm leading-6 ${bubbleClass}">${text.replace(/\n/g, '<br>')}</div>
            `;
            container.appendChild(chatItem);
            container.scrollTop = container.scrollHeight;
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadBooks();
            loadLoans();
        });
    </script>
</body>
</html>
