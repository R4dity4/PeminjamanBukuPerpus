@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-book me-2"></i>Daftar Buku</h1>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Tambah Buku
        </a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Info Buku</th>
                    <th>Stok</th>
                    <th>Actions</th>
                </tr>
            </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>
                    @if($book->image)
                        <img src="{{ asset('images/books/'.$book->image) }}" 
                             alt="{{ $book->title }}" 
                             class="img-thumbnail" 
                             style="width: 80px; height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 100px; border-radius: 8px;">
                            <i class="fas fa-book text-muted" style="font-size: 2rem;"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <div>
                        <strong class="text-primary">{{ $book->title }}</strong><br>
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $book->author }}<br>
                            <i class="fas fa-building me-1"></i>{{ $book->publisher }}
                        </small>
                    </div>
                </td>
                <td>
                    <span class="badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                        <i class="fas fa-book me-1"></i>{{ $book->stock }} tersedia
                    </span>
                </td>
                <td>
                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> Show
                    </a>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    
                    @if($book->stock > 0)
                        <form action="{{ route('books.borrow') }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <input type="hidden" name="user_id" value="1">
                            <button type="submit" class="btn btn-success btn-sm" 
                                    onclick="return confirm('Yakin mau pinjam buku {{ $book->title }}?')">
                                <i class="fas fa-hand-holding"></i> Pinjam
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#stockModal" 
                                data-book-title="{{ $book->title }}"
                                data-book-author="{{ $book->author }}">
                            <i class="fas fa-exclamation-triangle me-1"></i>Stok Habis
                        </button>
                    @endif
                    
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    
    <!-- Modal Info Stok Habis -->
    <div class="modal fade" id="stockModal" tabindex="-1" aria-labelledby="stockModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="stockModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Stok Tidak Tersedia
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-book-open text-warning" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Maaf! Buku "<span id="bookTitle"></span>" sedang tidak tersedia</h5>
                    <p class="text-muted">
                        Buku karya <strong><span id="bookAuthor"></span></strong> ini sedang habis dipinjam. 
                        Silakan coba lagi nanti atau pilih buku lain yang tersedia.
                    </p>
                    <div class="alert alert-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Tips:</strong> Kamu bisa cek di menu "History Saya" atau "Semua Peminjaman" 
                        untuk melihat kapan buku ini dikembalikan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari Buku Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script untuk modal stok habis
    const stockModal = document.getElementById('stockModal');
    stockModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const bookTitle = button.getAttribute('data-book-title');
        const bookAuthor = button.getAttribute('data-book-author');
        
        document.getElementById('bookTitle').textContent = bookTitle;
        document.getElementById('bookAuthor').textContent = bookAuthor;
    });
</script>

@endsection