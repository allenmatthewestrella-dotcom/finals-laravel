@extends('layouts.main')

@section('content')

@if(!Auth::user()->isAdmin())
    <div class="rounded-3 p-4 text-center" style="background:#111a15;border:1px solid #0d2018">
        <i class="bi bi-shield-x" style="font-size:2.5rem;color:#f87171"></i>
        <p class="fw-bold mt-3 mb-1" style="color:#f87171">Access Denied</p>
        <p style="color:#34785a;font-size:13px">You don't have permission to view this page.</p>
        <a href="/dashboard" class="btn mt-2 fw-semibold"
            style="background:#10b981;color:#fff;border:none;border-radius:10px">
            Back to Dashboard
        </a>
    </div>
@else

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
        <h2 class="fw-bold mb-0" style="color:#ecfdf5;font-size:2rem;letter-spacing:-.03em">Users</h2>
        <small style="color:#34785a">{{ $users->count() }} {{ Str::plural('user', $users->count()) }} registered</small>
    </div>
    <button class="btn d-flex align-items-center gap-2 fw-semibold"
        style="background:#10b981;color:#fff;border:none;border-radius:10px;padding:.65rem 1.25rem"
        data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-lg"></i> Add User
    </button>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-people-fill" style="color:#10b981"></i> Total Users
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#6ee7b7;letter-spacing:-.03em">{{ $users->count() }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">registered</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-shield-fill-check" style="color:#34d399"></i> Admins
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#a7f3d0;letter-spacing:-.03em">{{ $users->where('role','admin')->count() }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">administrators</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-person-fill" style="color:#2dd4bf"></i> Regular Users
            </div>
            <div class="fw-bold" style="font-size:1.6rem;color:#99f6e4;letter-spacing:-.03em">{{ $users->where('role','user')->count() }}</div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">members</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#111a15;border:1px solid #0d2018">
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                <i class="bi bi-calendar-check" style="color:#f59e0b"></i> Latest
            </div>
            <div class="fw-bold" style="font-size:1.2rem;color:#fcd34d;letter-spacing:-.02em">
                {{ $users->first() ? $users->first()->created_at->format('M d') : '—' }}
            </div>
            <div style="font-size:11px;color:#34785a;margin-top:3px">last registered</div>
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
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Name</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Email</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Role</th>
                    <th class="py-3" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Created</th>
                    <th class="py-3 pe-4 text-end" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#34785a;border:none">Actions</th>
                </tr>
            </thead>
            <tbody class="table-hover">
                @forelse($users as $user)
                <tr style="border-bottom:1px solid #0d2018">
                    <td class="ps-4 align-middle" style="border:none;color:#1a4d35;font-size:12px;font-weight:700">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="align-middle" style="border:none">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                style="width:38px;height:38px;background:#052e16;color:#6ee7b7;font-size:14px">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold" style="color:#ecfdf5">{{ $user->name }}</div>
                                @if($user->id === Auth::id())
                                    <div style="font-size:10px;color:#10b981;font-weight:600">● You</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="align-middle" style="border:none;color:#34785a;font-size:13px">{{ $user->email }}</td>
                    <td class="align-middle" style="border:none">
                        <span class="rounded-pill px-3 py-1 fw-semibold"
                            style="font-size:11px;
                            background:{{ $user->role === 'admin' ? '#052e16' : '#0d2018' }};
                            color:{{ $user->role === 'admin' ? '#6ee7b7' : '#34785a' }};
                            border:1px solid {{ $user->role === 'admin' ? '#065f46' : '#0d2018' }}">
                            <i class="bi bi-{{ $user->role === 'admin' ? 'shield-fill-check' : 'person-fill' }} me-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="align-middle" style="border:none;color:#34785a;font-size:13px">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="align-middle pe-4 text-end" style="border:none">
                        <button class="btn btn-sm fw-semibold me-1 d-inline-flex align-items-center gap-1"
                            style="background:transparent;color:#6ee7b7;border:1px solid #065f46;border-radius:8px;font-size:12px"
                            data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        @if($user->id !== Auth::id())
                        <form action="/users/{{ $user->id }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                                style="background:transparent;color:#f87171;border:1px solid #7f1d1d;border-radius:8px;font-size:12px"
                                onclick="return confirm('Delete {{ addslashes($user->name) }}?')">
                                <i class="bi bi-trash-fill"></i> Delete
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0" style="background:#111a15;border-radius:16px!important">
                            <form action="/users/{{ $user->id }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-0 pb-0 px-4 pt-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                                            style="width:40px;height:40px;background:#052e16">
                                            <i class="bi bi-pencil-fill" style="color:#6ee7b7;font-size:16px"></i>
                                        </div>
                                        <div>
                                            <h5 class="modal-title fw-bold mb-0" style="color:#ecfdf5">Edit User</h5>
                                            <small style="color:#34785a">{{ $user->name }}</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body px-4 py-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Full Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $user->name }}"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">
                                            New Password <small style="text-transform:none;font-weight:400;color:#1a4d35">(leave blank to keep)</small>
                                        </label>
                                        <input type="password" name="password" class="form-control"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px"
                                            placeholder="••••••••">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Role</label>
                                        <select name="role" class="form-select"
                                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                                            <option value="user"  {{ $user->role === 'user'  ? 'selected' : '' }}>User</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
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
                        <i class="bi bi-people" style="font-size:2.5rem;color:#0d2018"></i>
                        <p class="fw-bold mt-3 mb-1" style="color:#34785a">No users yet</p>
                        <p style="color:#1a4d35;font-size:13px">Add a user to get started</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add User Modal --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background:#111a15;border-radius:16px!important">
            <form action="/users" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;background:#10b981">
                            <i class="bi bi-person-plus-fill text-white" style="font-size:18px"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" style="color:#ecfdf5">Add User</h5>
                            <small style="color:#34785a">Create a new user account</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="juan@email.com"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#34785a">Role</label>
                        <select name="role" class="form-select"
                            style="background:#060c09;border:1px solid #0d2018;color:#ecfdf5;border-radius:10px">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                        style="background:#060c09;color:#34785a;border:1px solid #0d2018;border-radius:10px">Cancel</button>
                    <button type="submit" class="btn fw-semibold d-flex align-items-center gap-2"
                        style="background:#10b981;color:#fff;border:none;border-radius:10px">
                        <i class="bi bi-plus-lg"></i> Add User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endif
@endsection