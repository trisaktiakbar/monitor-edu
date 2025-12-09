@props(['course', 'num_modules', 'num_tasks'])

<div class="card">
    <img src="{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/' . Auth::user()->role . '/img/img.png' }}"
        class="card-img-top object-cover rounded">
    <div class="card-body">
        <h5 class="card-title pb-0">{{ $course->title }}</h5>
        <div class="card-text">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="d-flex flex-wrap mb-3">
                        <div>
                            <p class="small text-nowrap pe-3 py-0 my-1">
                                <i class="bi bi-person-fill text-primary"></i>
                                &nbsp;{{ $course->teacher?->first_name . ' ' . $course->teacher?->last_name }}
                            </p>
                            <p class="small text-nowrap pe-3 py-0 my-1">
                                <i class="bi bi-book-half text-primary"></i>
                                &nbsp;{{ $num_modules }} modules
                            </p>
                        </div>
                        <div>
                            <p class="small text-nowrap pe-3 py-0 my-1">
                                <i class="bi bi-pencil-fill text-primary"></i>
                                &nbsp;{{ $num_tasks }} tasks
                            </p>
                            <p class="small text-nowrap pe-3 py-0 my-1">
                                <i class="bi bi-people-fill text-primary"></i>
                                &nbsp;{{ count($course->studentClass->student) }} students
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-nowrap">
                    <a href="/{{ Auth::user()->role }}/courses/{{ $course->studentClass->slug }}/edit/{{ $course->slug }}"
                        class="btn btn-primary text-white btn-sm" title="Edit">
                        <i class="bi bi-pencil-fill"></i><span>&ensp;Edit</span>
                    </a>
                </div>

            </div>
            <p>{{ $course->description }}</p>
        </div>
    </div>
</div>
