<x-admin.layout>

    <div class="pagetitle">
        <h1>Courses</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Courses</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="row">
            <div class="col-md-8">
                @forelse ($student_classes as $student_class)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center pt-3">
                            <div>
                                <h5 class="card-title py-0 ">{{ $student_class->class_name }}</h5>
                                @if ($student_class->description)
                                    <p class="small pb-0 mb-0">{{ $student_class->description }}</p>
                                @endif
                            </div>

                        </div>
                    </div>

                    <div class="card mb-3 pt-3 px-3">

                        <div>
                            <a href="/admin/courses/{{ $student_class->slug }}/new-course"
                                class="btn btn-link text-decoration-none">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-plus-square fs-5"></i>
                                    <div>New Course</div>
                                </div>
                            </a>
                        </div>

                        <ul class="list-group list-group-flush">

                            @forelse ($student_class->course as $course)
                                <li class="list-group-item">
                                    <a class="link-custom-hover"
                                        href="/admin/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
                                        <div class="row g-0 my-3">
                                            <div class="col-md-3">
                                                <div class="bg-cover shadow-sm border border-1 rounded"
                                                    style="background-image: url('{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/admin/img/img.png' }}');">
                                                    <div class="custom-hover-overlay rounded overflow-hidden">
                                                        <div class="bg-dark bg-opacity-50 d-flex align-items-center justify-content-center"
                                                            style="min-height:130px">
                                                            <p
                                                                class="small text-white m-0 p-0 d-inline border border-white rounded-pill px-3 py-1 fw-semibold">
                                                                <i class="bi bi-eye-fill"></i>&ensp;Lihat
                                                            </p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-9">
                                                <div class="card-body pb-0">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="card-title text-uppercase mt-3 my-md-1 py-0">
                                                                {{ $course->title }}
                                                            </h5>
                                                            <p class="blockquote-footer p-0 mt-0 mb-1">
                                                                &ensp;{{ $course->academic_year }} Semester
                                                                {{ explode('/', $course->academic_year)[1] % 2 === 0 ? 'Genap' : 'Ganjil' }}
                                                            </p>
                                                            <h5
                                                                class="bg-primary px-1 py-0 small text-white d-inline rounded-1 mt-2 ">
                                                                Published
                                                            </h5>
                                                            <p class="card-text mt-2 mb-0 p-0 small text-secondary">
                                                                {{ Str::limit($course->description, 120) }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="list-group-item py-3 text-center mb-4 small">There are no classes available
                                    yet
                                </li>
                            @endforelse

                        </ul>
                    </div>

                @empty
                @endforelse
                {{-- ------------------------------------ --}}

            </div>
            <div class="col-md-4">
                <x-admin.card-recent-activities></x-admin.card-recent-activities>
            </div>
    </section>

</x-admin.layout>
