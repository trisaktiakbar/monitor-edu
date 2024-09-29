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


            @if ($content_entry->enable_submission)
                <div class="divider text-start-center mb-3">
                    <div class="divider-text">
                        <i class="bx bx-star"></i>
                    </div>
                </div>

                <h5 class="mt-4">Student Submission</h5>

                <div class="card overflow-hidden">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped">
                            <tbody class="">
                                <tr>
                                    <td>
                                        <strong>Submission Status</strong>
                                    </td>
                                    <td>
                                        @if (isset($student_submission->submission_status))
                                            <span class="badge bg-label-success me-1">
                                                {{ $student_submission->submission_status }}
                                            </span>
                                        @else
                                            <span class="badge bg-label-danger me-1">
                                                Not Submitted
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                                <tr>
                                    <td>
                                        <strong>Score</strong>
                                    </td>
                                    <td>
                                        @if (isset($student_submission->score))
                                            {{ $student_submission->score }}
                                        @else
                                            <span class="badge bg-label-danger me-1">Not Scored</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Submission Time</strong>
                                    </td>
                                    <td>
                                        @if (isset($student_submission->submission_time))
                                            {{ Carbon\Carbon::parse($student_submission->submission_time)->format('d F Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Last Updated</strong>
                                    </td>
                                    <td>
                                        @if (isset($student_submission->last_updated))
                                            {{ Carbon\Carbon::parse($student_submission->last_updated)->format('d F Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Deadline</strong>
                                    </td>
                                    <td>{{ Carbon\Carbon::parse($content_entry->deadline)->format('d F Y H:i') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Time Remaining</strong>
                                    </td>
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
                                    <td>
                                        <strong>File Submissions</strong>
                                    </td>
                                    <td>
                                        @if (isset($student_submission->studentSubmissionFile) && $student_submission->studentSubmissionFile->count())
                                            @foreach ($student_submission->studentSubmissionFile as $student_submission_file)
                                                @if ($loop->first)
                                                    <div class="pt-3"></div>
                                                @endif

                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#previewFile{{ $student_submission_file->id }}Modal">
                                                    @if ($student_submission_file->file_ext === 'pdf')
                                                        <div class="d-flex">
                                                            <i class="bx bx-file text-danger"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @elseif ($student_submission_file->file_ext === 'doc' || $student_submission_file->file_ext === 'docx')
                                                        <div class="d-flex">
                                                            <i class="bx bx-file text-primary"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @elseif (
                                                        $student_submission_file->file_ext === 'jpg' ||
                                                            $student_submission_file->file_ext === 'jpeg' ||
                                                            $student_submission_file->file_ext === 'png')
                                                        <div class="d-flex">
                                                            <i class="bx bx-image-alt text-primary"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @elseif(
                                                        $student_submission_file->file_ext === 'mp4' ||
                                                            $student_submission_file->file_ext === 'mkv' ||
                                                            $student_submission_file->file_ext === 'avi' ||
                                                            $student_submission_file->file_ext === 'mpg' ||
                                                            $student_submission_file->file_ext === 'mpeg')
                                                        <div class="d-flex">
                                                            <i class="bx bx-slideshow text-primary"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @elseif ($student_submission_file->file_ext === 'ppt' || $student_submission_file->file_ext === 'pptx')
                                                        <div class="d-flex">
                                                            <i class="bx bx-area text-warning"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @elseif ($student_submission_file->file_ext === 'xls' || $student_submission_file->file_ext === 'xlsx')
                                                        <div class="d-flex">
                                                            <i class="bx bx-border-all text-success"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @else
                                                        <div class="d-flex">
                                                            <i class="bx bx-file-blank text-secondary"></i>
                                                            <p class="ms-1">
                                                                {{ $student_submission_file->file_display_name }}
                                                            </p>
                                                        </div>
                                                    @endif
                                                </a>

                                                <div class="modal fade"
                                                    id="previewFile{{ $student_submission_file->id }}Modal"
                                                    tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-xl"
                                                        role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="previewFile{{ $student_submission_file->id }}Modal">
                                                                    {{ $student_submission_file->file_display_name }}
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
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
                                                                                        class="bx bx-file text-primary"></i>
                                                                                @elseif($student_submission_file->file_ext === 'ppt' || $student_submission_file->file_ext === 'pptx')
                                                                                    <i
                                                                                        class="bx bx-area text-warning"></i>
                                                                                @elseif($student_submission_file->file_ext === 'xls' || $student_submission_file->file_ext === 'xlsx')
                                                                                    <i
                                                                                        class="bx bx-border-all text-success"></i>
                                                                                @else
                                                                                    <i
                                                                                        class="bx bx-file-blank text-secondary"></i>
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
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    Close
                                                                </button>
                                                                <a href="{{ asset(env('STORAGE_PATH') . '/course/student-submission/' . $student_submission_file->filename) }}"
                                                                    class="btn btn-primary"
                                                                    download="{{ $student_submission_file->file_display_name }}">Download
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            -
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Submission Description</strong>
                                    </td>
                                    <td class="text-wrap">
                                        @if (isset($student_submission->submission_description))
                                            {{ $student_submission->submission_description }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <td>
                                    <strong>Submission Feedback</strong>
                                </td>
                                <td>
                                    @if (isset($student_submission->submission_feedback))
                                        {{ $student_submission->submission_feedback }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tbody>
                        </table>
                        <div class="text-center my-3">
                            @if (!$student_submission)
                                <a href="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/add-submission"
                                    class="btn btn-primary mt-3 mb-4">Add submission</a>
                            @else
                                <a href="javascript:void(0)" class="btn btn-outline-primary mt-3 mb-4"
                                    data-bs-toggle="modal" data-bs-target="#removeSubmissionModal">Remove
                                    submission</a>

                                <!-- Modal -->
                                <div class="modal fade" id="removeSubmissionModal" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="removeSubmissionModalTitle">Are you sure ?
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-wrap text-start">
                                                Are you sure you want to delete your submission ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    data-bs-dismiss="modal">
                                                    Cancel
                                                </button>
                                                <form
                                                    action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/remove-submission"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <a href="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/edit-submission"
                                    class="btn btn-primary mt-3 mb-4">Edit submission</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="divider text-start-center mb-3 mt-4">
                <div class="divider-text">
                    <i class="bx bx-message-dots"></i>
                </div>
            </div>

            <h5 class="mt-4">Discussion</h5>

            <button class="btn btn-primary btn-sm mb-4 mt-1" data-bs-toggle="modal"
                data-bs-target="#modalNewDiscussion">+
                New Discussion</button>

            <div class="modal fade" id="modalNewDiscussion" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalNewDiscussionTitle">New Discussion</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form
                            action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/store"
                            method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col mb-3">
                                        <label for="discussion_subject" class="form-label">Discussion Subject</label>
                                        <input type="text" id="discussion_subject" name="discussion_subject"
                                            class="form-control" placeholder="Discussion Subject" required />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col mb-3">
                                        <label for="discussion_subject" class="form-label">Discussion Text</label>
                                        <textarea type="text" id="discussion_subject" name="discussion_text" class="form-control"
                                            placeholder="Enter your opinion or question ..." rows="5" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @foreach ($content_entry->contentDiscussion as $content_discussion)
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex gap-3 mb-3">
                            <div>
                                @if ($content_discussion->sentBy->photo)
                                    <img src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion->sentBy->photo }}"
                                        class="rounded-circle" width="48" height="48" alt="">
                                @elseif($content_discussion->sentBy->gender === 'male')
                                    <img src="/assets/student/img/avatars/avatar-male.svg" class="rounded-circle"
                                        width="48" height="48" alt="">
                                @else
                                    <img src="/assets/student/img/avatars/avatar-female.svg" class="rounded-circle"
                                        width="48" height="48" alt="">
                                @endif

                            </div>
                            <div>
                                <h5 class="card-title">
                                    {{ $content_discussion->sentBy->first_name . ' ' . $content_discussion->sentBy->last_name }}
                                </h5>
                                <div class="card-subtitle text-muted mb-3 text-capitalize">
                                    {{ $content_discussion->sentBy->role }}
                                </div>
                            </div>
                        </div>
                        <div class="mb-4 cursor-pointer" data-bs-toggle="modal"
                            data-bs-target="#contentDiscussion{{ $content_discussion->id }}Modal">
                            <h5 class="card-title">{{ $content_discussion->discussion_subject }}</h5>
                            <p class="card-text">
                                {!! nl2br(e($content_discussion->discussion_text)) !!}
                            </p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>
                                @if ($content_discussion->contentDiscussionReply->count())
                                    <a href="javascript:void(0)" class="card-link" data-bs-toggle="modal"
                                        data-bs-target="#contentDiscussion{{ $content_discussion->id }}Modal">
                                        {{ $content_discussion->contentDiscussionReply->count() }}
                                        {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                    </a>
                                @endif

                                @if ($content_discussion->sentBy->id === Auth::user()->id)
                                    <a href="javascript:void(0)" class="card-link" data-bs-toggle="modal"
                                        data-bs-target="#deleteContentDiscussion{{ $content_discussion->id }}Modal">
                                        Delete Discussion
                                    </a>
                                @endif

                            </div>
                            <div>
                                <a
                                    class="card-link text-muted">{{ $content_discussion->created_at->diffForHumans() }}</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="contentDiscussion{{ $content_discussion->id }}Modal" tabindex="-1"
                    aria-hidden="true" style="z-index: 1000000">
                    <div class="modal-dialog modal-fullscreen" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalFullTitle">Discussion</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="container">

                                    <div class="card border mb-4 cursor-pointer">
                                        <div class="card-body">
                                            <div class="d-flex gap-3 mb-3">
                                                <div>
                                                    @if ($content_discussion->sentBy->photo)
                                                        <img src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion->sentBy->photo }}"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @elseif($content_discussion->sentBy->gender === 'male')
                                                        <img src="/assets/student/img/avatars/avatar-male.svg"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @else
                                                        <img src="/assets/student/img/avatars/avatar-female.svg"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @endif

                                                </div>
                                                <div>
                                                    <h5 class="card-title">
                                                        {{ $content_discussion->sentBy->first_name . ' ' . $content_discussion->sentBy->last_name }}
                                                    </h5>
                                                    <div class="card-subtitle text-muted mb-3 text-capitalize">
                                                        {{ $content_discussion->sentBy->role }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-4" data-bs-toggle="modal"
                                                data-bs-target="#contentDiscussion{{ $content_discussion->id }}Modal">
                                                <h5 class="card-title">{{ $content_discussion->discussion_subject }}
                                                </h5>
                                                <p class="card-text">
                                                    {{ $content_discussion->discussion_text }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <a href="javascript:void(0)" class="card-link"
                                                        onclick="showModal('deleteContentDiscussion{{ $content_discussion->id }}Modal')">
                                                        Delete Discussion
                                                    </a>
                                                </div>
                                                <div>
                                                    <a
                                                        class="card-link text-muted">{{ $content_discussion->created_at->diffForHumans() }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <h5 class="mt-4">
                                        {{ $content_discussion->contentDiscussionReply->count() }}
                                        {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                    </h5>

                                    @foreach ($content_discussion->contentDiscussionReply as $content_discussion_reply)
                                        <div class="card mb-4 cursor-pointer border">
                                            <div class="card-body">
                                                <div class="d-flex gap-3 mb-3">
                                                    <div>
                                                        @if ($content_discussion_reply->repliedBy->photo)
                                                            <img src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion_reply->repliedBy->photo }}"
                                                                class="rounded-circle" width="48" height="48"
                                                                alt="">
                                                        @elseif($content_discussion_reply->repliedBy->gender === 'male')
                                                            <img src="/assets/student/img/avatars/avatar-male.svg"
                                                                class="rounded-circle" width="48" height="48"
                                                                alt="">
                                                        @else
                                                            <img src="/assets/student/img/avatars/avatar-female.svg"
                                                                class="rounded-circle" width="48" height="48"
                                                                alt="">
                                                        @endif

                                                    </div>
                                                    <div>
                                                        <h5 class="card-title">
                                                            {{ $content_discussion_reply->repliedBy->first_name . ' ' . $content_discussion_reply->repliedBy->last_name }}
                                                        </h5>
                                                        <div class="card-subtitle text-muted mb-3 text-capitalize">
                                                            {{ $content_discussion_reply->repliedBy->role }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-4">
                                                    <p class="card-text">
                                                        {!! nl2br(e($content_discussion_reply->discussion_reply_text)) !!}
                                                    </p>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <div>


                                                        <a href="javascript:void(0)" class="card-link"
                                                            onclick="showModal('deleteContentDiscussionReply{{ $content_discussion_reply->id }}Modal')">
                                                            Delete
                                                        </a>

                                                    </div>
                                                    <div>
                                                        <a
                                                            class="card-link text-muted">{{ $content_discussion->created_at->diffForHumans() }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="card mb-5 border">
                                        <div class="card-body">
                                            <div class="d-flex gap-3 mb-3">
                                                <div>
                                                    @if (Auth::user()->photo)
                                                        <img src="{{ env('STORAGE_PATH') . '/profile/photo/' . Auth::user()->photo }}"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @elseif(Auth::user()->gender === 'male')
                                                        <img src="/assets/student/img/avatars/avatar-male.svg"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @else
                                                        <img src="/assets/student/img/avatars/avatar-female.svg"
                                                            class="rounded-circle" width="48" height="48"
                                                            alt="">
                                                    @endif

                                                </div>
                                                <div>
                                                    <h5 class="card-title">
                                                        {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}
                                                    </h5>
                                                    <div class="card-subtitle text-muted mb-3 text-capitalize">
                                                        {{ Auth::user()->role }}
                                                    </div>
                                                </div>
                                            </div>
                                            <form
                                                action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/reply/{{ $content_discussion->id }}/store"
                                                method="post">
                                                @csrf
                                                <div class="mb-3">
                                                    <textarea class="form-control" id="discussion_reply_text" name="discussion_reply_text" rows="5"
                                                        placeholder="Enter your response ..."></textarea>
                                                </div>

                                                <button type="submit" class="btn btn-primary">Submit</button>

                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="deleteContentDiscussion{{ $content_discussion->id }}Modal"
                    style="background-color: rgba(33, 37, 41, 0.5); z-index: 1000000" tabindex="-1"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"
                                    id="deleteContentDiscussion{{ $content_discussion->id }}ModalTitle">
                                    Delete Discussion ?
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete discussion
                                <b>"{{ $content_discussion->discussion_subject }}"</b> ?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <form
                                    action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/delete/{{ $content_discussion->id }}"
                                    method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete Discussion</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                @foreach ($content_discussion->contentDiscussionReply as $content_discussion_reply)
                    <div class="modal fade" style="background-color: rgba(33, 37, 41, 0.5); z-index: 1000000"
                        id="deleteContentDiscussionReply{{ $content_discussion_reply->id }}Modal" tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"
                                        id="deleteContentDiscussion{{ $content_discussion_reply->id }}ModalTitle">
                                        Are You Sure ?
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete your reply?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </button>
                                    <form
                                        action="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/reply/{{ $content_discussion->id }}/delete/{{ $content_discussion_reply->id }}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach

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

    <script>
        function showModal(id) {
            new bootstrap.Modal(document.getElementById(id)).show();
        }
    </script>

</x-student.layout>
