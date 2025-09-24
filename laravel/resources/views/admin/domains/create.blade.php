@extends('layouts.admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h2 class="my-auto">{{ $domain->exists ? 'Edit Domain' : 'Create Domain' }}</h2>
    </div>
    <div class="card-body">
        <form action="{{ $domain->exists ? route('admin.domains.update', $domain) : route('admin.domains.store') }}" method="POST">
            @csrf
            @if ($domain->exists)
                @method('PUT')
            @endif
            <div class="mb-3">
                <label for="url" class="form-label fw-bold">Domain URL:</label>
                <input type="text" name="url" id="url"
                    class="form-control @error('url') is-invalid @enderror"
                    value="{{ old('url', $domain->url) }}"
                    placeholder="Enter domain, e.g.: https://example.com">
                @error('url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.domains.create') }}" class="btn btn-light me-2">Reset</a>
                <button type="submit" class="btn btn-primary">{{ $domain->exists ? 'Edit' : 'Save' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
