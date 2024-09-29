<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Students</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="row my-4">
            <div class="col-md-8">

                <div class="d-flex align-items-center gap-3">

                    @if (Auth::user()->role === 'admin')
                        <button type="button" class="btn btn-primary me-auto" data-bs-toggle="modal"
                            data-bs-target="#newClassModal">
                            <i class="bi bi-plus-lg"></i>&ensp;New Class
                        </button>

                        <div class="modal fade" id="newClassModal" tabindex="-1" aria-labelledby="newClassModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="newClassModalLabel">New Class</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="/{{ Auth::user()->role }}/student-class/store" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="class_name"
                                                    name="class_name" placeholder="Class Name">
                                                <label for="class_name">Class Name</label>
                                            </div>
                                            <div class="form-floating">
                                                <textarea class="form-control" placeholder="Description" id="description" name="description" style="height: 150px"></textarea>
                                                <label for="description">Description</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    <p class="m-0 p-0 text-nowrap">Select Class</p>

                    <div class="col-12 col-sm-3 col-xxl-2">
                        <select class="form-select" id="form-select-student-class">
                            <option value="" selected>All Class</option>
                            @foreach ($student_classes as $student_class)
                                <option value="{{ $student_class->slug }}"
                                    {{ request()->get('class') && request()->get('class') === $student_class->slug ? 'selected' : '' }}>
                                    {{ $student_class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-md-8">

                @foreach ($student_classes as $student_class)
                    <div class="card recent-sales overflow-auto card-student-class {{ request()->get('class') && request()->get('class') !== $student_class->slug ? 'd-none' : '' }}"
                        data-student-class="{{ $student_class->slug }}">
                        <div class="filter">
                            <a class="icon" href="" data-bs-toggle="dropdown"><i
                                    class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li>
                                    <a class="dropdown-item cursor-pointer" data-bs-toggle="modal"
                                        data-bs-target="#editClassModal{{ $student_class->id }}">Edit Class
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item cursor-pointer text-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteClassModal{{ $student_class->id }}">Delete Class
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title">{{ $student_class->class_name }} <span>| Students</span></h5>

                            @if (Auth::user()->role === 'admin')
                                <a href="/{{ Auth::user()->role }}/students/new-student?class={{ $student_class->slug }}"
                                    class="btn btn-primary btn-sm mb-3">
                                    <i class="bi bi-plus-lg"></i>&ensp;Add New Student
                                </a>
                            @endif

                            <x-admin-teacher.shared.table-students
                                :students="$student_class->student->sortBy('first_name')"></x-admin-teacher.shared.table-students>

                        </div>

                    </div>

                    <div class="modal fade" id="editClassModal{{ $student_class->id }}" tabindex="-1"
                        aria-labelledby="editClassModal{{ $student_class->id }}Label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="editClassModal{{ $student_class->id }}Label">
                                        Edit Class
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form
                                    action="/{{ Auth::user()->role }}/student-class/update/{{ $student_class->slug }}"
                                    method="post">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">
                                        <div class="form-floating mb-3">
                                            <input type="text"
                                                class="form-control @error('class_name') is_invalid @enderror"
                                                id="class_name" name="class_name" placeholder="Class Name"
                                                value="{{ old('class_name', $student_class->class_name) }}"
                                                maxlength="255" required>
                                            <label for="class_name">Class Name</label>
                                            @error('class_name')
                                                <div class="form-text text-danger text-start">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="form-floating">
                                            <textarea class="form-control @error('description') is_invalid @enderror" placeholder="Description" id="description"
                                                name="description" maxlength="255" style="height: 150px">{{ old('description', $student_class->description) }}</textarea>
                                            <label for="description">Description</label>
                                            @error('description')
                                                <div class="form-text text-danger text-start">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            Save changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="deleteClassModal{{ $student_class->id }}" tabindex="-1"
                        aria-labelledby="deleteClassModal{{ $student_class->id }}Label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="deleteClassModal{{ $student_class->id }}Label">
                                        Are you sure?</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete the <b>{{ $student_class->class_name }}</b> class?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <form
                                        action="/{{ Auth::user()->role }}/student-class/delete/{{ $student_class->slug }}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete Class</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="col-md-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>
            </div>
    </section>

    <script>
        $('#form-select-student-class').on('change', function() {
            $('.card-student-class').addClass('d-none');

            let selectedValue = $('#form-select-student-class').val();

            if (!selectedValue) {
                $('.card-student-class').removeClass('d-none');
            }
            $(`.card-student-class[data-student-class="${selectedValue}"]`).removeClass('d-none');
        });
    </script>

</x-admin-teacher.shared.layout>
