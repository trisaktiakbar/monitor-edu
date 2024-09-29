<x-student.layout>
    <h5 class="fw-bold py-3 mb-3">
        <a href="/student" class="text-muted fw-light">Dashboard /</a>
        <span>Courses</span>
    </h5>

    <div class="row">
        <div class="col-lg-8 mb-4">

            @foreach ($courses as $course)
                <div class="mb-4">
                    <a href="/student/courses/show/{{ $course->slug }}">
                        <div class="card">
                            <div class="row g-0">
                                <div class="col-sm-4 col-lg-4">
                                    <img style="height: 200px;" class="card-img object-cover object-center"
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
                                        <p class="mb-0 text-secondary">
                                            <small>
                                                Progress Belajar
                                            </small>
                                        </p>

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

        </div>
        <div class="col-lg-4">

            <x-student.card-teachers></x-student.card-teachers>

            <div class="divider text-end-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-group"></i>
                </div>
            </div>
        </div>


    </div>



</x-student.layout>
