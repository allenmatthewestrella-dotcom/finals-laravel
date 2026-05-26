@extends('layouts.main')

@section('content')

@php
    $topGenre    = count($genreCounts) > 0 ? $genres[array_search(max($genreCounts), $genreCounts)] : '—';
    $avgPerGenre = count($genres) > 0 ? number_format($totalMovies / count($genres), 1) : '—';
    $genreLabels = json_encode($genres);
    $genreData   = json_encode($genreCounts);
@endphp

{{-- Toast --}}
@if(session('success'))
@php
    $toastType = session('toast_type') ?? 'success';
    $bgClass   = $toastType === 'delete' ? 'bg-danger' : ($toastType === 'info' ? 'bg-info' : 'bg-success');
    $icon      = $toastType === 'delete' ? 'bi-trash-fill' : ($toastType === 'info' ? 'bi-info-circle-fill' : 'bi-check-circle-fill');
@endphp
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div class="toast align-items-center text-white border-0 {{ $bgClass }}" role="alert">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi {{ $icon }}"></i> {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color:#ecfdf5;font-size:2rem;letter-spacing:-.03em">Dashboard</h2>
        <small style="color:#34785a">
            @if(Auth::user()->isAdmin())
                Admin Overview — all users &amp; movies
            @else
                Your personal movie collection overview
            @endif
        </small>
    </div>
    @if(Auth::user()->isAdmin())
        <span class="rounded-pill px-3 py-1 fw-bold"
            style="background:#052e16;color:#6ee7b7;border:1px solid #065f46;font-size:12px">
            <i class="bi bi-shield-fill-check me-1"></i> Admin
        </span>
    @endif
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-film" style="color:#10b981"></i>
                {{ Auth::user()->isAdmin() ? 'Total Movies' : 'My Movies' }}
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#6ee7b7;letter-spacing:-.03em">{{ $totalMovies }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">in collection</div>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-people-fill" style="color:#34d399"></i> Total Users
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#a7f3d0;letter-spacing:-.03em">{{ $totalUsers }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">registered</div>
        </div>
    </div>
    @endif

    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-tags-fill" style="color:#2dd4bf"></i> Genres
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#99f6e4;letter-spacing:-.03em">{{ count($genres) }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">unique types</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-bar-chart-fill" style="color:#34d399"></i> Top Genre
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#a7f3d0;letter-spacing:-.03em">{{ $topGenre }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">most movies</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-star-fill" style="color:#f59e0b"></i> Avg. per Genre
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#fcd34d;letter-spacing:-.03em">{{ $avgPerGenre }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">films each</div>
        </div>
    </div>
</div>

{{-- Chart --}}
<div class="rounded-3 p-4" style="background:#111a15;border:1px solid #0d2018">
    <div class="mb-4">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;margin-bottom:4px">
            <i class="bi bi-bar-chart-fill me-1" style="color:#10b981"></i> Genre Breakdown
        </div>
        <div class="fw-bold" style="color:#ecfdf5;font-size:16px">
            {{ Auth::user()->isAdmin() ? 'All Movies per Genre' : 'My Movies per Genre' }}
        </div>
    </div>
    <div style="position:relative;height:320px">
        <canvas id="genreChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var genreLabels = {!! $genreLabels !!};
    var genreData   = {!! $genreData !!};
    var colors = ['#10b981','#34d399','#6ee7b7','#2dd4bf','#99f6e4','#a7f3d0','#059669','#047857'];
    var barColors = genreLabels.map(function(_, i) { return colors[i % colors.length]; });

    new Chart(document.getElementById('genreChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: genreLabels,
            datasets: [{
                label: 'Movies',
                data: genreData,
                backgroundColor: barColors,
                borderWidth: 0,
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#060c09',
                    titleColor: '#6ee7b7',
                    bodyColor: '#a7f3d0',
                    borderColor: '#0d2018',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(ctx) {
                            return ' ' + ctx.parsed.y + (ctx.parsed.y !== 1 ? ' films' : ' film');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#34785a', stepSize: 1 },
                    grid: { color: '#0d2018' }
                },
                x: {
                    ticks: { color: '#6ee7b7' },
                    grid: { display: false }
                }
            }
        }
    });
</script>

@endsection