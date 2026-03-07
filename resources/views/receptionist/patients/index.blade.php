@extends('layouts.app')

@section('title', 'Patient Records')

@section('content')
<style>
:root{--bs-primary:#016634;--bs-primary-rgb:1,102,52}
.page-header{background:linear-gradient(135deg,#01552b,#016634);border-radius:16px;padding:20px 28px;color:#fff;margin-bottom:24px}
.page-header h3{font-weight:700;letter-spacing:-.3px;color:#fff}
.page-header .breadcrumb-item a{color:rgba(255,255,255,.7)!important;text-decoration:none}
.page-header .breadcrumb-item.active{color:#fff}
.btn-primary{--bs-btn-bg:#016634;--bs-btn-border-color:#016634;--bs-btn-hover-bg:#01552b;--bs-btn-hover-border-color:#01552b}
.btn-outline-primary{--bs-btn-color:#016634;--bs-btn-border-color:#016634;--bs-btn-hover-bg:#016634;--bs-btn-hover-border-color:#016634}
.patient-avatar{width:40px;height:40px;border-radius:50%;object-fit:cover}
.stat-pill{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:12px;font-weight:600;font-size:14px}
</style>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="mb-1">Patient Records</h3>
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><span class="material-symbols-outlined" style="font-size:16px">home</span></a></li>
                <li class="breadcrumb-item"><a href="{{ route('receptionist.dashboard') }}">Reception</a></li>
                <li class="breadcrumb-item active" aria-current="page">Patients</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <span class="stat-pill bg-white text-dark">
            <span class="material-symbols-outlined fs-6">people</span>
            {{ number_format($totalPatients) }} Total
        </span>
        <a href="{{ route('receptionist.patients.register') }}" class="btn btn-light">
            <span class="material-symbols-outlined me-1 fs-6">person_add</span> Register New
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 rounded-3 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('receptionist.patients.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><span class="material-symbols-outlined fs-6 text-muted">search</span></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by name, file no, phone, NIN..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-select">
                    <option value="">All Genders</option>
                    <option value="Male" {{ $gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $gender == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="created_at" {{ $sortBy == 'created_at' ? 'selected' : '' }}>Newest First</option>
                    <option value="fullname" {{ $sortBy == 'fullname' ? 'selected' : '' }}>Name</option>
                    <option value="file_number" {{ $sortBy == 'file_number' ? 'selected' : '' }}>File No.</option>
                    <option value="date_of_birth" {{ $sortBy == 'date_of_birth' ? 'selected' : '' }}>Age</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <span class="material-symbols-outlined me-1 fs-6">filter_list</span> Filter
                </button>
                @if($search || $gender)
                <a href="{{ route('receptionist.patients.index') }}" class="btn btn-outline-secondary">
                    <span class="material-symbols-outlined fs-6">close</span>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Patients Table -->
<div class="card border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Patient</th>
                        <th>File No.</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Phone</th>
                        <th>Encounters</th>
                        <th>Registered</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($patient->photo)
                                    <img src="{{ asset('storage/' . $patient->photo) }}" class="patient-avatar me-2" alt="">
                                @else
                                    <div class="wh-40 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <span class="material-symbols-outlined text-primary fs-6">person</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="fw-medium">{{ $patient->fullname }}</span>
                                    @if($patient->email)
                                        <br><small class="text-muted">{{ $patient->email }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark">{{ $patient->file_number }}</span></td>
                        <td>
                            <span class="badge bg-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}-subtle text-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}">
                                {{ $patient->gender }}
                            </span>
                        </td>
                        <td>{{ $patient->age ?? 'N/A' }}</td>
                        <td>{{ $patient->phone ?? '-' }}</td>
                        <td><span class="badge bg-info-subtle text-info">{{ $patient->encounters_count }}</span></td>
                        <td><small class="text-muted">{{ $patient->created_at->format('d M Y') }}</small></td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <span class="material-symbols-outlined fs-6">more_vert</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('receptionist.patients.show', $patient) }}">
                                            <span class="material-symbols-outlined me-2 fs-6">visibility</span> View Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('receptionist.patients.edit', $patient) }}">
                                            <span class="material-symbols-outlined me-2 fs-6">edit</span> Edit Record
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('receptionist.patients.show', $patient) }}">
                                            <span class="material-symbols-outlined me-2 fs-6">login</span> Check In
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <span class="material-symbols-outlined fs-1 d-block mb-2">person_off</span>
                            @if($search)
                                No patients found matching "{{ $search }}".
                                <a href="{{ route('receptionist.patients.index') }}">Clear search</a>
                            @else
                                No patient records yet.
                                <a href="{{ route('receptionist.patients.register') }}">Register a patient</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($patients->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $patients->links() }}
    </div>
    @endif
</div>
@endsection
