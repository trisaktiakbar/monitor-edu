<x-admin.layout>

    <div class="pagetitle">
        <h1>{{ $course->title }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/course">Course</a></li>
                <li class="breadcrumb-item active">{{ $course->title }}</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            Modules & Tasks
                        </h5>

                        <button type="button" class="btn btn-primary btn-sm text-center mb-4 px-3 rounded-pill"
                            data-bs-toggle="modal" data-bs-target="#newEntryModal">
                            <i class="bi bi-plus-lg"></i>&ensp;Add New Entry
                        </button>

                        <div class="modal fade" id="newEntryModal" tabindex="-1" aria-labelledby="newEntryModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="newEntryModalLabel">New Entry</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="/admin/new-entries/store" method="post">
                                        @csrf

                                        <div class="modal-body">
                                            <input type="hidden" name="course_slug" value="{{ $course->slug }}">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="title" name="title"
                                                    placeholder="Entry Name">
                                                <label for="title">Entry Name</label>
                                                @error('title')
                                                    <div class="form-text text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="accordion accordion-flush" id="accordionPanelsStayOpenExample">
                            @forelse ($course->courseEntry as $course_entry)
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#panelsStayOpen-collapse{{ $course_entry->id }}"
                                            aria-expanded="false"
                                            aria-controls="panelsStayOpen-collapse{{ $course_entry->id }}">
                                            {{ $course_entry->title }}
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapse{{ $course_entry->id }}"
                                        class="accordion-collapse collapse">
                                        <div class="accordion-body pb-5">
                                            <div class="pt-3 pb-2 d-flex justify-content-between">
                                                <div>
                                                    <h6 class="fw-bold">{{ $course_entry->title }}</h6>
                                                </div>
                                                <div>
                                                    <h5 class="cursor-pointer" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </h5>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteEntry{{ $course_entry->id }}Modal">Delete
                                                                Entry</a>
                                                        </li>
                                                        <li><a class="dropdown-item" href="#"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editEntry{{ $course_entry->id }}Modal">Edit
                                                                Entry</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <a href="/admin/course/{{ $course->slug }}/new-content/{{ $course_entry->slug }}"
                                                class="btn btn-outline-primary btn-sm fw-semibold mb-4"><i
                                                    class="bi bi-plus-lg"></i>&nbsp;Add Content
                                            </a>

                                            @foreach ($course_entry->contentEntry as $content_entry)
                                                <a href="/admin/course/{{ $course->slug }}/{{ $course_entry->slug }}/detail/{{ $content_entry->slug }}"
                                                    class="content-entry-hover">
                                                    <div class="py-2">
                                                        <div class="my-2 d-flex gap-3 ">
                                                            @if ($content_entry->enable_submission)
                                                                <img src="/assets/admin/img/icons/icon-task.svg"
                                                                    class="object-contain" style="width: 32px;">
                                                            @elseif ($content_entry->file_ext === 'pdf')
                                                                <img src="/assets/admin/img/icons/icon-pdf.png"
                                                                    class="object-contain" style="width: 32px; ">
                                                            @elseif ($content_entry->file_ext === 'ppt' || $content_entry->file_ext === 'pptx')
                                                                <img src="/assets/admin/img/icons/icon-ppt.png"
                                                                    class="object-contain" style="width: 32px; ">
                                                            @elseif (
                                                                $content_entry->file_ext === 'mp4' ||
                                                                    $content_entry->file_ext === 'mkv' ||
                                                                    $content_entry->file_ext === 'avi' ||
                                                                    $content_entry->file_ext === 'mpg' ||
                                                                    $content_entry->file_ext === 'mpeg')
                                                                <img src="/assets/admin/img/icons/icon-video.png"
                                                                    class="object-contain" style="width: 32px; ">
                                                            @elseif ($content_entry->file_ext === 'doc' || $content_entry->file_ext === 'docx')
                                                                <img src="/assets/admin/img/icons/icon-docs.png"
                                                                    class="object-contain" style="width: 32px; ">
                                                            @else
                                                                <img src="/assets/admin/img/icons/icon-module.svg"
                                                                    class="object-contain" style="width: 32px;">
                                                            @endif
                                                            <div>
                                                                <h5 class="content-entry-title">
                                                                    {{ $content_entry->title }}
                                                                </h5>
                                                                <p class="text-dark fw-normal mb-0">
                                                                    {{ $content_entry->description }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="deleteEntry{{ $course_entry->id }}Modal" tabindex="-1"
                                    aria-labelledby="deleteEntry{{ $course_entry->id }}ModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5"
                                                    id="deleteEntry{{ $course_entry->id }}ModalLabel">Are you sure?
                                                </h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete <b>{{ $course_entry->title }}</b>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <form
                                                    action="/admin/course/{{ $course->slug }}/delete/{{ $course_entry->slug }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="editEntry{{ $course_entry->id }}Modal" tabindex="-1"
                                    aria-labelledby="editEntry{{ $course_entry->id }}Label" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Entry</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form
                                                action="/admin/course/{{ $course->slug }}/update/{{ $course_entry->slug }}"
                                                method="post">

                                                @csrf
                                                @method('PUT')

                                                <div class="modal-body">

                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="title"
                                                            name="title" placeholder="Entry Name"
                                                            value="{{ $course_entry->title }}">
                                                        <label for="title">Entry
                                                            Name</label>
                                                        @error('title')
                                                            <div class="form-text text-danger">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save
                                                        changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse


                        </div>

                    </div>

                </div>

                <div class="card top-selling overflow-auto">

                    <div class="card-body pb-0">
                        <h5 class="card-title">Students <span>| This Class</span></h5>
                        <button type="button" class="btn btn-primary btn-sm text-center mb-4 px-3 rounded-pill"
                            data-bs-toggle="modal" data-bs-target="#addStudentModal">
                            <i class="bi bi-plus-lg"></i>&ensp;Add Student
                        </button>

                        <div class="modal fade" id="addStudentModal" tabindex="-1"
                            aria-labelledby="addStudentModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="addStudentModalLabel">Add Student</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <table class="table table-borderless">
                                            <tbody class="text-center">
                                                @forelse ($unregistered_students as $unregistered_student)
                                                    <tr>
                                                        <th scope="row">
                                                            <a href="#">
                                                                <img src="/assets/admin/img/icons/avatar-male.svg"
                                                                    style="width:40px; height:40px" alt="">
                                                            </a>
                                                        </th>
                                                        <td class="text-start">
                                                            {{ $unregistered_student->first_name . ' ' . $unregistered_student->last_name }}
                                                            ({{ $unregistered_student->username }})
                                                        </td>
                                                        <td>
                                                            <form
                                                                action="/admin/course/{{ $course->slug }}/register-student/store"
                                                                method="post">

                                                                @csrf
                                                                <input type="hidden" id="username" name="username"
                                                                    value="{{ $unregistered_student->username }}">
                                                                <label for="username">
                                                                    <button class="btn btn-outline-primary btn-sm"><i
                                                                            class="bi bi-plus-lg"></i></button>
                                                                </label>

                                                                <input type="submit" class="d-none">
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <p class="my-3 py-0">All students are already in this class.</p>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary"
                                            data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-borderless">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col">Photo</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Last Active</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registered_students as $registered_student)
                                    <tr>
                                        <th scope="row" class="text-center">
                                            <a href="#">
                                                <img src="/assets/admin/img/icons/avatar-male.svg"
                                                    style="width:40px; height:40px" alt="">
                                            </a>
                                        </th>
                                        <td>{{ $registered_student->student->first_name . ' ' . $registered_student->student->last_name }}
                                        </td>
                                        <td class="text-center">{{ $registered_student->student->username }}</td>
                                        <td class="text-center">{{ $registered_student->student->email }}</td>
                                        <td class="text-secondary text-center">5 minutes ago</td>
                                        <td style="vertical-align: middle">
                                            <a href="#" class="btn btn-warning btn-sm text-white my-1"
                                                title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                            <button type="button" class="btn btn-danger btn-sm my-1" title="Delete"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteStudentModal{{ $registered_student->id }}">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>

                                            <div class="modal fade"
                                                id="deleteStudentModal{{ $registered_student->id }}" tabindex="-1"
                                                aria-labelledby="deleteStudentModal{{ $registered_student->id }}Label"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5"
                                                                id="deleteStudentModal{{ $registered_student->id }}Label">
                                                                Are
                                                                You Sure ?
                                                            </h1>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body lh-lg">
                                                            Are you sure you want to delete student with username
                                                            <b>{{ $registered_student->student->username }}</b>?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <form
                                                                action="/admin/course/{{ $course->slug }}/registered-student/delete"
                                                                method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="hidden" name="username"
                                                                    value="{{ $registered_student->student->username }}">
                                                                <button type="submit"
                                                                    class="btn btn-danger">Delete</button>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <p class="py-2 my-2 text-center">There is no students in this class</p>
                                        </td>
                                    </tr>
                                @endforelse


                            </tbody>
                        </table>

                    </div>

                </div>

            </div>
            <div class="col-md-4">
                <div class="row">
                    <div class="col-sm-6 col-md-12">
                        <x-admin.course.card-course-detail :course="$course" :num_modules="$num_modules"
                            :num_tasks="$num_tasks"></x-admin.course.card-course-detail>
                    </div>

                    <div class="col-sm-6 col-md-12">
                        <x-admin.course.card-latest-student-access
                            :latest_student_accesses="$latest_student_accesses"></x-admin.course.card-latest-student-access>

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Students Statistic <span>| by Gender</span></h5>

                                <x-admin.doughnut-chart-students-by-gender></x-admin.doughnut-chart-students-by-gender>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </section>



</x-admin.layout>

@error('title')
    <script>
        const alertModal = new bootstrap.Modal(document.getElementById('newEntryModal'), {
            keyboard: false
        })

        alertModal.show();
    </script>
@enderror
