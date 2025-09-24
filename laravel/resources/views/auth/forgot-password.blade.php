@extends('layouts.auth')
@section('content')

<form class="form w-100" novalidate="novalidate"
      id="kt_password_reset_form"
      method="POST"
      action="{{ route('auth.password.email') }}">
    @csrf
    <div class="text-center mb-10">
        <h1 class="text-gray-900 fw-bolder mb-3">Forgot Password ?</h1>
        <div class="text-gray-500 fw-semibold fs-6">Enter your email to reset your password.</div>
    </div>

    <div class="fv-row mb-8">
        <input type="email" placeholder="Email" name="email" autocomplete="off"
               class="form-control bg-transparent" required />
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap justify-content-center pb-lg-0">
        <button type="submit" id="kt_password_reset_submit" class="btn btn-primary me-4">
            <span class="indicator-label">Submit</span>
            <span class="indicator-progress" style="display:none;">Please wait...
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>
        </button>
        <a href="{{ route('auth.login.page') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js">
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    var $form = $("#kt_password_reset_form");
    var $submitBtn = $("#kt_password_reset_submit");
    var $indicatorLabel = $submitBtn.find(".indicator-label");
    var $indicatorProgress = $submitBtn.find(".indicator-progress");

    // Khi bấm submit -> Hiển thị spinner
    $form.on("submit", function() {
        $submitBtn.prop("disabled", true);
        $indicatorLabel.hide();
        $indicatorProgress.show();
    });

    // SweetAlert hiển thị thông báo từ session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            confirmButtonText: 'Ok, got it!',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
        });
    @elseif(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            confirmButtonText: 'Ok, got it!',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
        });
    @endif
});
</script>

@endpush

