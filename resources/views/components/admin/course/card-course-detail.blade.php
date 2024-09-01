@props(['course', 'num_modules', 'num_tasks'])

<div class="card">
    <img src="{{ $course->cover_image ? asset('/storage/course/cover-image/' . $course->cover_image) : '/assets/admin/img/img.png' }}"
        class="card-img-top object-cover rounded" alt="...">
    <div class="card-body">
        <h5 class="card-title pb-0">{{ $course->title }}</h5>
        <div class="card-text">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="d-flex flex-wrap mb-3">
                        <div>
                            <p class="small text-nowrap pe-3 py-0 my-1">
                                <i class="bi bi-person-fill text-primary"></i>
                                &nbsp;{{ $course->teacher->first_name . ' ' . $course->teacher->last_name }}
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
                                &nbsp;{{ count($course->registeredStudent) }} students
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-nowrap">
                    <a href="/admin/course/edit/{{ $course->slug }}" class="btn btn-warning text-white btn-sm"
                        title="Edit">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#deleteClassModal"
                        class="btn btn-danger btn-sm" title="Delete">
                        <i class="bi bi-trash3-fill"></i>
                    </button>

                    <div class="modal fade" id="deleteClassModal" tabindex="-1" aria-labelledby="deleteClassModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="deleteClassModalLabel">
                                        Are You Sure ?
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body lh-lg">
                                    Are you sure you want to delete <b>{{ $course->title }}</b> class?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <form action="/admin/course/delete/{{ $course->slug }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="slug" value="{{ $course->slug }}">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <p>{{ $course->description }}</p>
        </div>
    </div>
</div>
