@extends('layouts.main')

@section('content')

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
                <i class="bi {{ $icon }}"></i>
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color:#ecfdf5;font-size:2rem;letter-spacing:-.03em">Movie List</h2>
        <small style="color:#34785a">{{ $movies->count() }} {{ Str::plural('film', $movies->count()) }} in your collection</small>
    </div>
    <button class="btn d-flex align-items-center gap-2 fw-semibold"
        style="background:#10b981;color:#fff;border:none;border-radius:10px;padding:.65rem 1.25rem"
        data-bs-toggle="modal" data-bs-target="#addMovieModal">
        <i class="bi bi-plus-lg"></i> Add Movie
    </button>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-film" style="color:#10b981"></i> Total Movies
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#6ee7b7;letter-spacing:-.03em">{{ $movies->count() }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">in collection</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-star-fill" style="color:#f59e0b"></i> Avg. Rating
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#fcd34d;letter-spacing:-.03em">
                {{ $movies->count() > 0 ? number_format($movies->avg('rating'), 1) : '—' }}
            </div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">out of 10</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-calendar-check" style="color:#34d399"></i> Latest Year
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#a7f3d0;letter-spacing:-.03em">
                {{ $movies->count() > 0 ? $movies->max('release_year') : '—' }}
            </div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">most recent</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-tags-fill" style="color:#2dd4bf"></i> Genres
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#99f6e4;letter-spacing:-.03em">
                {{ $movies->pluck('genre')->unique()->count() }}
            </div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">unique types</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="rounded-3 overflow-hidden" style="background:#111a15;border:1px solid #0d2018">
    <div class="table-responsive">
        <table class="table mb-0" style="--bs-table-bg:transparent;--bs-table-hover-bg:#060c09;--bs-table-color:#d1fae5;--bs-table-hover-color:#d1fae5">
            <thead style="background:#060c09;border-bottom:1px solid #0d2018">
                <tr>
                    <th class="py-3 ps-4" style="width:48px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">#</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Title</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Genre</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Year</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Rating</th>
                    <th class="py-3 pe-4 text-end" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Actions</th>
                </tr>
            </thead>
            <tbody class="table-hover">
                @forelse($movies as $movie)
                <tr style="border-bottom:1px solid #0d2018">
                    <td class="ps-4 align-middle" style="border:none;color:#1a4d35;font-size:12px;font-weight:700">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="align-middle" style="border:none">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold"
                                style="width:38px;height:38px;background:#052e16;color:#6ee7b7;font-size:14px;flex-shrink:0">
                                {{ strtoupper(substr($movie->title, 0, 1)) }}
                            </div>
                            <span class="fw-bold" style="color:#ecfdf5">{{ $movie->title }}</span>
                        </div>
                    </td>
                    <td class="align-middle" style="border:none">
                        <span class="rounded-pill px-3 py-1"
                            style="font-size:12px;font-weight:600;background:#052e16;color:#6ee7b7;border:1px solid #065f46">
                            {{ $movie->genre }}
                        </span>
                    </td>
                    <td class="align-middle" style="border:none;color:#34785a;font-size:13px;font-weight:600">
                        {{ $movie->release_year }}
                    </td>
                    <td class="align-middle" style="border:none">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-pill" style="height:5px;background:#0d2018;width:80px;overflow:hidden;flex-shrink:0">
                                <div class="rounded-pill" style="height:100%;width:{{ ($movie->rating / 10) * 100 }}%;background:#f59e0b"></div>
                            </div>
                            <span class="fw-bold" style="font-size:13px;color:#fcd34d;min-width:28px">{{ number_format($movie->rating, 1) }}</span>
                        </div>
                    </td>
                    <td class="align-middle pe-4 text-end" style="border:none">
                        <button class="btn btn-sm fw-semibold me-1 d-inline-flex align-items-center gap-1"
                            style="background:transparent;color:#6ee7b7;border:1px solid #065f46;border-radius:8px;font-size:12px"
                            data-bs-toggle="modal" data-bs-target="#editMovieModal{{ $movie->id }}">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <form action="/movies/{{ $movie->id }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                                style="background:transparent;color:#f87171;border:1px solid #7f1d1d;border-radius:8px;font-size:12px"
                                onclick="return confirm('Delete {{ addslashes($movie->title) }}?')">
                                <i class="bi bi-trash-fill"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editMovieModal{{ $movie->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0" style="background:#111a15;border-radius:16px!important">
                            <form action="/movies/{{ $movie->id }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-0 pb-0 px-4 pt-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                                            style="width:40px;height:40px;background:#052e16">
                                            <i class="bi bi-pencil-fill" style="color:#6ee7b7;font-size:16px"></i>
                                        </div>
                                        <div>
                                            <h5 class="modal-title fw-bold mb-0" style="color:#ecfdf5">Edit Movie</h5>
                                            <small style="color:#34785a">Update the details below</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body px-4 py-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ $movie->title }}"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Genre</label>
                                        <input type="text" name="genre" class="form-control" value="{{ $movie->genre }}"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Release Year</label>
                                            <input type="number" name="release_year" class="form-control" value="{{ $movie->release_year }}"
                                                style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Rating (0–10)</label>
                                            <input type="number" step="0.1" min="0" max="10" name="rating" class="form-control" value="{{ $movie->rating }}"
                                                style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                                        style="background:#060c09;color:#34785a;border:1px solid #0d2018;border-radius:10px">Cancel</button>
                                    <button type="submit" class="btn fw-semibold d-flex align-items-center gap-2"
                                        style="background:#10b981;color:#fff;border:none;border-radius:10px">
                                        <i class="bi bi-check-lg"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-5" style="border:none">
                        <i class="bi bi-camera-reels" style="font-size:2.5rem;color:#0d2018"></i>
                        <p class="fw-bold mt-3 mb-1" style="color:#34785a">No movies yet</p>
                        <p style="color:#1a4d35;font-size:13px">Click "Add Movie" to start your collection</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Movie Modal --}}
<div class="modal fade" id="addMovieModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background:#111a15;border-radius:16px!important">
            <form action="/movies" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;background:#10b981">
                            <i class="bi bi-plus-lg text-white" style="font-size:18px"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" style="color:#ecfdf5">Add Movie</h5>
                            <small style="color:#34785a">Fill in the movie details</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. The Dark Knight"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Genre</label>
                        <input type="text" name="genre" class="form-control" placeholder="e.g. Action, Drama"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Release Year</label>
                            <input type="number" name="release_year" class="form-control" placeholder="e.g. 2008"
                                style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Rating (0–10)</label>
                            <input type="number" step="0.1" min="0" max="10" name="rating" class="form-control" placeholder="e.g. 9.0"
                                style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                        style="background:#060c09;color:#34785a;border:1px solid #0d2018;border-radius:10px">Cancel</button>
                    <button type="submit" class="btn fw-semibold d-flex align-items-center gap-2"
                        style="background:#10b981;color:#fff;border:none;border-radius:10px">
                        <i class="bi bi-plus-lg"></i> Add Movie
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection