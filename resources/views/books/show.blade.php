@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Buku</h1>
    <div class="card">
        
        <div class="card-body">
            @if($book->image)
                <img src="{{ asset('images/books/'.$book->image) }}" 
                     alt="{{ $book->title }}" 
                     class="img-fluid mb-3" 
                     style="max-height: 300px;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" 
                    style="width: 80px; height: 100px; border-radius: 8px;">
                    <i class="fas fa-book text-muted" style="font-size: 2rem;"></i>
                </div>
            @endif
            <h5 class="card-title">{{ $book->title }}</h5>
            <p class="card-text"><strong>Pengarang:</strong> {{ $book->author }}</p>
            <p class="card-text"><strong>Penerbit:</strong> {{ $book->publisher }}</p>
            <p class="card-text"><strong>Stok:</strong> {{ $book->stock }}</p>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection