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
                 <form action="{{ route('admin.domains.index') }}" method="GET">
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
                                <option value="{{ App\Models\Domain::ACTIVE }}"
                                    {{ $filters['status'] == App\Models\Domain::ACTIVE ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="{{ App\Models\Domain::DISABLE }}"
                                    {{ $filters['status'] == App\Models\Domain::DISABLE ? 'selected' : '' }}>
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
                            <a href="{{ route('admin.domains.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                        </div>
                        <div class="col-12 col-md-6 d-flex gap-2 justify-content-md-end">
                            <a href="{{ route('admin.domains.create') }}" id="actionBtn" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Add
                            </a>
                            <button type="button" class="btn btn-danger btn-delete-multiple js-delete-btn btn-sm" style="display: none;"
                                data-action="{{ route('admin.domains.bulkDelete') }}">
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
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="domainTable">
            <thead>
                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th class="w-10px pe-2">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" id="js-checkAll" />
                        </div>
                    </th>
                    <th class="min-w-80px">STT</th>
                    <th class="min-w-250px">URL</th>
                    <th class="min-w-150px">Status</th>
                    <th class="min-w-150px">Created At</th>
                    <th class="min-w-150px">Updated At</th>
                    <th class="text-end min-w-70px">Actions</th>
                </tr>
            </thead>
            <tbody class="fw-semibold text-gray-600">
                @forelse($domains as $domain)
                <tr>
                    <td>
                        <div class="form-check form-check-sm form-check-custom form-check-solid">
                            <input class="form-check-input row-checkbox" type="checkbox" value="{{ $domain->id }}"/>
                        </div>
                    </td>
                    <td>{{ $loop->index + 1 }}</td>
                    <td><a href="{{ $domain->url }}" target="_blank" class="text-gray-800 text-hover-primary">{{ $domain->url }}</a></td>
                    <td>
                        <label class="switch">
                            <input class="js-iswitch" value="{{ App\Models\Domain::ACTIVE }}" type="checkbox" {{ $domain->status == App\Models\Domain::ACTIVE ? 'checked' : '' }} data-action={{ route('admin.domain.changeStaus', $domain->id) }}>
                            <span class="slider round"></span>
                        </label>
                    </td>
                    <td>{{ $domain->created_at->format('H:i:s d/m/Y') }}</td>
                    <td>{{ $domain->updated_at->format('H:i:s d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions <i class="ki-outline ki-down fs-5 ms-1"></i>
                        </a>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="{{ route('admin.domains.edit', $domain->id) }}" class="menu-link px-3">Edit</a>
                            </div>
                            <div class="menu-item px-3">
                                <form action="{{ route('admin.domains.destroy', $domain->id) }}" method="POST">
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
                    <td colspan="7" class="text-center text-muted"><i class="bi bi-inbox"></i> No domains available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Footer -->
    <div class="card-footer">
        {{ $domains->links() }}
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ mix('js/admin/components/daterangepicker.js')}}"></script>
@endpush
