@extends('layouts.auth')

@section('content')

{{-- Page title --}}
<form class="form w-100" novalidate method="POST" action="{{ route('auth.password.store') }}" id="kt_new_password_form">
    @csrf

    {{-- Token reset password --}}
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <div class="text-center mb-10">
        <h1 class="text-gray-900 fw-bolder mb-3">Setup New Password</h1>
        <div class="text-gray-500 fw-semibold fs-6">
            Have you already reset the password? 
            <a href="{{ route('auth.login') }}" class="link-primary fw-bold">Sign in</a>
        </div>
    </div>

    <div class="fv-row mb-8" data-kt-password-meter="true">
        <div class="mb-1">
            <div class="position-relative mb-3">
                <input 
                    class="form-control bg-transparent @error('password') is-invalid @enderror" 
                    type="password" 
                    placeholder="Password" 
                    name="password" 
                    autocomplete="new-password" 
                    required
                >
                <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
                    <i class="ki-outline ki-eye-slash fs-2"></i>
                    <i class="ki-outline ki-eye fs-2 d-none"></i>
                </span>
            </div>

            <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
            </div>
        </div>
        <div class="text-muted">Use 8 or more characters with a mix of letters, numbers &amp; symbols.</div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="fv-row mb-8">
        <input 
            type="password" 
            placeholder="Repeat Password" 
            name="password_confirmation" 
            autocomplete="new-password" 
            class="form-control bg-transparent @error('password_confirmation') is-invalid @enderror" 
            required
        >
        @error('password_confirmation')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="fv-row mb-8">
        <label class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="toc" value="1" required>
            <span class="form-check-label fw-semibold text-gray-700 fs-6 ms-1">
                I Agree &amp; 
                <a href="#" class="ms-1 link-primary">Terms and conditions</a>.
            </span>
        </label>
        @error('toc')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-grid mb-10">
        <button type="submit" id="kt_new_password_submit" class="btn btn-primary">
            <span class="indicator-label">Submit</span>
            <span class="indicator-progress" style="display:none;">Please wait... 
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>
        </button>
    </div>
</form>
@endsection

