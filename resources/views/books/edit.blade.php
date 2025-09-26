@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Buku</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-book me-2"></i>Judul
                            </label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="author" class="form-label">
                                <i class="fas fa-user me-2"></i>Pengarang
                            </label>
                            <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="publisher" class="form-label">
                                <i class="fas fa-building me-2"></i>Penerbit
                            </label>
                            <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="stock" class="form-label">
                                <i class="fas fa-boxes me-2"></i>Stok
                            </label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock) }}" required min="0">
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-2"></i>Gambar Buku
                            </label>
                            
                            @if($book->image)
                                <div class="mb-2">
                                    <img src="{{ asset('images/books/'.$book->image) }}" 
                                         alt="{{ $book->title }}" 
                                         class="img-thumbnail" 
                                         style="max-height: 200px;">
                                    <p class="text-muted mt-1">Gambar saat ini</p>
                                </div>
                            @endif
                            
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Kosongkan jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF (Maks. 2MB)
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Perbarui Buku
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