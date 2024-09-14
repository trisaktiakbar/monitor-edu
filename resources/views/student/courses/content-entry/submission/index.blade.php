<x-student.layout>
    <h5 class="fw-bold py-3 mb-3">
        <a href="/student" class="text-muted fw-light">Dashboard /</a>
        <a href="/student/courses" class="text-muted fw-light">Courses /</a>
        <a href="/student/courses/show/{{ $course->slug }}" class="text-muted fw-light">
            {{ $course->title }} /
        </a>

        <a href="/student/courses/show/{{ $course->slug }}" class="text-muted fw-light">
            {{ $course_entry->title }} /
        </a>
        <a href="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/show/{{ $content_entry->slug }}"
            class="text-muted fw-light">
            {{ $content_entry->title }} /
        </a>
        <span>Add Submission</span>
    </h5>

    <div class="row">
        <div class="col-lg-8 mb-4">

            <div class="card">
                <div class="d-flex align-items-end">
                    <div class="card-body">
                        <h4 class="card-title text-primary mb-4">{{ $content_entry->title }}</h4>

                        <p class="mb-4">
                            {{ $content_entry->description }}
                        </p>

                        @foreach ($content_entry->contentEntryFile as $content_entry_file)
                            <a href="#" data-bs-toggle="modal"
                                data-bs-target="#previewFile{{ $content_entry_file->id }}Modal">
                                @if ($content_entry_file->file_ext === 'pdf')
                                    <div class="d-flex">
                                        <i class="bx bx-file text-danger"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @elseif ($content_entry_file->file_ext === 'doc' || $content_entry_file->file_ext === 'docx')
                                    <div class="d-flex">
                                        <i class="bx bx-file text-primary"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @elseif (
                                    $content_entry_file->file_ext === 'jpg' ||
                                        $content_entry_file->file_ext === 'jpeg' ||
                                        $content_entry_file->file_ext === 'png')
                                    <div class="d-flex">
                                        <i class="bx bx-image-alt text-primary"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @elseif(
                                    $content_entry_file->file_ext === 'mp4' ||
                                        $content_entry_file->file_ext === 'mkv' ||
                                        $content_entry_file->file_ext === 'avi' ||
                                        $content_entry_file->file_ext === 'mpg' ||
                                        $content_entry_file->file_ext === 'mpeg')
                                    <div class="d-flex">
                                        <i class="bx bx-slideshow text-primary"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @elseif ($content_entry_file->file_ext === 'ppt' || $content_entry_file->file_ext === 'pptx')
                                    <div class="d-flex">
                                        <i class="bx bx-area text-warning"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @elseif ($content_entry_file->file_ext === 'xls' || $content_entry_file->file_ext === 'xlsx')
                                    <div class="d-flex">
                                        <i class="bx bx-border-all text-success"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @else
                                    <div class="d-flex">
                                        <i class="bx bx-file-blank text-secondary"></i>
                                        <p class="ms-1">
                                            {{ $content_entry_file->file_display_name }}
                                        </p>
                                    </div>
                                @endif
                            </a>

                            <div class="modal fade" id="previewFile{{ $content_entry_file->id }}Modal" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="previewFile{{ $content_entry_file->id }}Modal">
                                                {{ $content_entry_file->file_display_name }}
                                            </h5>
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
                                                                <i class="bx bx-file text-primary"></i>
                                                            @elseif ($content_entry_file->file_ext === 'ppt' || $content_entry_file->file_ext === 'pptx')
                                                                <i class="bx bx-area text-warning"></i>
                                                            @elseif ($content_entry_file->file_ext === 'xls' || $content_entry_file->file_ext === 'xlsx')
                                                                <i class="bx bx-border-all text-success"></i>
                                                            @else
                                                                <i class="bx bx-file-blank text-secondary"></i>
                                                            @endif
                                                        </h2>
                                                        <p class="m-0 p-0">
                                                            {{ $content_entry_file->file_display_name }}</p>
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">
                                                Close
                                            </button>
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
            </div>

            <div class="divider text-start-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-star"></i>
                </div>
            </div>

            @if ($content_entry->enable_submission)
                <h5 class="mt-4">Student Submission</h5>

                <div class="card">
                    <div class="card-body">
                        <form id="form"
                            action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/store"
                            method="post">
                            @csrf

                            <input type="hidden" name="files" id="files">

                            <div class="mb-3">
                                <label for="submission_description" class="form-label">Submission Description</label>
                                <textarea class="form-control" name="submission_description" id="submission_description" rows="3"></textarea>
                            </div>

                        </form>

                        <div>
                            <label for="submission_description" class="form-label">
                                Submission File
                            </label>
                            <form
                                action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/upload-file"
                                method="post" enctype="multipart/form-data" id="file-upload"
                                class="dropzone border border-1">
                                @csrf

                                <div id="dropzone-message" class="text-center text-primary"
                                    style="display: none; pointer-events: none">
                                    <p>Drop your files here or click to upload</p>
                                </div>
                            </form>
                        </div>

                        <div class="text-center">
                            <button id="btn-submit" class="btn btn-primary mt-3 mb-4">Add submission</button>
                        </div>
                    </div>


                </div>
            @endif



        </div>
        <div class="col-lg-4">

            <x-student.card-course-detail :course="$course"></x-student.card-course-detail>

            <div class="divider text-end-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-group"></i>
                </div>
            </div>
        </div>


    </div>



</x-student.layout>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let uploadedFiles = [];

    initializeDropzone("#file-upload", function() {
        let dropzoneMessage = document.getElementById('dropzone-message');

        this.on("addedfile", function() {
            dropzoneMessage.style.display = "block";
            $("#btn-submit").prop('disabled', true);
        });

        this.on("removedfile", function() {
            if (this.files.length === 0) {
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
        });

        this.on("removedfile", function(file) {
            $.ajax({
                type: 'POST',
                url: '/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/remove-file',
                data: {
                    filename: file.upload.filename
                },
                success: function(data) {
                    console.log("File dihapus: " + data.message);
                    uploadedFiles = uploadedFiles.filter(f => f !== file.upload.filename);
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

    $('#form').on('submit', function(e) {
        $('#files').val(JSON.stringify(uploadedFiles));
    });
</script>
