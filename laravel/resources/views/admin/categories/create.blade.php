@extends('layouts.admin')

@section('title',$category->exists ? 'Edit Category' : 'Create Category')

@push('styles')
    <link href="{{asset('assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet" type="text/css"/>
@endpush

@section('content')
    @php
        use App\Models\Category;
    @endphp
    <div class="card shadow-sm">
        <div class="card-body">
            <form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if ($category->exists)
                    @method('PUT')
                @endif
                <!--begin::Heading-->
                <div class="mb-13 text-center">
                    <h1 class="mb-3">{{ $category->exists ? 'Edit Category' : 'Create Category' }}</h1>
                </div>
                <!--end::Heading-->
                <!--begin::Input group-->
                <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                    <!--begin::Label-->
                    <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                        <span class="required">Category Name</span>
                    </label>
                    <!--end::Label-->
                    <input type="text" class="form-control form-control-solid" placeholder="Enter Name"
                        name="name" value="{{ old('name', $category->name) }}">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('name') {{$message}} @enderror</div>
                </div>
                <div class="row g-9 mb-8">
                    <!--begin::Col-->
                    <div class="col-md-12 fv-row fv-plugins-icon-container">
                        <label class=" fs-6 fw-semibold mb-2">Status</label>
                        <select class="form-select form-select-solid select2-hidden-accessible" data-control="select2" name="status">
                            <option {{(old('status') ?? $category->status) == Category::ACTIVE ? 'selected' : ''}} value="{{ Category::ACTIVE }}">Active</option>
                            <option {{(old('status') ?? $category->status) == Category::DISABLE ? 'selected' : ''}} value="{{ Category::DISABLE }}">Inactive</option>
                        </select>
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="d-flex flex-column mb-8">
                    <label class="fs-6 fw-semibold mb-2">Description</label>
                    <textarea class="form-control form-control-solid" rows="3" name="description"
                        placeholder="Enter Description">{{old('description') ?? $category->description}}</textarea>
                </div>
                <!--begin::Actions-->
                <div class="text-center">
                    {{-- <button type="reset" id="kt_modal_new_target_cancel" class="btn btn-light me-3">Cancel</button> --}}
                    <button type="submit" id="kt_modal_new_target_submit" class="btn btn-primary">
                        <span class="indicator-label">{{ $category->exists ? 'Update' : 'Create' }}</span>
                        <span class="indicator-progress">Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
                <!--end::Actions-->
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{asset('assets/plugins/global/plugins.bundle.js')}}"></script>
@endpush

