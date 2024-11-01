<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>{{ $student_class->class_name }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/courses">Course</a></li>
                <li class="breadcrumb-item"><a
                        href="/{{ Auth::user()->role }}/courses">{{ $student_class->class_name }}</a></li>
                <li class="breadcrumb-item active">New Course</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New Course</h5>

                        <!-- Floating Labels Form -->
                        <form action="/{{ Auth::user()->role }}/{{ $student_class->slug }}/courses/store" method="post"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror" id="title"
                                                name="title" placeholder="Course Name">
                                            <label for="title">Course Name</label>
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
                                                name="description" style="height: 200px;"></textarea>
                                            <label for="floatingTextarea">Description</label>
                                            @error('description')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <div class="row">
                                            @if (Auth::user()->role !== 'teacher')
                                                <div
                                                    class="{{ Auth::user()->role !== 'teacher' ? 'col-lg-6' : 'col-12' }}">
                                                    <div class="form-floating">
                                                        <select
                                                            class="form-select @error('teacher') is-invalid @enderror"
                                                            id="teacher" name="teacher" required>
                                                            @foreach ($teachers as $teacher)
                                                                <option value="{{ $teacher->id }}">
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
                                            @endif
                                            <div class="col-lg-6">
                                                <div class="form-floating">
                                                    <select
                                                        class="form-select @error('academic_year') is-invalid @enderror"
                                                        id="academic_year" name="academic_year" aria-label="State">
                                                        @for ($i = 0; $i < 10; $i++)
                                                            <option {{ $i == 0 ? 'selected' : '' }}
                                                                value="{{ date('Y') + $i - 1 . '/' . date('Y') + $i }}">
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

                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3 text-center">
                                        <label for="cover_image" class="form-label">
                                            <img src="/assets/{{ Auth::user()->role }}/img/img.png" id="imgPreview"
                                                class="object-cover w-100 border rounded">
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
                                    <a href="/{{ Auth::user()->role }}/course" type="button"
                                        class="btn btn-outline-secondary" title="Back"><i
                                            class="bi bi-chevron-left"></i></a>
                                    <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
                                </div>
                            </div>
                        </form>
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

                <div class="card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </section>

</x-admin-teacher.shared.layout>
