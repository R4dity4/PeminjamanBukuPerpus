@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Semua Peminjaman - Admin Panel</h3>
                    <span class="badge bg-primary">{{ $borrows->count() }} Total Peminjaman</span>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($borrows->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Buku</th>
                                        <th>Penulis</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Durasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($borrows as $borrow)
                                    <tr>
                                        <td>{{ $borrow->id }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $borrow->user->name ?? 'User #'.$borrow->user_id }}</strong><br>
                                                <small class="text-muted">ID: {{ $borrow->user_id }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $borrow->book->title }}</strong><br>
                                                <small class="text-muted">{{ $borrow->book->publisher }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $borrow->book->author }}</td>
                                        <td>
                                            <small>{{ $borrow->borrowed_at->format('d M Y') }}</small><br>
                                            <small class="text-muted">{{ $borrow->borrowed_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            @if($borrow->returned_at)
                                                <small class="text-success">{{ $borrow->returned_at->format('d M Y') }}</small><br>
                                                <small class="text-muted">{{ $borrow->returned_at->format('H:i') }}</small>
                                            @else
                                                <span class="text-warning">-</span>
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
                                            @if($borrow->returned_at)
                                                @php
                                                    $duration = $borrow->borrowed_at->diffInDays($borrow->returned_at);
                                                @endphp
                                                <small class="text-success">{{ $duration }} hari</small>
                                            @else
                                                @php
                                                    $duration = $borrow->borrowed_at->diffInDays(now());
                                                @endphp
                                                <small class="text-warning">{{ $duration }} hari</small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Statistics -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $borrows->count() }}</h4>
                                        <small>Total Peminjaman</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-dark">
                                    <div class="card-body text-center">
                                        <h4>{{ $borrows->where('returned_at', null)->count() }}</h4>
                                        <small>Sedang Dipinjam</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $borrows->whereNotNull('returned_at')->count() }}</h4>
                                        <small>Sudah Dikembalikan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $borrows->unique('user_id')->count() }}</h4>
                                        <small>Total User Aktif</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #6c757d;"></i>
                            </div>
                            <h5 class="text-muted">Belum ada data peminjaman! 📋</h5>
                            <p class="text-muted">Data peminjaman akan muncul disini ketika ada user yang meminjam buku.</p>
                            <a href="{{ route('books.index') }}" class="btn btn-primary">
                                📚 Kelola Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection