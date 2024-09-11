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
        <span>{{ $content_entry->title }}</span>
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
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped">
                            <tbody class="table-border-bottom-0">
                                <tr>
                                    <td>
                                        <strong>Submission Status</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-danger me-1">No Attempt</span>
                                    </td>

                                </tr>
                                <tr>
                                    <td>
                                        <strong>Score</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-danger me-1">Not Scored</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Submission Time</strong>
                                    </td>
                                    <td>-</td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Deadline</strong>
                                    </td>
                                    <td>23 November 2024, 03:30</td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Time Remaining</strong>
                                    </td>
                                    <td>23 minutes remaining</td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Submission Description</strong>
                                    </td>
                                    <td class="text-wrap">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, laudantium
                                        perspiciatis. Consectetur incidunt natus perferendis possimus ipsum non
                                        cupiditate
                                        eius itaque blanditiis? Beatae, vel ratione. Sint officiis temporibus possimus
                                        rem.
                                        Perspiciatis quas exercitationem autem eum quibusdam suscipit iste, fuga nisi
                                        cupiditate adipisci, odio cumque? Id dignissimos recusandae quae consectetur
                                        expedita.
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                        <div class="text-center">
                            <button class="btn btn-primary mt-3 mb-4">Add submission</button>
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
