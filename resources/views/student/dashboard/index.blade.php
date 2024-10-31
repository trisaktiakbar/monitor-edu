<x-student.layout>
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-lg-8 mb-4">

            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Welcome,
                                {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}! 🎉</h5>
                            <p class="mb-4">
                                Laziness only leads to regret in the future. <span class="fw-bold">Rise up now</span>,
                                and do something that adds
                                value to yourself!
                            </p>
                            <a href="/student/courses" class="btn btn-sm btn-outline-primary">View Class</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="/assets/student/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="divider text-start-center mt-4 mb-3">
                <div class="divider-text">
                    <i class="bx bx-star"></i>
                </div>
            </div>

            <h5 class="pb-1">Online Classes</h5>

            @foreach ($courses as $course)
                <div class="mb-4">
                    <a href="/student/courses/show/{{ $course->slug }}">
                        <div class="card">
                            <div class="row g-0">
                                <div style="height: 200px" class="col-sm-4 col-lg-4">
                                    <img class="card-img card-img-left object-cover h-100"
                                        src="{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/admin/img/img.png' }}"
                                        alt="Card image" />
                                </div>
                                <div class="col-sm-8 col-lg-8">
                                    <div class="card-body">
                                        <h4 class="card-title mb-2">
                                            {{ $course->title }}
                                        </h4>

                                        <div class="d-flex mb-2">
                                            <i class="bx bx-group me-2"></i>
                                            <p class="card-text text-secondary">
                                                {{ $course->teacher->first_name . ' ' . $course->teacher->last_name }}
                                            </p>
                                        </div>
                                        <p class="mb-0 text-secondary"><small>Progress Belajar</small></p>


                                        @php
                                            $totalCompletedContent = $course->courseEntry
                                                ->pluck('contentEntry.*.completedContentByStudent')
                                                ->flatten()
                                                ->where('student_id', Auth::user()->id)
                                                ->count();

                                            $totalContentEntries = $course->courseEntry
                                                ->pluck('contentEntry')
                                                ->flatten()
                                                ->count();

                                            $progressPercentage =
                                                $totalContentEntries > 0
                                                    ? round(($totalCompletedContent * 100) / $totalContentEntries)
                                                    : 0;
                                        @endphp

                                        <div class="progress mb-3">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                                role="progressbar" style="width: {{ $progressPercentage }}%"></div>
                                        </div>

                                        <p class="card-text">
                                            <small class="text-muted">
                                                Last updated {{ $course->updated_at->diffForHumans() }}
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

            <div class="text-center">
                <button type="button" class="btn btn-outline-primary btn-sm mt-2 mb-3">
                    Show More
                    <i class="bx bx-right-arrow-alt"></i>
                </button>
            </div>

        </div>
        <div class="col-lg-4">

            <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-2">

                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <a href="/student/courses">
                                    <div class="avatar flex-shrink-0">
                                        <span class="badge bg-label-primary"><i class="bx bx-layout"></i></span>
                                    </div>
                                </a>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">
                                            View Courses
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <a href="/student/courses">
                                <span class="fw-semibold d-block mb-1 text-gray">Online Classes</span>
                                <h4 class="card-title mb-2">
                                    {{ count($courses) }}&nbsp;{{ count($courses) > 1 ? 'Courses' : 'Course' }}</h4>
                                {{-- <small class="text-success fw-semibold">72,5%</small> --}}
                                <small class="text-success fw-semibold">View All Courses</small>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="col-lg-6 col-md-12 col-6 mb-2">

                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <a href="/student/tasks">
                                    <div class="avatar flex-shrink-0">
                                        <span class="badge bg-label-success"><i class="bx bx-book-content"></i></span>
                                    </div>
                                </a>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="/student/tasks">
                                            View Tasks
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <a href="/student/tasks">
                                <span class="fw-semibold d-block mb-1 text-gray">Tasks</span>
                                <h4 class="card-title mb-2">{{ $num_tasks }} Tasks</h4>
                                {{-- <small class="text-success fw-semibold">100%</small> --}}
                                <small class="text-success fw-semibold">View All Tasks</small>
                            </a>

                        </div>
                    </div>

                </div>

            </div>

            <div class="divider text-end-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-group"></i>
                </div>
            </div>

            <h5 class="pb-1">Teachers</h5>

            <x-student.card-teachers></x-student.card-teachers>

        </div>


    </div>



</x-student.layout>
