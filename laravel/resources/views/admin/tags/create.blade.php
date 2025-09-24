@extends('layouts.admin')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="my-auto">{{ $tag->exists ? 'Edit Tag' : 'Create Tag' }}</h2>
        </div>
        <div class="card-body">
            <form action="{{ $tag->exists ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" method="POST">
                @csrf
                @if ($tag->exists)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Tag Name</label>
                    <input type="text" name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tag->name) }}"
                        placeholder="Enter tag name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="domain_id" class="form-label fw-bold">Domain</label>
                    @php
                        $selectedDomainId = old('domain_id');
                    @endphp
                        <select class="form-select form-select form-select-solid select2-hidden-accessible" data-control="select2" name="domain_id">
                            @foreach($domains as $domain)
                                <option value="{{ $domain->id }}" {{ $domain->id == $selectedDomainId ? 'selected' : '' }}>{{ $domain->url }}</option>
                            @endforeach
                        </select>
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('domain_ids') {{$message}} @enderror</div>
                </div>
                <div class="mb-3">
                    <label for="video_id" class="form-label fw-bold">Video</label>
                    @php
                        $selectedVideos = old('video_ids') ?? ($tag->videos->pluck('id')->toArray() ?? []);
                    @endphp
                    <select class="form-select form-select-solid select2-hidden-accessible" data-control="select2" name="video_ids[]" multiple>
                        @foreach($videos as $video)
                            <option value="{{ $video->id }}" {{ in_array($video->id, $selectedVideos) ? 'selected' : '' }}>
                                {{ $video->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">@error('domain_ids') {{$message}} @enderror</div>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.tags.create') }}" class="btn btn-light me-2">Reset</a>
                    <button type="submit" class="btn btn-primary">{{ $tag->exists ? 'Edit' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js')}}"></script>
@endpush
