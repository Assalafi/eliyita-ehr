@extends('layouts.app')

@section('title', 'Edit Patient - ' . $patient->fullname)

@section('content')
<style>
:root{--bs-primary:#016634;--bs-primary-rgb:1,102,52}
.page-header{background:linear-gradient(135deg,#01552b,#016634);border-radius:16px;padding:20px 28px;color:#fff;margin-bottom:24px}
.page-header h3{font-weight:700;letter-spacing:-.3px;color:#fff}
.page-header .breadcrumb-item a{color:rgba(255,255,255,.7)!important;text-decoration:none}
.page-header .breadcrumb-item.active{color:#fff}
.btn-primary{--bs-btn-bg:#016634;--bs-btn-border-color:#016634;--bs-btn-hover-bg:#01552b;--bs-btn-hover-border-color:#01552b}
</style>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="mb-1">Edit Patient Record</h3>
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><span class="material-symbols-outlined" style="font-size:16px">home</span></a></li>
                <li class="breadcrumb-item"><a href="{{ route('receptionist.patients.index') }}">Patients</a></li>
                <li class="breadcrumb-item active">{{ $patient->fullname }}</li>
            </ol>
        </nav>
    </div>
    <span class="badge bg-white text-dark fs-6">{{ $patient->file_number }}</span>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('receptionist.patients.update', $patient) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-8">
            <!-- Personal Info -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0 fw-semibold"><span class="material-symbols-outlined me-2 fs-5 align-middle">person</span>Personal Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $patient->fullname) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-select">
                                <option value="">Select</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                    <option value="{{ $bg }}" {{ old('blood_group', $patient->blood_group) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Marital Status</label>
                            <select name="marital_status" class="form-select">
                                <option value="">Select</option>
                                @foreach(['Single','Married','Divorced','Widowed'] as $ms)
                                    <option value="{{ $ms }}" {{ old('marital_status', $patient->marital_status) == $ms ? 'selected' : '' }}>{{ $ms }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIN</label>
                            <input type="text" name="nin" class="form-control" value="{{ old('nin', $patient->nin) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Occupation</label>
                            <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $patient->occupation) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0 fw-semibold"><span class="material-symbols-outlined me-2 fs-5 align-middle">call</span>Contact Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $patient->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $patient->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $patient->state) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0 fw-semibold"><span class="material-symbols-outlined me-2 fs-5 align-middle">emergency</span>Emergency Contact</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Contact Name</label>
                            <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Photo -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0 fw-semibold"><span class="material-symbols-outlined me-2 fs-5 align-middle">photo_camera</span>Photo</h5>
                </div>
                <div class="card-body p-4 text-center">
                    @if($patient->photo)
                        <img src="{{ asset('storage/' . $patient->photo) }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover" alt="">
                    @else
                        <div class="mx-auto mb-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:120px;height:120px">
                            <span class="material-symbols-outlined text-muted" style="font-size:48px">person</span>
                        </div>
                    @endif
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted mt-1 d-block">Max 2MB. JPG, PNG</small>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <span class="material-symbols-outlined me-1 fs-6">save</span> Save Changes
                    </button>
                    <a href="{{ route('receptionist.patients.show', $patient) }}" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
