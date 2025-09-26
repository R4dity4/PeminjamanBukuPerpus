@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambahkan Buku Baru</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-book me-2"></i>Judul
                            </label>
                            <input type="text" name="title" class="form-control" required 
                                   value="{{ old('title') }}" placeholder="Masukkan judul buku...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="author" class="form-label">
                                <i class="fas fa-user me-2"></i>Pengarang
                            </label>
                            <input type="text" name="author" class="form-control" required 
                                   value="{{ old('author') }}" placeholder="Masukkan nama pengarang...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="publisher" class="form-label">
                                <i class="fas fa-building me-2"></i>Penerbit
                            </label>
                            <input type="text" name="publisher" class="form-control" required 
                                   value="{{ old('publisher') }}" placeholder="Masukkan nama penerbit...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="stock" class="form-label">
                                <i class="fas fa-boxes me-2"></i>Stok
                            </label>
                            <input type="number" name="stock" class="form-control" required min="0" 
                                   value="{{ old('stock') }}" placeholder="Jumlah stok buku...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-2"></i>Gambar Buku (Opsional)
                            </label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Format: JPEG, PNG, JPG, GIF (Maks. 2MB)
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Simpan Buku
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection