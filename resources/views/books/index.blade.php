<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Web Service - Buku &amp; Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .book-cover { height: 280px; object-fit: cover; }
        .card-admin { border: 1px solid #e3e9f3; }
        .badge-status { font-size: 0.8rem; }
        .ai-box { white-space: pre-wrap; font-size: 0.9rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">UTS Web Service</a>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold">Dashboard Buku</h1>
        <p class="text-muted mb-0">Role: <strong>{{ auth()->user()->role }}</strong>. Login untuk melihat fitur yang sesuai.</p>
    </div>

    <div class="row g-4">
        @if(auth()->user()->role === 'admin')
            <div class="col-xl-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Admin Panel</h5>
                        <p class="text-muted">Tambah buku tanpa upload file. Hapus buku hanya untuk admin.</p>
                        <form id="bookForm">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" class="form-control" id="judul" name="judul" required>
                            </div>
                            <div class="mb-3">
                                <label for="penulis" class="form-label">Penulis</label>
                                <input type="text" class="form-control" id="penulis" name="penulis" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" min="0" value="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" min="1900" max="2099" step="1">
                            </div>
                            <div class="mb-3">
                                <label for="cover" class="form-label">Cover</label>
                                <input type="text" class="form-control" id="cover" name="cover" placeholder="contoh: buku1.jpg atau /images/buku1.jpg">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Tambah Buku</button>
                        </form>
                    </div>
                </div>
                <div class="card shadow-sm mt-4 loan-card">
                    <div class="card-body">
                        <h5 class="card-title">Riwayat Peminjaman</h5>
                        <div id="loanList" class="list-group list-group-flush"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
        @else
            <div class="col-12">
        @endif
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-0">Daftar Buku</h5>
                        <p class="text-muted mb-0">Klik Pinjam untuk meminjam buku, atau Analisis AI untuk rekomendasi stok.</p>
                    </div>
                    <button class="btn btn-success" id="refreshBtn">Refresh</button>
                </div>
                <div id="booksGrid" class="row row-cols-1 row-cols-md-2 g-4"></div>
            </div>
        @if(auth()->user()->role !== 'admin')
            <div class="col-12 mt-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Riwayat Peminjaman</h5>
                        <div id="loanList" class="list-group list-group-flush"></div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    const apiBase = '/api';
    const booksGrid = document.querySelector('#booksGrid');
    const loanList = document.querySelector('#loanList');
    const bookForm = document.querySelector('#bookForm');
    const refreshBtn = document.querySelector('#refreshBtn');

    function coverUrl(cover) {
        if (!cover) return '/images/default.svg';
        if (cover.startsWith('/') || cover.startsWith('http')) return cover;
        return `/images/${cover}`;
    }

    function showMessage(message, type = 'success') {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} position-fixed bottom-0 end-0 m-4 shadow-lg`;
        alert.style.zIndex = '1050';
        alert.textContent = message;
        document.body.appendChild(alert);
        setTimeout(() => alert.remove(), 3000);
    }

    async function fetchBooks() {
        const response = await fetch(`${apiBase}/books`);
        const books = await response.json();

        booksGrid.innerHTML = books.map(book => {
            const image = coverUrl(book.cover);
            const stockBadge = book.stok > 0 ? 'bg-success' : 'bg-danger';
            const returned = book.stok > 0 ? '' : 'opacity-75';

            return `
                <div class="col">
                    <div class="card h-100 shadow-sm ${returned}">
                        <img src="${image}" class="card-img-top book-cover" alt="${book.judul}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">${book.judul}</h5>
                            <p class="text-muted mb-1">Penulis: ${book.penulis}</p>
                            <p class="mb-2">Tahun: ${book.tahun ?? '-'}</p>
                            <div class="mb-3">
                                <span class="badge ${stockBadge} badge-status">Stok: ${book.stok}</span>
                            </div>
                            <div class="mt-auto">
                                <button class="btn btn-primary btn-sm w-100 mb-2" onclick="borrowBook(${book.id}, ${JSON.stringify(book.judul)})" ${book.stok <= 0 ? 'disabled' : ''}>Pinjam</button>
                                <button class="btn btn-outline-secondary btn-sm w-100 mb-2" onclick="recommendBook(${book.id})">AI Analisis</button>
                                <button class="btn btn-outline-danger btn-sm w-100" onclick="deleteBook(${book.id})">Hapus</button>
                            </div>
                            <div class="alert alert-info mt-3 p-3 ai-box" id="aiResult-${book.id}" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function fetchLoans() {
        const response = await fetch(`${apiBase}/peminjaman`);
        const loans = await response.json();

        if (loans.length === 0) {
            loanList.innerHTML = '<div class="text-muted">Belum ada peminjaman.</div>';
            return;
        }

        loanList.innerHTML = loans.map(loan => {
            const returned = loan.tanggal_kembali ? 'text-decoration-line-through' : '';
            return `
                <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3">
                    <div>
                        <div class="fw-bold ${returned}">${loan.nama_peminjam}</div>
                        <div class="text-muted">Buku: ${loan.book?.judul ?? 'hapus'}</div>
                        <div class="text-muted">Pinjam: ${loan.tanggal_pinjam}</div>
                        <div class="text-muted">Kembali: ${loan.tanggal_kembali ?? '-'} </div>
                    </div>
                    <div class="text-end">
                        ${loan.tanggal_kembali ? '<span class="badge bg-success">Sudah kembali</span>' : `<button class="btn btn-sm btn-outline-success" onclick="returnBook(${loan.id})">Kembalikan</button>`}
                    </div>
                </div>
            `;
        }).join('');
    }

    async function borrowBook(bookId, title) {
        const nama = prompt(`Nama peminjam untuk buku "${title}"?`);
        if (!nama) return;

        const response = await fetch(`${apiBase}/peminjaman`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nama_peminjam: nama, book_id: bookId }),
        });

        if (response.ok) {
            showMessage('Buku berhasil dipinjam');
            await fetchBooks();
            await fetchLoans();
        } else {
            const error = await response.json();
            showMessage(error.message || 'Gagal meminjam buku', 'danger');
        }
    }

    async function deleteBook(bookId) {
        if (!confirm('Hapus buku ini?')) return;
        await fetch(`${apiBase}/books/${bookId}`, { method: 'DELETE' });
        showMessage('Buku dihapus');
        await fetchBooks();
        await fetchLoans();
    }

    async function recommendBook(bookId) {
        const res = await fetch(`${apiBase}/books/${bookId}`);
        const book = await res.json();

        const aiRes = await fetch(`${apiBase}/ai/recommend-book`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ judul: book.judul, stok: book.stok }),
        });
        const data = await aiRes.json();
        const resultBox = document.querySelector(`#aiResult-${bookId}`);
        resultBox.style.display = 'block';
        resultBox.innerHTML = `<strong>AI Rekomendasi:</strong><br>${data.recommendation || JSON.stringify(data)}`;
    }

    async function returnBook(id) {
        const response = await fetch(`${apiBase}/peminjaman/${id}/kembali`, { method: 'PUT' });
        if (response.ok) {
            showMessage('Buku dikembalikan');
            await fetchBooks();
            await fetchLoans();
        } else {
            const error = await response.json();
            showMessage(error.message || 'Gagal mengembalikan buku', 'danger');
        }
    }

    if (bookForm) {
        bookForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const formData = new FormData(bookForm);
            const payload = {
                judul: formData.get('judul'),
                penulis: formData.get('penulis'),
                stok: parseInt(formData.get('stok'), 10),
                tahun: formData.get('tahun') || null,
                cover: formData.get('cover') || null,
            };

            const response = await fetch(`${apiBase}/books`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });

            if (response.ok) {
                bookForm.reset();
                showMessage('Buku berhasil ditambahkan');
                await fetchBooks();
                await fetchLoans();
            } else {
                const error = await response.json();
                showMessage(error.errors ? Object.values(error.errors).flat().join(' ') : 'Gagal menambahkan buku', 'danger');
            }
        });
    }

    refreshBtn?.addEventListener('click', async () => {
        await fetchBooks();
        await fetchLoans();
    });

    fetchBooks();
    fetchLoans();
</script>
</body>
</html>
