@props(['course'])

<div class="card">
    <img class="card-img-top rounded"
        src="{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/admin/img/img.png' }}"
        alt="Card image cap" />
    <div class="card-body">
        <h5 class="card-title">{{ $course->title }}</h5>
        <div class="d-flex flex-wrap mb-3">
            <div>
                <p class="text-nowrap pe-3 py-0 my-1">
                    <i class="bx bx-group text-primary"></i>
                    &nbsp;{{ $course->teacher->first_name . ' ' . $course->teacher->last_name }}
                </p>
                <p class="text-nowrap pe-3 py-0 my-1">
                    <i class="bx bx-book text-primary"></i>
                    &nbsp;{{ $course->num_modules }} modules
                </p>
            </div>
            <div>
                <p class="text-nowrap pe-3 py-0 my-1">
                    <i class="bx bx-book-content text-primary"></i>
                    &nbsp;{{ $course->num_tasks }} tasks
                </p>
                <p class="text-nowrap pe-3 py-0 my-1">
                    <i class="bx bx-user-pin text-primary"></i>
                    &nbsp;{{ count($course->studentClass->student) }} students
                </p>
            </div>
        </div>
    </div>
    <ul class="list-group list-group-flush">
        <li class="list-group-item"></li>
        <li class="list-group-item">Last updated {{ $course->updated_at->diffForHumans() }}</li>
    </ul>
</div>
