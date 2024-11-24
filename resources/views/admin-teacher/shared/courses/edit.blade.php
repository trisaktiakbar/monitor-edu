<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>{{ $course->title }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/course">Course</a></li>
                <li class="breadcrumb-item active">{{ $course->title }}</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Course</h5>

                        <!-- Floating Labels Form -->
                        <form
                            action="/{{ Auth::user()->role }}/courses/{{ $course->studentClass->slug }}/update/{{ $course->slug }}"
                            method="post" enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror" id="title"
                                                name="title" placeholder="Course Title"
                                                value="{{ old('title', $course->title) }}">
                                            <label for="title">Course Title</label>
                                            @error('title')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <div class="form-floating ">
                                            <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Description" id="description"
                                                name="description" style="height: 200px;">{{ old('description', $course->description) }}</textarea>
                                            <label for="floatingTextarea">Description</label>
                                            @error('description')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 mb-3 ">
                                            <div class="form-floating">
                                                <select class="form-select @error('teacher') is-invalid @enderror"
                                                    id="teacher" name="teacher" required>
                                                    @foreach ($teachers as $teacher)
                                                        <option value="{{ $teacher->id }}"
                                                            {{ $course->teacher_id == $teacher->id ? 'selected' : '' }}>
                                                            {{ $teacher->first_name . ' ' . $teacher->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="teacher">Teacher</label>
                                                @error('teacher')
                                                    <div class="form-text text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="col-lg-6 mb-3 ">
                                            <div class="form-floating">
                                                <select class="form-select @error('academic_year') is-invalid @enderror"
                                                    id="academic_year" name="academic_year" aria-label="State">
                                                    @for ($i = 0; $i < 10; $i++)
                                                        <option {{ $i == 0 ? 'selected' : '' }}
                                                            value="{{ date('Y') + $i - 1 . '/' . date('Y') + $i }}"
                                                            {{ $course->academic_year == date('Y') + $i - 1 . '/' . date('Y') + $i ? 'selected' : '' }}>
                                                            {{ date('Y') + $i - 1 . ' / ' . date('Y') + $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <label for="academic_year">Academic Year</label>
                                                @error('academic_year')
                                                    <div class="form-text text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3 text-center">
                                        <label for="cover_image" class="form-label">
                                            <img src="{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/' . Auth::user()->role . '/img/img.png' }}"
                                                id="imgPreview" class="object-cover w-100 border rounded">
                                        </label>
                                        <input type="file" class="form-control" id="cover_image" name="cover_image"
                                            placeholder="Cover" accept="image/png, image/jpeg, image/jpg"
                                            onchange="loadImage(event)">
                                        @error('cover_image')
                                            <div class="form-text text-danger text-start">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <a href="/{{ Auth::user()->role }}/course/show/{{ $course->slug }}" type="button"
                                        class="btn btn-outline-secondary" title="Back"><i
                                            class="bi bi-chevron-left"></i></a>
                                    <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Delete Course</h5>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <div class="small">
                                <p class="fw-bold mb-1">Are you sure you want to delete this course?</p>
                                <div>
                                    If you delete this course, all modules, tasks, and student data in this course will
                                    also be deleted.
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal">
                            Delete Course
                        </button>

                        <div class="modal fade" id="deleteCourseModal" tabindex="-1"
                            aria-labelledby="deleteCourseModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="deleteCourseModalLabel">Are you sure ?</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete this course ?
                                    </div>
                                    <div class="modal-footer">
                                        <form
                                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/delete/{{ $course->slug }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Delete</button>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Students by Gender</h5>

                        <x-admin-teacher.shared.doughnut-chart :id="'studentStatisticByGender'"
                            :data="$chart_data_students_by_gender"></x-admin-teacher.shared.doughnut-chart>

                    </div>
                </div>
            </div>
        </div>
    </section>

</x-admin-teacher.shared.layout>
