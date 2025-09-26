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
                                                    $totalMinutes = $borrow->borrowed_at->diffInMinutes($borrow->returned_at);
                                                    $days = floor($totalMinutes / (24 * 60));
                                                    $hours = floor(($totalMinutes % (24 * 60)) / 60);
                                                    $minutes = $totalMinutes % 60;
                                                @endphp
                                                <small class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    @if($days > 0)
                                                        {{ $days }} hari 
                                                    @endif
                                                    @if($hours > 0)
                                                        {{ $hours }} jam 
                                                    @endif
                                                    @if($minutes > 0 || ($days == 0 && $hours == 0))
                                                        {{ $minutes }} menit
                                                    @endif
                                                </small>
                                            @else
                                                <small class="text-warning live-duration" 
                                                       data-borrowed-at="{{ $borrow->borrowed_at->toISOString() }}">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="duration-text">Memuat...</span>
                                                </small>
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

<script>
function updateLiveDuration() {
    const liveDurationElements = document.querySelectorAll('.live-duration');
    
    liveDurationElements.forEach(function(element) {
        const borrowedAt = new Date(element.getAttribute('data-borrowed-at'));
        const now = new Date();
        const diffInMilliseconds = now - borrowedAt;
        
        // Convert to days, hours, minutes, seconds (menggunakan Math.floor untuk menghilangkan desimal)
        const totalSeconds = Math.floor(diffInMilliseconds / 1000);
        const days = Math.floor(totalSeconds / (24 * 60 * 60));
        const hours = Math.floor((totalSeconds % (24 * 60 * 60)) / (60 * 60));
        const minutes = Math.floor((totalSeconds % (60 * 60)) / 60);
        const seconds = totalSeconds % 60;
        
        // Format duration string
        let durationText = '';
        
        if (days > 0) {
            durationText += `${days} hari `;
        }
        if (hours > 0) {
            durationText += `${hours} jam `;
        }
        if (minutes > 0) {
            durationText += `${minutes} menit `;
        }
        durationText += `${seconds} detik`;
        
        // Update the text
        const durationTextElement = element.querySelector('.duration-text');
        durationTextElement.textContent = durationText;
        
        // Add pulsing animation for active borrows
        if (days >= 7) {
            element.classList.add('text-danger');
            element.classList.remove('text-warning');
        } else if (days >= 3) {
            element.classList.add('text-warning');
            element.classList.remove('text-danger');
        } else {
            element.classList.remove('text-danger', 'text-warning');
            element.classList.add('text-info');
        }
    });
}

// Update immediately
updateLiveDuration();

// Update every second
setInterval(updateLiveDuration, 1000);

// Add pulsing animation CSS
const style = document.createElement('style');
style.textContent = `
    .live-duration {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    
    .live-duration .fas {
        animation: rotate 4s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>

@endsection