<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/courses">Courses</a></li>
                <li class="breadcrumb-item"><a
                        href="/{{ Auth::user()->role }}/courses">{{ $student_class->class_name }}</a></li>
                <li class="breadcrumb-item"><a
                        href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
                        {{ $course->title }}
                    </a>
                </li>
                <li class="breadcrumb-item"><a
                        href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">{{ $course_entry->title }}</a>
                </li>
                <li class="breadcrumb-item">
                    <a
                        href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/show/{{ $content_entry->slug }}">
                        {{ $content_entry->title }}
                    </a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form
                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/update/{{ $content_entry->slug }}"
                            method="post" id="form" enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <h5 class="card-title">Edit Content</h5>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="title" name="title" placeholder="Title"
                                        value="{{ old('title', $content_entry->title) }}" required>
                                    <label for="title">Title</label>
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
                                        name="description" style="height: 200px;">{{ old('title', $content_entry->description) }}</textarea>
                                    <label for="description">Description</label>
                                    @error('description')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                            <h5 class="card-title">Submission</h5>


                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_submission"
                                        name="enable_submission" {{ $content_entry->deadline ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_submission">
                                        Enable Submission
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="datetime-local"
                                        class="form-control @error('deadline') is-invalid @enderror" id="deadline"
                                        name="deadline" placeholder="Deadline"
                                        {{ $content_entry->enable_submission ? '' : 'disabled' }}
                                        min={{ now()->format('Y-m-d\TH:i') }}
                                        value={{ \Carbon\Carbon::parse($content_entry->deadline)->format('Y-m-d\TH:i') }}>
                                    <label for="deadline">Deadline</label>
                                    @error('deadline')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </form>

                        <h5 class="card-title">Attachment</h5>
                        <button class="btn btn-outline-secondary btn-sm mb-3" data-bs-toggle="modal"
                            data-bs-target="#addAttachmentModal">
                            <i class="bi bi-plus-lg"></i>&ensp;Add Attachment
                        </button>

                        <!-- Modal -->
                        <div class="modal modal-lg fade" id="addAttachmentModal" tabindex="-1"
                            aria-labelledby="addAttachmentModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="addAttachmentModalLabel">Add Attachment</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form
                                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/upload-file"
                                            method="post" enctype="multipart/form-data" id="file-upload"
                                            class="dropzone border border-0">
                                            @csrf

                                            <div id="dropzone-message" class="text-center text-primary"
                                                style="display: none; pointer-events: none">
                                                <p>Drop your files here or click to upload</p>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <form
                                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/upload-file/{{ $content_entry->slug }}"
                                            method="post" id="upload-form">
                                            @csrf
                                            <input type="hidden" name="uploaded_files" id="uploaded_files">
                                            <button type="submit" id="btn-upload"
                                                class="btn btn-primary">Upload</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @foreach ($content_entry->contentEntryFile as $content_entry_file)
                            @if ($content_entry_file->file_ext)
                                <a href="#" data-bs-toggle="modal"
                                    data-bs-target="#filePreview{{ $content_entry_file->id }}Modal">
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

                                <div class="modal modal-xl fade" id="filePreview{{ $content_entry_file->id }}Modal"
                                    tabindex="-1"
                                    aria-labelledby="filePreview{{ $content_entry_file->id }}ModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5"
                                                    id="filePreview{{ $content_entry_file->id }}ModalLabel">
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
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteFile{{ $content_entry_file->id }}Modal">Delete</button>
                                                <a href="{{ asset(env('STORAGE_PATH') . '/course/content-entry/' . $content_entry_file->filename) }}"
                                                    class="btn btn-primary"
                                                    download="{{ $content_entry_file->file_display_name }}">Download
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="deleteFile{{ $content_entry_file->id }}Modal"
                                    tabindex="-1"
                                    aria-labelledby="deleteFile{{ $content_entry_file->id }}ModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5"
                                                    id="deleteFile{{ $content_entry_file->id }}ModalLabel">
                                                    Are You Sure ?
                                                </h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete file
                                                <b>{{ $content_entry_file->file_display_name }}</b> ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>


                                                <form
                                                    action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/delete-file/{{ $content_entry->slug }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="deleted_file" id="deleted_file"
                                                        value="{{ $content_entry_file->filename }}">
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <div class="mt-4">
                            <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/show/{{ $content_entry->slug }}"
                                type="button" class="btn btn-outline-secondary" title="Back">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <button type="button" class="btn btn-primary" id="btn-submit" title="Submit">
                                Save Changes
                            </button>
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

                                <x-admin-teacher.shared.doughnut-chart :id="'studentStatisticByGender'"
                                    :data="$chart_data_students_by_gender"></x-admin-teacher.shared.doughnut-chart>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>



</x-admin-teacher.shared.layout>

<script>
    let form = document.getElementById('form');

    let deadlineEl = document.getElementById('deadline');
    document.getElementById('enable_submission').addEventListener('change', () => {
        if (event.currentTarget.checked) {
            deadlineEl.disabled = false;
        } else {
            deadlineEl.disabled = true;

        }
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let uploadedFiles = [];
    let deletedFiles = [];

    initializeDropzone("#file-upload", function() {
        let dropzoneMessage = document.getElementById('dropzone-message'); // Referensi elemen pesan

        this.on("addedfile", function() {
            dropzoneMessage.style.display = "block";
            $("#btn-submit").prop('disabled', true);
            $("#btn-upload").prop('disabled', true);
        });

        this.on("removedfile", function() {
            if (this.files.length === 0) { // Tampilkan pesan jika tidak ada file
                dropzoneMessage.style.display = "none";
            }
        });

        this.on("success", function(file, response) {
            file.upload.filename = response.filename;
            uploadedFiles.push({
                "filename": response.filename,
                "file_display_name": response.file_display_name,
            });
            $("#btn-submit").prop('disabled', false);
            $("#btn-upload").prop('disabled', false);
        });

        this.on("removedfile", function(file) {
            $.ajax({
                type: 'POST',
                url: '/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/remove-file',
                data: {
                    filename: file.upload.filename
                },
                success: function(data) {
                    console.log("File dihapus: " + data.message);
                    uploadedFiles = uploadedFiles.filter(f => f !== file.upload
                        .filename);
                },
                error: function(e) {
                    console.log("Gagal menghapus file: " + e.responseJSON.message);
                }
            });
        });
    });

    $('#btn-submit').on("click", function(e) {
        $('#form').submit();
    });

    $('#upload-form').on('submit', function(e) {
        $('#uploaded_files').val(JSON.stringify(uploadedFiles));
    });
</script>
