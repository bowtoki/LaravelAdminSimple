@extends('layouts.admin')

@section('title', 'User')

@section('content')
<div class="card">
    <!--begin::Card header-->
    <div class="card-header pt-6 pb-6">
        <div class="row w-100 d-flex align-items-center">
            <div class="col-12">
                 <form action="{{ route('admin.users.index') }}" method="GET">
                    <div class="row g-6 align-items-end">
                        <div class="col-12 col-md-3 position-relative">
                            <i class="bi bi-search fs-4 position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                            <input type="text" name="keyword" value="{{ $filters['keyword'] }}"
                            class="form-control ps-12" placeholder="Search Domain"
                            style="min-width: 180px;" />
                        </div>
                    </div>
                    <div class="row mt-2 g-5 align-items-center">
                        <div class="col-12 col-md-6 d-flex gap-2">
                            <button type="submit" class="btn btn-gradient-success btn-sm">Apply</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                        </div>
                        <div class="col-12 col-md-6 d-flex gap-2 justify-content-md-end">
                            <a href="{{ route('admin.users.create') }}" id="actionBtn" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Add
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card-body pt-0 overflow-auto" style="padding-right: 40px;">
        <!--begin::Table-->
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
            <thead>
                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th class="w-10px pe-2">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input class="form-check-input" type="checkbox"/>
                        </div>
                    </th>
                    <th class="min-w-125px">Name</th>
                    <th class="min-w-125px">Email</th>
                    <th class="min-w-125px">Created Date</th>
                    <th class="text-end min-w-70px">Actions</th>
                </tr>
            </thead>
            <tbody class="fw-semibold text-gray-600">
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" value="{{ $user->id }}"/>
                            </div>
                        </td>
                        <td>
                            <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $user->name }}</a>
                        </td>
                        <td>
                            <a href="#" class="text-gray-600 text-hover-primary mb-1">{{ $user->email }}</a>
                        </td>
                        <td> {{ $user->created_at }} </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                            <i class="ki-outline ki-down fs-5 ms-1"></i></a>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <a href="{{ route('admin.users.edit',$user->id) }}" class="menu-link px-3">Edit</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-primary btn border-0 shadow-none menu-link px-3 w-100">Xóa</button>
                                    </form>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!--end::Table-->
    </div>
    <!--end::Card body-->
    <!--end::Card body-->
    <div class="card-footer">
        {{ $users->links() }}
    </div>
</div>
@endsection
