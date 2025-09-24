@extends('layouts.admin')

@section('title', $video->exists ? 'Edit Video' : 'Create Video')

@push('styles')
    <link href="{{asset('assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet" type="text/css"/>
@endpush

@section('content')
    @php
        use App\Models\Video;
    @endphp
    <div class="card shadow-sm">
        <div class="card-body">
            <form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="{{ $video->exists ? route('admin.videos.update', $video) : route('admin.videos.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if ($video->exists)
                    @method('PUT')
                @endif
                <!--begin::Heading-->
                <div class="mb-13 text-center">
                    <h1 class="mb-3">{{ $video->exists ? 'Edit Video' : 'Create Video' }}</h1>
                </div>
                <!--end::Heading-->
                <!--begin::Input group-->
                <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                    <!--begin::Label-->
                    <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                        <span class="required">Video Name</span>
                    </label>
                    <!--end::Label-->
                    <input type="text" class="form-control form-control-solid" required placeholder="Enter Video Name"
                        name="name" value="{{ old('name', $video->name) }}">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('name') {{$message}} @enderror</div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="row g-9 mb-8">
                    <!--begin::Col-->
                    <div class="col-md-12 fv-row fv-plugins-icon-container">
                        <label class=" fs-6 fw-semibold mb-2">Status</label>
                        <select class="form-select form-select-solid select2-hidden-accessible" data-control="select2" name="status">
                            @if (!in_array($video->status, [Video::STATUS_DRAFT, Video::STATUS_PROCESSING, Video::STATUS_PUBLISHED]) && $video->exists)
                                <option value="{{ $video->status }}" selected hidden>{{ $video->status }}</option>
                            @endif
                            <option value="draft" {{ (old('status') ?? $video->status ?? Video::STATUS_DRAFT) === Video::STATUS_DRAFT ? 'selected' : '' }}>Draft</option>
                            <option value="processing" {{ (old('status') ?? $video->status) === Video::STATUS_PROCESSING ? 'selected' : '' }}>Processing</option>
                            @if ($video->exists)
                                <option value="published" {{ (old('status') ?? $video->status) === Video::STATUS_PUBLISHED ? 'selected' : '' }}>Published</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="row g-9 mb-8">
                    <!--begin::Col-->
                    <div class="col-md-12 fv-row fv-plugins-icon-container">
                        <label class=" fs-6 fw-semibold mb-2 required">Categories</label>
                        @php
                            $categoryIds = old('category_ids') ?? ($video->categories->pluck('id')->toArray() ?? []);
                        @endphp
                        <select class="form-select form-select-solid select2-hidden-accessible" data-control="select2" name="category_ids[]" multiple="multiple">
                            @if(count($categories))
                                @foreach($categories as $index => $category)
                                    <option {{in_array((string) $category->id, $categoryIds) ? 'selected' : ''}} value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('category_ids') {{$message}} @enderror</div>
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="d-flex flex-column mb-8">
                    <label class="fs-6 fw-semibold mb-2">Description</label>
                    <textarea class="form-control form-control-solid" rows="3" name="description" required
                        placeholder="Enter Description">{{old('description') ?? $video->description}}</textarea>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Upload Video:</label>
                    <button type="button" class="btn btn-primary btn-sm upload-video">Upload</button>
                    <input type="file" id="video-input" class="d-none" name="video" required accept="video/mp4" value="" {{ $video->exists ? 'disabled' : ''}}>
                    @if($video->exists)
                        <input type="hidden" name="old_video" value="{{$video->url}}">
                    @endif
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('video') {{$message}} @enderror</div>
                    <video id="video-preview" class="{{$video->url ? '' : 'none'}}" controls src="{{$video->url ? asset('storage/' . $video->url) : ''}}"></video>
                </div>
                <div class="fv-row">
                    @if($video->exists)
                        <input type="hidden" name="all_thumbnail" value="">
                    @endif
                    <!--begin::Dropzone-->
                    <div class="dropzone" id="kt_dropzonejs_thumbnails">
                        <input class="d-none" type="file" id="thumbnail-input" name="thumbnails[]" multiple accept="image/*" value="">
                        <!--begin::Message-->
                        <div class="dz-message needsclick">
                            <i class="ki-duotone ki-file-up fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>

                            <!--begin::Info-->
                            <div class="ms-4">
                                <h3 class="fs-5 fw-bold text-gray-900 mb-1">Drop thumbnails here or click to upload.</h3>
                                <span class="fs-7 fw-semibold text-gray-500">Upload multiple thumbnails</span>
                            </div>
                            <!--end::Info-->
                        </div>
                    </div>
                    <!--end::Dropzone-->
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('thumbnails') {{$message}} @enderror</div>
                </div>
                <!--begin::Actions-->
                <div class="text-center">
                    {{-- <button type="reset" id="kt_modal_new_target_cancel" class="btn btn-light me-3">Cancel</button> --}}
                    <button type="submit" id="kt_modal_new_target_submit" class="btn btn-primary">
                        <span class="indicator-label">{{ $video->exists ? 'Update' : 'Create' }}</span>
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
    <script>
        const maxVideoSize = {{config('media.videos.max_size')}};
        const existingThumbnails = @json($thumbnails ?? []);
    </script>
    <script src="{{asset('assets/plugins/global/plugins.bundle.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="{{ mix('js/admin/video.js') }}"></script>
@endpush

