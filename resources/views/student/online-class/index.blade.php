<x-student.layout>
    <h4 class="fw-bold py-3 mb-4"><a href="/student" class="text-muted fw-light">Dashboard /</a> Online Class</h4>

    <div class="row">
        <div class="col-lg-8 mb-4">

            @foreach ($registered_students as $registered_student)
                <div class="mb-4">
                    <a href="/student/course/show/{{ $registered_student->course->slug }}">
                        <div class="card">
                            <div class="row g-0">
                                <div class="col-sm-4 col-lg-4">
                                    <img style="height: 200px;" class="card-img object-cover object-center"
                                        src="{{ $registered_student->course->cover_image ? asset('/storage/course/cover-image/' . $registered_student->course->cover_image) : '/assets/admin/img/img.png' }}"
                                        alt="Card image" />
                                </div>
                                <div class="col-sm-8 col-lg-8">
                                    <div class="card-body">
                                        <h4 class="card-title mb-2">
                                            {{ $registered_student->course->title }}
                                        </h4>

                                        <div class="d-flex mb-2">
                                            <i class="bx bx-group me-2"></i>
                                            <p class="card-text text-secondary">
                                                {{ $registered_student->course->teacher->first_name . ' ' . $registered_student->course->teacher->last_name }}
                                            </p>
                                        </div>
                                        <p class="mb-0 text-secondary"><small>Progress Belajar</small></p>
                                        <div class="progress mb-3">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                                role="progressbar" style="width: 20%" aria-valuenow="20"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>

                                        <p class="card-text"><small class="text-muted">Last updated 3 mins
                                                ago</small>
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
