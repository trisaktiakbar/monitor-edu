<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>{{ $content_entry->title }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/courses">Courses</a></li>
                <li class="breadcrumb-item"><a href="/admin/courses">{{ $student_class->class_name }}</a></li>
                <li class="breadcrumb-item">
                    <a href="/admin/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
                        {{ $course->title }}
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="/admin/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
                        {{ $course_entry->title }}
                    </a>
                </li>

                <li class="breadcrumb-item active">{{ $content_entry->title }}</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <div class="d-flex justify-content-between">
                                <div class="lh-lg">
                                    {{ $content_entry->title }}
                                </div>
                                <div class="text-nowrap mt-2">
                                    <a href="/admin/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/edit/{{ $content_entry->slug }}"
                                        class="btn btn-warning text-white btn-sm" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button type="button" data-bs-toggle="modal"
                                        data-bs-target="#deleteContentEntryModal" class="btn btn-danger btn-sm"
                                        title="Delete">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </div>
                            </div>
                        </h5>

                        <div class="modal fade" id="deleteContentEntryModal" tabindex="-1"
                            aria-labelledby="deleteContentEntryModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="deleteContentEntryModalLabel">
                                            Are You Sure ?
                                        </h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body lh-lg text-wrap">
                                        Are you sure you want to delete
                                        <b>{{ $content_entry->title }}</b> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <form
                                            action="/admin/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/delete/{{ $content_entry->slug }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="lh-lg mb-4">{{ $content_entry->description }}</p>

                        @foreach ($content_entry->contentEntryFile as $content_entry_file)
                            <a href="#" data-bs-toggle="modal"
                                data-bs-target="#fileContentEntryPreview{{ $content_entry_file->id }}Modal">
                                <div class="d-flex align-items-center gap-2 py-2 mb-1">
                                    <h2 class="mb-0">
                                        @if ($content_entry_file->file_ext === 'pdf')
                                            <i class="text-danger bi bi-file-pdf"></i>
                                        @elseif ($content_entry_file->file_ext === 'ppt' || $content_entry_file->file_ext === 'pptx')
                                            <i class="text-warning bi bi-file-ppt"></i>
                                        @elseif ($content_entry_file->file_ext === 'xls' || $content_entry_file->file_ext === 'xlsx')
                                            <i class="text-success bi bi-file-ruled"></i>
                                        @elseif (
                                            $content_entry_file->file_ext === 'mp4' ||
                                                $content_entry_file->file_ext === 'mkv' ||
                                                $content_entry_file->file_ext === 'avi' ||
                                                $content_entry_file->file_ext === 'mpg' ||
                                                $content_entry_file->file_ext === 'mpeg')
                                            <i class="text-secondary bi bi-file-play"></i>
                                        @elseif ($content_entry_file->file_ext === 'doc' || $content_entry_file->file_ext === 'docx')
                                            <i class="text-primary bi bi-file-word"></i>
                                        @elseif (
                                            $content_entry_file->file_ext === 'jpg' ||
                                                $content_entry_file->file_ext === 'jpeg' ||
                                                $content_entry_file->file_ext === 'png')
                                            <i class="text-warning bi bi-file-richtext"></i>
                                        @else
                                            <i class="text-info bi bi-file-medical"></i>
                                        @endif
                                    </h2>

                                    <p class="m-0 p-0">{{ $content_entry_file->file_display_name }}</p>
                                </div>
                            </a>

                            <div class="modal modal-xl fade"
                                id="fileContentEntryPreview{{ $content_entry_file->id }}Modal" tabindex="-1"
                                aria-labelledby="fileContentEntryPreview{{ $content_entry_file->id }}ModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5"
                                                id="fileContentEntryPreview{{ $content_entry_file->id }}ModalLabel">
                                                {{ $content_entry_file->file_display_name }}
                                            </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            @if ($content_entry_file->file_ext === 'pdf')
                                                <embed
                                                    src="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}"
                                                    type="application/pdf" class="w-100" style="height: 60vh">
                                            @elseif (
                                                $content_entry_file->file_ext === 'jpg' ||
                                                    $content_entry_file->file_ext === 'jpeg' ||
                                                    $content_entry_file->file_ext === 'png')
                                                <img src="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}"
                                                    alt="" style="height: 60vh">
                                            @elseif (
                                                $content_entry_file->file_ext === 'mp4' ||
                                                    $content_entry_file->file_ext === 'mkv' ||
                                                    $content_entry_file->file_ext === 'avi' ||
                                                    $content_entry_file->file_ext === 'mpg' ||
                                                    $content_entry_file->file_ext === 'mpeg')
                                                <video controls style="height: 60vh">
                                                    <source
                                                        src="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}">
                                                    Your browser does not support to play video.
                                                </video>
                                            @else
                                                <a href="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}"
                                                    download="{{ $content_entry_file->file_display_name }}">
                                                    <div class="d-flex align-items-center gap-2 py-2 mb-1">
                                                        <h2 class="mb-0">
                                                            @if ($content_entry_file->file_ext === 'doc' || $content_entry_file->file_ext === 'docx')
                                                                <i class="text-primary bi bi-file-word"></i>
                                                            @elseif ($content_entry_file->file_ext === 'ppt' || $content_entry_file->file_ext === 'pptx')
                                                                <i class="text-warning bi bi-file-ppt"></i>
                                                            @elseif ($content_entry_file->file_ext === 'xls' || $content_entry_file->file_ext === 'xlsx')
                                                                <i class="text-success bi bi-file-ruled"></i>
                                                            @else
                                                                <i class="text-info bi bi-file-medical"></i>
                                                            @endif
                                                        </h2>
                                                        <p class="m-0 p-0">
                                                            {{ $content_entry_file->file_display_name }}</p>
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <a href="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}"
                                                class="btn btn-primary"
                                                download="{{ $content_entry_file->file_display_name }}">Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach


                    </div>

                </div>


                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <div class="lh-lg">
                                Students Submission
                            </div>
                        </h5>
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th scope="row">Submitted By</th>
                                    <td>{{ $student_submission->student->first_name . ' ' . $student_submission->student->last_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Submission Status</th>
                                    <td>
                                        @if (isset($student_submission->last_updated))
                                            @if (Carbon\Carbon::parse($content_entry->deadline)->diff(Carbon\Carbon::parse($student_submission->last_updated))->invert)
                                                <span>
                                                    The assignment was submitted
                                                    {{ Carbon\Carbon::parse($content_entry->deadline)->diff(Carbon\Carbon::parse($student_submission->last_updated)) }}
                                                    early
                                                </span>
                                            @else
                                                <span class="text-danger">
                                                    The assignment was submitted
                                                    {{ Carbon\Carbon::parse($content_entry->deadline)->diff(Carbon\Carbon::parse($student_submission->last_updated)) }}
                                                    late
                                                </span>
                                            @endif
                                        @else
                                            @if (Carbon\Carbon::parse($content_entry->deadline)->diff()->invert)
                                                <span>
                                                    {{ Carbon\Carbon::parse($content_entry->deadline)->diff() }}
                                                    remaining
                                                </span>
                                            @else
                                                <span class="text-danger">
                                                    {{ Carbon\Carbon::parse($content_entry->deadline)->diff() }}
                                                    late
                                                </span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Score</th>
                                    <td>
                                        @if ($student_submission->score)
                                            <b class="text-primary">{{ $student_submission->score }}</b>
                                        @else
                                            <span class="badge rounded-pill bg-danger bg-opacity-25 text-danger">
                                                Not Scored
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Submission Time</th>
                                    <td>
                                        @if (isset($student_submission->submission_time))
                                            {{ Carbon\Carbon::parse($student_submission->submission_time)->format('d F Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Last Updated</th>
                                    <td>
                                        @if (isset($student_submission->last_updated))
                                            {{ Carbon\Carbon::parse($student_submission->last_updated)->format('d F Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Deadline</th>
                                    <td>{{ Carbon\Carbon::parse($content_entry->deadline)->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">File Submissions</th>
                                    <td>
                                        @foreach ($student_submission->studentSubmissionFile as $student_submission_file)
                                            <a href="#" data-bs-toggle="modal"
                                                data-bs-target="#fileStudentSubmissionPreview{{ $student_submission_file->id }}Modal">
                                                <div class="d-flex align-items-center gap-2 py-1 mb-1">
                                                    <h4 class="mb-0">
                                                        @if ($student_submission_file->file_ext === 'pdf')
                                                            <i class="text-danger bi bi-file-pdf"></i>
                                                        @elseif ($student_submission_file->file_ext === 'ppt' || $student_submission_file->file_ext === 'pptx')
                                                            <i class="text-warning bi bi-file-ppt"></i>
                                                        @elseif ($student_submission_file->file_ext === 'xls' || $student_submission_file->file_ext === 'xlsx')
                                                            <i class="text-success bi bi-file-ruled"></i>
                                                        @elseif (
                                                            $student_submission_file->file_ext === 'mp4' ||
                                                                $student_submission_file->file_ext === 'mkv' ||
                                                                $student_submission_file->file_ext === 'avi' ||
                                                                $student_submission_file->file_ext === 'mpg' ||
                                                                $student_submission_file->file_ext === 'mpeg')
                                                            <i class="text-secondary bi bi-file-play"></i>
                                                        @elseif ($student_submission_file->file_ext === 'doc' || $student_submission_file->file_ext === 'docx')
                                                            <i class="text-primary bi bi-file-word"></i>
                                                        @elseif (
                                                            $student_submission_file->file_ext === 'jpg' ||
                                                                $student_submission_file->file_ext === 'jpeg' ||
                                                                $student_submission_file->file_ext === 'png')
                                                            <i class="text-warning bi bi-file-richtext"></i>
                                                        @else
                                                            <i class="text-info bi bi-file-medical"></i>
                                                        @endif
                                                    </h4>

                                                    <p class="m-0 p-0">
                                                        {{ $student_submission_file->file_display_name }}</p>
                                                </div>
                                            </a>

                                            <div class="modal modal-xl fade"
                                                id="fileStudentSubmissionPreview{{ $student_submission_file->id }}Modal"
                                                tabindex="-1"
                                                aria-labelledby="fileStudentSubmissionPreview{{ $student_submission_file->id }}ModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5"
                                                                id="fileStudentSubmissionPreview{{ $student_submission_file->id }}ModalLabel">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </h1>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            @if ($student_submission_file->file_ext === 'pdf')
                                                                <embed
                                                                    src="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}"
                                                                    type="application/pdf" class="w-100"
                                                                    style="height: 60vh">
                                                            @elseif (
                                                                $student_submission_file->file_ext === 'jpg' ||
                                                                    $student_submission_file->file_ext === 'jpeg' ||
                                                                    $student_submission_file->file_ext === 'png')
                                                                <img src="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}"
                                                                    alt="" style="height: 60vh">
                                                            @elseif (
                                                                $student_submission_file->file_ext === 'mp4' ||
                                                                    $student_submission_file->file_ext === 'mkv' ||
                                                                    $student_submission_file->file_ext === 'avi' ||
                                                                    $student_submission_file->file_ext === 'mpg' ||
                                                                    $student_submission_file->file_ext === 'mpeg')
                                                                <video controls style="height: 60vh">
                                                                    <source
                                                                        src="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}">
                                                                    Your browser does not support to play video.
                                                                </video>
                                                            @else
                                                                <a href="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}"
                                                                    download="{{ $student_submission_file->file_display_name }}">
                                                                    <div
                                                                        class="d-flex align-items-center gap-2 py-2 mb-1">
                                                                        <h2 class="mb-0">
                                                                            @if ($student_submission_file->file_ext === 'doc' || $student_submission_file->file_ext === 'docx')
                                                                                <i
                                                                                    class="text-primary bi bi-file-word"></i>
                                                                            @elseif ($student_submission_file->file_ext === 'ppt' || $student_submission_file->file_ext === 'pptx')
                                                                                <i
                                                                                    class="text-warning bi bi-file-ppt"></i>
                                                                            @elseif ($student_submission_file->file_ext === 'xls' || $student_submission_file->file_ext === 'xlsx')
                                                                                <i
                                                                                    class="text-success bi bi-file-ruled"></i>
                                                                            @else
                                                                                <i
                                                                                    class="text-info bi bi-file-medical"></i>
                                                                            @endif
                                                                        </h2>
                                                                        <p class="m-0 p-0">
                                                                            {{ $student_submission_file->file_display_name }}
                                                                        </p>
                                                                    </div>
                                                                </a>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <a href="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}"
                                                                class="btn btn-primary"
                                                                download="{{ $student_submission_file->file_display_name }}">Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="text-center">
                            <button class="btn btn-primary my-3" data-bs-toggle="modal"
                                data-bs-target="#modalScoreTask">
                                Score Task
                            </button>
                        </div>
                        <div class="modal fade" id="modalScoreTask" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Score Task</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form
                                        action="/admin/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/submission/score-task/{{ $student->username }}"
                                        method="post">
                                        @csrf
                                        @method('POST')
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="number" min="0" max="100"
                                                    class="form-control" id="score" name="score"
                                                    placeholder="0 - 100">
                                                <label for="score">Score</label>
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
                    </div>
                </div>

            </div>
            <div class="col-md-4">
                <div class="row">
                    <div class="col-sm-6 col-md-12">
                        <x-admin-teacher.shared.courses.card-course-detail :course="$content_entry->courseEntry->course" :num_modules="$num_modules"
                            :num_tasks="$num_tasks"></x-admin-teacher.shared.courses.card-course-detail>
                    </div>

                    <div class="col-sm-6 col-md-12">
                        <x-admin-teacher.shared.courses.card-latest-student-access
                            :latest_student_accesses="$latest_student_accesses"></x-admin-teacher.shared.courses.card-latest-student-access>

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Students Statistics <span>| by Gender</span></h5>

                                <x-admin-teacher.shared.doughnut-chart
                                    :id="'studentStatisticByGender'"></x-admin-teacher.shared.doughnut-chart>

                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <div class="modal fade" id="newEntryModal" tabindex="-1" aria-labelledby="newEntryModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="newEntryModalLabel">New Entry</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="/admin/course/{{ $student_class->slug }}/{{ $course->slug }}/store"
                            method="post">
                            @csrf

                            <div class="modal-body">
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

    </section>



</x-admin-teacher.shared.layout>

@error('title')
    <script>
        const alertModal = new bootstrap.Modal(document.getElementById('newEntryModal'), {
            keyboard: false
        })

        alertModal.show();
    </script>
@enderror
