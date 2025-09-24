@extends('layouts.admin')

@section('title', $user->exists ? 'Edit User' : 'Create User')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h2 class="my-auto">{{ $user->exists ? 'Edit User' : 'Create User' }}</h2>
    </div>
    <div class="card-body">
        <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($user->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}>
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $user->exists ? 'Update' : 'Create' }}
            </button>
        </form>
    </div>
</div>
@endsection
