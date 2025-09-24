@extends('layouts.admin')

@section('title', 'Video')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="https://unpkg.com/video.js/dist/video-js.css" rel="stylesheet">
    <link href="https://vjs.zencdn.net/7.20.3/video-js.css" rel="stylesheet" />
@endpush

@section('content')
    <!--begin::Card-->
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header pt-6 pb-6">
            <div class="row w-100 d-flex align-items-center">
                <div class="col-12">
                    <form action="{{ route('admin.videos.index') }}" method="GET">
                        <div class="row g-6 align-items-end">
                            <div class="col-12 col-md-3 position-relative">
                                <i class="bi bi-search fs-4 position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                                <input type="text" name="keyword" value="{{ $filters['keyword'] }}"
                                    class="form-control ps-12" placeholder="Search Domain"/>
                            </div>
                            <div class="col-12 col-md-3">
                                <select class="form-select" data-control="select2" name="category_id">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $filters['category_id'] == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <select name="status" class="form-select" data-control="select2">
                                    <option value="">All Status</option>
                                    <option value="{{ App\Models\Video::STATUS_DRAFT }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_DRAFT ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                    <option value="{{ App\Models\Video::STATUS_PROCESSING }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_PROCESSING ? 'selected' : '' }}>
                                        Processing
                                    </option>
                                    <option value="{{ App\Models\Video::STATUS_PUBLISHED }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_PUBLISHED ? 'selected' : '' }}>
                                        Published
                                    </option>
                                    <option value="{{ App\Models\Video::STATUS_CONVERTED }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_CONVERTED ? 'selected' : '' }}>
                                        Converted
                                    </option>
                                    <option value="{{ App\Models\Video::STATUS_READY }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_READY ? 'selected' : '' }}>
                                        Ready
                                    </option>
                                    <option value="{{ App\Models\Video::STATUS_ERROR_CONVERTED }}"
                                        {{ $filters['status'] === App\Models\Video::STATUS_ERROR_CONVERTED ? 'selected' : '' }}>
                                        Error Converted
                                    </option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <input type="text" name="dateRange" value="{{ $filters['dateRange'] }}"
                                    class="form-control daterange-btn" placeholder="Created At"
                                    data-format="YYYY/MM/DD HH:mm:ss" autocomplete="off" />
                            </div>
                        </div>

                        <div class="row mt-2 g-5 align-items-center">
                            <div class="col-12 col-md-6 d-flex gap-2">
                                <button type="submit" class="btn btn-gradient-success btn-sm">Apply</button>
                                <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                            </div>
                            <div class="col-12 col-md-6 d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('admin.videos.create') }}" id="actionBtn" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i> Add
                                </a>
                                <button type="button" class="btn btn-danger btn-delete-multiple js-delete-btn btn-sm" style="display: none;"
                                    data-action="{{ route('admin.videos.bulkDelete') }}">
                                    <i class="bi bi-x me-1 fs-2"></i> Delete
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body pt-0 overflow-auto">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                <thead id="data-head">
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input head-check" type="checkbox" id="js-checkAll"/>
                            </div>
                        </th>
                        <th class="min-w-125px">Thumb</th>
                        <th class="min-w-125px">Name</th>
                        <th class="min-w-125px">Status</th>
                        <th class="min-w-125px">Categories</th>
                        <th class="min-w-125px">Created At</th>
                        <th class="min-w-125px">Updated At</th>
                        <th class="text-end min-w-70px">Actions</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600" id="data-body">
                    @foreach ($videos as $video)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input row-checkbox head-check" type="checkbox" value="{{ $video->id }}" />
                                </div>
                            </td>
                            <td>
                                <div class="position-relative d-inline-block video-thumb cursor-pointer"
                                    data-action="{{ route('video.getUrl', ['video_id' => $video->id]) }}">
                                    <img src="{{ asset('storage/' . $video->thumbnails[0]->url) }}" class="avatar-video"
                                        alt="Avatar">
                                    <i
                                        class="bi bi-play-circle position-absolute top-50 start-50 translate-middle fs-2 text-white"></i>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.videos.edit', $video->id) }}"
                                    class="text-gray-800 mb-1">{{ $video->name }}</a>
                            </td>
                            <td>
                                <span class="style-{{ $video->status }} mb-1">{{ $video->status }}</span>
                            </td>
                            <td>
                                @foreach ($video->categories as $index => $category)
                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="fs-7 badge badge-light-secondary mb-1">{{ $category->name }}</a>
                                @endforeach
                            </td>
                            <td> {{ $video->created_at->format('H:i d/m/Y') }} </td>
                            <td> {{ $video->updated_at->format('H:i d/m/Y') }} </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                    <i class="ki-outline ki-down fs-5 ms-1"></i></a>
                                <!--begin::Menu-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="{{ route('admin.videos.edit', $video->id) }}"
                                            class="menu-link px-3">Edit</a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <button data-bs-toggle="modal" data-bs-target="#kt_modal_stacked_1"
                                            type="button" data-id="{{ $video->id }}"
                                            class="link-primary btn border-0 shadow-none menu-link px-3 w-100 btn-delete-single">Delete</button>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu-->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $videos->appends(request()->query())->links() }}
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Đang phát video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body p-0">
                    <video id="video-player" class="video-js vjs-default-skin vjs-big-play-centered vjs-fluid" controls
                        preload="auto">
                    </video>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/video.js/dist/video.js"></script>
    <script src="https://unpkg.com/videojs-hls-quality-selector/dist/videojs-hls-quality-selector.js"></script>
    <script>
        let player = null;
        let lastProgress = 0;
        $('.video-thumb').on('click', function() {
            const action = $(this).data('action');
            const videoEl = $('#video-player')[0];

            axios.get(action)
                .then(response => {
                    const url = response.data.url;

                    if (!player) {
                        player = videojs(videoEl, {
                            autoplay: true,
                            controls: true,
                            preload: 'auto',
                            fluid: true,
                            responsive: true,
                            controlBar: {
                                children: [
                                    'playToggle',
                                    'progressControl',
                                    'volumePanel',
                                    'qualitySelector',
                                    'fullscreenToggle'
                                ]
                            }
                        });

                        player.on('timeupdate', () => {
                            const progressKey = "video-progress-" + response.data.id;
                            localStorage.setItem(progressKey, player.currentTime());
                        });
                    }

                    player.on('loadedmetadata', () => {
                        const levels = player.qualityLevels();
                        for (let i = 0; i < levels.length; i++) {
                            const level = levels[i];
                            if (level.bitrate === Math.max(...Array.from(levels, l => l.bitrate))) {
                                level.enabled = true;
                            } else {
                                level.enabled = false;
                            }
                        }
                    });

                    player.hlsQualitySelector({
                        displayCurrentQuality: true,
                        onChange: function(level) {
                            const levels = player.qualityLevels();
                            for (let i = 0; i < levels.length; i++) {
                                const l = levels[i];
                                l.enabled = (l.height === level.height);
                            }
                            // Optional: reload fragment hiện tại
                            player.currentTime(player.currentTime());
                        }
                    });

                    player.src({
                        src: url,
                        type: 'application/x-mpegURL'
                    });

                    player.play();

                    const modal = new bootstrap.Modal($('#videoModal')[0]);
                    modal.show();
                    $('#videoModal').one('hidden.bs.modal', function() {
                        if (player) {
                            player.pause();
                        }
                    });
                })
                .catch(error => {
                    alert(error.response?.data?.message || error.message);
                });
        });
    </script>
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ mix('js/admin/components/daterangepicker.js') }}"></script>
@endpush
