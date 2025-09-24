<div id="kt_app_sidebar" class="app-sidebar" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="auto" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    @php
        $moduleActive = Request::segment(2);
        $subModuleActive = Request::segment(3) ?? 'index';
    @endphp
    <!--begin::Sidebar secondary-->
    <div class="app-sidebar-secondary w-100">
        <!--begin::Sidebar menu-->
        <div id="kt_app_sidebar_secondary_wrapper" class="hover-scroll-y" data-kt-scroll="true" data-kt-scroll-activate="{default: true, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-wrappers="#kt_app_sidebar_secondary_menu, #kt_app_sidebar_secondary_tags" data-kt-scroll-offset="5px">
            <!--begin::Sidebar menu-->
            <div class="app-sidebar-menu menu menu-sub-indention menu-rounded menu-column" id="kt_app_sidebar_secondary_menu" data-kt-menu="true">
                <!--begin:Menu item-->
                <a href="{{ route('admin.index') }}" class="menu-item here show menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span class="menu-title">Dashboards</span>
                    </span>
                </a>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                @foreach(config('general.sidebar.list_module') as $key => $module)
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{$moduleActive === $key ? 'show' : ''}}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="{{$module['icon']}}"></i>
                        </span>
                        <span class="menu-title">{{$module['title']}}</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        @foreach($module['submodule'] as $keySub => $submodule)
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{($subModuleActive === $keySub && $moduleActive === $key) ? 'active' : ''}}" href="{{ route($submodule['router']) }}">
                                <span class="menu-bullet">
                                    <i class="{{$submodule['icon']}}"></i>
                                </span>
                                <span class="menu-title">{{$submodule['title']}}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        @endforeach
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                @endforeach
                <!--end:Menu item-->
            </div>
            <!--end::Sidebar menu-->
        </div>
        <!--end::Sidebar menu-->
    </div>
    <!--end::Sidebar secondary-->
</div>
