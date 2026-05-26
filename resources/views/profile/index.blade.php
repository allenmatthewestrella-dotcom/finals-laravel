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
        <h2 class="fw-bold mb-0" style="color:#ecfdf5;font-size:2rem;letter-spacing:-.03em">My Profile</h2>
        <small style="color:#34785a">Manage your account information</small>
    </div>
</div>

<div class="row g-4">

    {{-- Left: Avatar + Info Summary --}}
    <div class="col-md-4">

        {{-- Avatar Card --}}
        <div class="rounded-3 p-4 text-center mb-4" style="background:#111a15;border:1px solid #0d2018">
            <div class="position-relative d-inline-block mb-3">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}"
                        alt="Avatar"
                        class="rounded-circle"
                        style="width:96px;height:96px;object-fit:cover;border:3px solid #10b981">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto"
                        style="width:96px;height:96px;background:#052e16;border:3px solid #10b981;font-size:2.5rem;font-weight:800;color:#6ee7b7">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="fw-bold mb-1" style="color:#ecfdf5;font-size:18px">{{ $user->name }}</div>
            <div style="color:#34785a;font-size:13px">{{ $user->email }}</div>
            <div class="mt-2">
                <span class="rounded-pill px-3 py-1 fw-semibold"
                    style="font-size:11px;
                    background:{{ $user->isAdmin() ? '#052e16' : '#0d2018' }};
                    color:{{ $user->isAdmin() ? '#6ee7b7' : '#34785a' }};
                    border:1px solid {{ $user->isAdmin() ? '#065f46' : '#0d2018' }}">
                    <i class="bi bi-{{ $user->isAdmin() ? 'shield-fill-check' : 'person-fill' }} me-1"></i>
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <hr style="border-color:#0d2018;margin:1.25rem 0">

            {{-- Upload Avatar --}}
            <form action="/profile/avatar" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="fw-semibold d-block mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                    Profile Picture
                </label>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none"
                    onchange="this.form.submit()">
                <button type="button" class="btn fw-semibold w-100"
                    style="background:#0d2018;color:#6ee7b7;border:1px solid #065f46;border-radius:10px;font-size:13px"
                    onclick="document.getElementById('avatarInput').click()">
                    <i class="bi bi-camera-fill me-2"></i> Change Photo
                </button>
                @error('avatar')
                    <div style="color:#f87171;font-size:12px;margin-top:6px">{{ $message }}</div>
                @enderror
            </form>

            <hr style="border-color:#0d2018;margin:1.25rem 0">

            {{-- Quick Stats --}}
            <div class="d-flex justify-content-around">
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#6ee7b7">{{ $user->movies()->count() }}</div>
                    <div style="font-size:11px;color:#34785a">Movies</div>
                </div>
                <div style="width:1px;background:#0d2018"></div>
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#fcd34d">
                        {{ $user->movies()->count() > 0 ? number_format($user->movies()->avg('rating'), 1) : '—' }}
                    </div>
                    <div style="font-size:11px;color:#34785a">Avg Rating</div>
                </div>
                <div style="width:1px;background:#0d2018"></div>
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#99f6e4">
                        {{ $user->created_at->format('Y') }}
                    </div>
                    <div style="font-size:11px;color:#34785a">Joined</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Edit Forms --}}
    <div class="col-md-8">

        {{-- Edit Profile Info --}}
        <div class="rounded-3 p-4 mb-4" style="background:#111a15;border:1px solid #0d2018">
            <div class="mb-4">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;margin-bottom:4px">
                    <i class="bi bi-person-fill me-1" style="color:#10b981"></i> Personal Info
                </div>
                <div class="fw-bold" style="color:#ecfdf5;font-size:16px">Edit Profile</div>
            </div>

            <form action="/profile" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Full Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                        @error('name') <div class="invalid-feedback" style="color:#f87171">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                        @error('email') <div class="invalid-feedback" style="color:#f87171">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="e.g. 09xxxxxxxxx"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Gender</label>
                        <select name="gender" class="form-select"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                            <option value="">-- Select --</option>
                            <option value="Male"   {{ old('gender', $user->gender) === 'Male'   ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other"  {{ old('gender', $user->gender) === 'Other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Address</label>
                        <input type="text" name="address" class="form-control"
                            value="{{ old('address', $user->address) }}"
                            placeholder="e.g. Calamba, Laguna"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn fw-semibold d-flex align-items-center gap-2"
                        style="background:#10b981;color:#fff;border:none;border-radius:10px;padding:.65rem 1.5rem">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="rounded-3 p-4" style="background:#111a15;border:1px solid #0d2018">
            <div class="mb-4">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;margin-bottom:4px">
                    <i class="bi bi-lock-fill me-1" style="color:#f59e0b"></i> Security
                </div>
                <div class="fw-bold" style="color:#ecfdf5;font-size:16px">Change Password</div>
            </div>

            <form action="/profile/password" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Current Password</label>
                        <input type="password" name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="••••••••"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                        @error('current_password') <div class="invalid-feedback" style="color:#f87171">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">New Password</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                        @error('password') <div class="invalid-feedback" style="color:#f87171">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control"
                            placeholder="••••••••"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn fw-semibold d-flex align-items-center gap-2"
                        style="background:#f59e0b;color:#000;border:none;border-radius:10px;padding:.65rem 1.5rem">
                        <i class="bi bi-lock-fill"></i> Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection