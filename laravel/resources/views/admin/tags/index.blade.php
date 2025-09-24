@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endpush
@section('content')
    <div class="card">
        <!-- Card Header -->
        <div class="card-header pt-6 pb-6">
            <div class="row w-100 d-flex align-items-center">
                <div class="col-12">
                     <form action="{{ route('admin.tags.index') }}" method="GET">
                        <div class="row g-6 align-items-end">
                            <div class="col-12 col-md-3 position-relative">
                                <i class="bi bi-search fs-4 position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                                <input type="text" name="keyword" value="{{ $filters['keyword'] }}"
                                class="form-control ps-12" placeholder="Search Domain"
                                style="min-width: 180px;" />
                            </div>
                            <div class="col-12 col-md-3">
                                <select name="status" class="form-select" data-control="select2">
                                    <option value="">All Status</option>
                                    <option value="{{ App\Models\Tag::ACTIVE }}"
                                        {{ $filters['status'] == App\Models\Tag::ACTIVE ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="{{ App\Models\Tag::DISABLE }}"
                                        {{ $filters['status'] == App\Models\Tag::DISABLE ? 'selected' : '' }}>
                                        Disable
                                    </option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <input type="text" name="dateRange" value="{{ $filters['dateRange'] }}"
                                class="form-control daterange-btn" placeholder="Created At"
                                data-format="YYYY/MM/DD HH:mm:ss" style="min-width: 180px;" autocomplete="off" />
                            </div>
                        </div>
                        <div class="row mt-2 g-5 align-items-center">
                            <div class="col-12 col-md-6 d-flex gap-2">
                                <button type="submit" class="btn btn-gradient-success btn-sm">Apply</button>
                                <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                            </div>
                            <div class="col-12 col-md-6 d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('admin.tags.create') }}" id="actionBtn" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i> Add
                                </a>
                                <button type="button" class="btn btn-danger btn-delete-multiple js-delete-btn btn-sm" style="display: none;"
                                    data-action="{{ route('admin.tags.bulkDelete') }}">
                                    <i class="bi bi-x me-1 fs-2"></i> Delete
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Card Body -->
        <div class="card-body pt-0 overflow-auto" style="padding-right: 40px;">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="tagTable">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" id="js-checkAll"/>
                            </div>
                        </th>
                        <th class="min-w-50px">ID</th>
                        <th class="min-w-150px">Name</th>
                        <th class="min-w-250px">Domain</th>
                        <th class="min-w-200px">Videos</th>
                        <th class="min-w-100px">Status</th>
                        <th class="min-w-150px">Created At</th>
                        <th class="min-w-150px">Updated At</th>
                        <th class="text-end min-w-70px">Actions</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @forelse($tags as $tag)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input row-checkbox" type="checkbox"
                                        value="{{ $tag->id }}" />
                                </div>
                            </td>
                            <td>{{ $tag->id }}</td>
                            <td>{{ $tag->name }}</td>
                            <td>
                                @if ($tag->domain)
                                    <a href="{{ $tag->domain->url }}" target="_blank"
                                        class="text-gray-800 text-hover-primary text-break">
                                        {{ $tag->domain->url }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($tag->videos->count())
                                    @foreach ($tag->videos as $video)
                                        <span
                                            class="badge bg-secondary">{{ $video->name ?? ($video->title ?? 'Video #' . $video->id) }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <label class="switch">
                                    <input class="js-iswitch" value="{{ App\Models\TAG::ACTIVE }}" type="checkbox" {{ $tag->status == App\Models\TAG::ACTIVE ? 'checked' : '' }} data-action={{ route('admin.tag.changeStaus', $tag->id) }}>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                            <td>{{ $tag->created_at->format('H:i:s d/m/Y') }}</td>
                            <td>{{ $tag->updated_at->format('H:i:s d/m/Y') }}</td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    Actions <i class="ki-outline ki-down fs-5 ms-1"></i>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <a href="{{ route('admin.tags.edit', $tag->id) }}" class="menu-link px-3">Edit</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-primary btn border-0 shadow-none menu-link px-3 w-100">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted"><i class="bi bi-inbox"></i> No tags available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Card Footer -->
        <div class="card-footer">
            {{ $tags->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ mix('js/admin/components/daterangepicker.js') }}"></script>
@endpush
