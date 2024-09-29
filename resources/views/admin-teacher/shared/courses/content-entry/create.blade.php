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
                <li class="breadcrumb-item active">New Content</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form id="form" enctype="multipart/form-data">

                            @csrf

                            <h5 class="card-title">New Content</h5>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="title" name="title" placeholder="Title" required>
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
                                        name="description" style="height: 200px;"></textarea>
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
                                        name="enable_submission">
                                    <label class="form-check-label" for="enable_submission">
                                        Enable Submission
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="datetime-local"
                                        class="form-control @error('deadline') is-invalid @enderror" id="deadline"
                                        name="deadline" placeholder="Deadline" disabled
                                        min={{ now()->format('Y-m-d\TH:i') }} value={{ now()->format('Y-m-d\TH:i') }}>
                                    <label for="deadline">Deadline</label>
                                    @error('deadline')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <input type="hidden" name="files" id="files">
                        </form>

                        <h5 class="card-title">Attachment</h5>

                        <form
                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/upload-file"
                            method="post" enctype="multipart/form-data" id="file-upload"
                            class="dropzone border border-1">
                            @csrf

                            <div id="dropzone-message" class="text-center text-primary"
                                style="display: none; pointer-events: none">
                                <p>Drop your files here or click to upload</p>
                            </div>
                        </form>

                        <div class="mt-4">
                            <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}"
                                type="button" class="btn btn-outline-secondary" title="Back">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <button type="button" class="btn btn-primary" id="btn-submit"
                                title="Submit">Submit</button>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-4">
                <div class="row">
                    <div class="col-sm-6 col-md-12">
                        <x-admin-teacher.shared.courses.card-course-detail :course="$course" :num_modules="$num_modules"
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

    initializeDropzone("#file-upload", function() {
        let dropzoneMessage = document.getElementById('dropzone-message'); // Referensi elemen pesan

        this.on("addedfile", function() {
            dropzoneMessage.style.display = "block";
            $("#btn-submit").prop('disabled', true);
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
    $('#form').on('submit', function(e) {
        e.preventDefault();
        $('#files').val(JSON.stringify(uploadedFiles));
        submitForm();
    });

    function submitForm() {

        let formData = $("#form").serialize();

        $.ajax({
            type: "POST",
            url: "/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/store",
            data: formData,
            success: function(response) {
                window.location.replace(
                    '/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}'
                )

            },
            error: function(xhr, status, error) {
                console.error("Error: " + error);
            },
        });
    };
</script>
