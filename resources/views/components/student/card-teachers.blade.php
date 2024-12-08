<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Teachers</h5>
        <div class="dropdown">
            <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                <a class="dropdown-item" href="javascript:void(0);">View More</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <ul class="p-0 m-0">
            @foreach ($teachers as $teacher)
                @if ($loop->iteration > 6)
                    <div class="d-flex justify-content-center">
                        <button class="btn btn-outline-danger btn-sm">View More</button>
                    </div>
                @break
            @endif

            <li class="d-flex mb-4 pb-1">
                @if (!$teacher->photo)
                    <div class="avatar flex-shrink-0 me-2">
                        <span class="badge bg-label-danger"><i class="bx bx-user bx-sm"></i></span>
                    </div>
                @else
                    <div class="avatar flex-shrink-0 me-2">
                        <img src="{{ asset(env('STORAGE_PATH') . '/profile/photo/' . $teacher->photo) }}"
                            alt="" class="rounded-1 object-cover object-top" style="object-position: top">
                    </div>
                @endif
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div class="me-2">
                        <h6 class="mb-0">{{ $teacher->first_name . ' ' . $teacher->last_name }}</h6>
                        <small class="text-muted d-block mb-1">Teacher</small>
                    </div>
                    @if ($teacher->last_seen)
                        <div class="user-progress d-flex align-items-center gap-1">
                            <h6 class="mb-0 text-secondary small">Last Seen
                                {{ \Carbon\Carbon::parse($teacher->last_seen)->diffForhumans() }}
                            </h6>
                        </div>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
</div>
</div>
