@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">History Peminjaman Gw</h3>
                    <small class="text-muted">User ID: {{ request('user_id', 1) }}</small>
                </div>

                <div class="card-body">
                    @if($borrows->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Buku</th>
                                        <th>Penulis</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($borrows as $borrow)
                                    <tr>
                                        <td>{{ $borrow->id }}</td>
                                        <td>
                                            <strong>{{ $borrow->book->title }}</strong><br>
                                            <small class="text-muted">{{ $borrow->book->publisher }}</small>
                                        </td>
                                        <td>{{ $borrow->book->author }}</td>
                                        <td>{{ $borrow->borrowed_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            @if($borrow->returned_at)
                                                <span class="text-success">
                                                    {{ $borrow->returned_at->format('d M Y, H:i') }}
                                                </span>
                                            @else
                                                <span class="text-warning">Belum dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$borrow->returned_at)
                                                <span class="badge bg-warning text-dark">📖 Dipinjam</span>
                                            @else
                                                <span class="badge bg-success">✅ Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$borrow->returned_at)
                                                <form action="{{ route('books.return') }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <input type="hidden" name="borrow_id" value="{{ $borrow->id }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" 
                                                            onclick="return confirm('Yakin mau kembalikan buku ini?')">
                                                        🔄 Kembalikan
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-muted mb-0">
                                        📊 Total peminjaman: <strong>{{ $borrows->count() }}</strong>
                                    </p>
                                </div>
                                <div class="col-md-6 text-end">
                                    <p class="text-muted mb-0">
                                        📖 Sedang dipinjam: <strong>{{ $borrows->where('returned_at', null)->count() }}</strong> |
                                        ✅ Sudah dikembalikan: <strong>{{ $borrows->whereNotNull('returned_at')->count() }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-book-open" style="font-size: 4rem; color: #6c757d;"></i>
                            </div>
                            <h5 class="text-muted">Belum ada history peminjaman nih! 📚</h5>
                            <p class="text-muted">Yuk mulai pinjam buku dari koleksi perpustakaan!</p>
                            <a href="{{ route('books.index') }}" class="btn btn-primary">
                                🔍 Lihat Koleksi Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Form untuk ganti user ID -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">🔍 Lihat History User Lain</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('borrows.my-borrows') }}" method="GET" class="row g-3">
                        <div class="col-md-8">
                            <input type="number" name="user_id" class="form-control" 
                                   placeholder="Masukkan User ID..." 
                                   value="{{ request('user_id', 1) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                🔍 Lihat History
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection