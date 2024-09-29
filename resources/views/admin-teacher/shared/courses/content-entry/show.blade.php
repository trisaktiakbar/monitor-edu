<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>{{ $content_entry->title }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/courses">Courses</a></li>
                <li class="breadcrumb-item"><a
                        href="/{{ Auth::user()->role }}/courses">{{ $student_class->class_name }}</a></li>
                <li class="breadcrumb-item">
                    <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
                        {{ $course->title }}
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/show/{{ $course->slug }}">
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
                                    <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/edit/{{ $content_entry->slug }}"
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
                                            action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/delete/{{ $content_entry->slug }}"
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
                                tabindex="-1" aria-labelledby="filePreview{{ $content_entry_file->id }}ModalLabel"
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

                @if ($content_entry->enable_submission)
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-2">
                                <div class="lh-lg">
                                    Students Submission
                                </div>
                            </h5>


                            <table class="table table-borderless">
                                <thead>
                                    <tr class="text-center">
                                        <th scope="col">Submission Time</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Score</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($student_submissions as $student_submission)
                                        <tr>
                                            <td style="vertical-align: middle" class="text-center">
                                                {{ $student_submission->created_at->format('d F Y, H:i') }}
                                            </td>
                                            <td style="vertical-align: middle" class="text-center">
                                                {{ $student_submission->student->first_name . ' ' . $student_submission->student->last_name }}
                                            </td>
                                            <td style="vertical-align: middle" class="text-center">
                                                @if ($student_submission->score)
                                                    <b class="text-primary">{{ $student_submission->score }}</b>
                                                @else
                                                    <span
                                                        class="badge rounded-pill bg-danger bg-opacity-25 text-danger">
                                                        Not Scored
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="vertical-align: middle" class="text-center">
                                                <a href="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/submission/{{ $student_submission->student->username }}"
                                                    class="btn btn-primary btn-sm my-1" title="Detail">
                                                    <i class="bi bi-eye-fill"></i>&ensp;Detail
                                                </a>

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <p class="py-2 my-2 text-center">There is no submission from student in
                                                    this course
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse


                                </tbody>
                            </table>





                        </div>

                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Discussion
                        </h5>

                        <button class="btn btn-outline-primary btn-sm mb-4" data-bs-toggle="modal"
                            data-bs-target="#newDiscussionModal">
                            <i class="bi bi-plus-lg"></i>&ensp;Add New Discussion
                        </button>

                        <div class="modal fade" id="newDiscussionModal" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">New Discussion</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <form
                                        action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/store"
                                        method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="card bg-primary bg-opacity-10 shadow-none my-1">
                                                <div class="card-body p-3">
                                                    <div class="d-flex gap-3 align-items-center mb-3">
                                                        @if (Auth::user()->photo)
                                                            <img class="rounded-circle object-cover"
                                                                style="width: 40px; height: 40px"
                                                                src="{{ env('STORAGE_PATH') . '/profile/photo/' . Auth::user()->photo }}"
                                                                alt="" srcset="">
                                                        @elseif(Auth::user()->gender === 'male')
                                                            <img class="rounded-circle object-cover"
                                                                style="width: 40px; height: 40px"
                                                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                                                alt="" srcset="">
                                                        @else
                                                            <img class="rounded-circle object-cover"
                                                                style="width: 40px; height: 40px"
                                                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                                                alt="" srcset="">
                                                        @endif


                                                        <div>
                                                            <h6 class="mb-0 fw-semibold">
                                                                {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}
                                                            </h6>
                                                            <span
                                                                class="badge bg-primary text-capitalize">{{ Auth::user()->role }}</span>
                                                        </div>

                                                    </div>

                                                    <input class="form-control mt-4" placeholder="Discussion Subject"
                                                        id="discussion_subject" name="discussion_subject"
                                                        value="{{ old('discussion_subject') }}" required />
                                                    <textarea class="form-control mt-4" placeholder="Enter your opinion or question ..." id="discussion_text"
                                                        name="discussion_text" style="height: 150px;" required>{{ old('discussion_text') }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!-- End Vertically centered Modal-->


                        @forelse ($content_discussions as $content_discussion)
                            <div class="card border shadow-none cursor-pointer" data-bs-toggle="modal"
                                data-bs-target="#DiscussionModal{{ $content_discussion->id }}">
                                <div class="card-body p-3">

                                    <div class="card bg-primary bg-opacity-10 shadow-none">
                                        <div class="card-body p-3">
                                            <div class="d-flex gap-3 align-items-center">

                                                @if ($content_discussion->sentBy->photo)
                                                    <img class="rounded-circle object-cover"
                                                        style="width: 40px; height: 40px"
                                                        src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion->sentBy->photo }}"
                                                        alt="" srcset="">
                                                @elseif($content_discussion->sentBy->gender === 'male')
                                                    <img class="rounded-circle object-cover"
                                                        style="width: 40px; height: 40px"
                                                        src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                                        alt="" srcset="">
                                                @else
                                                    <img class="rounded-circle object-cover"
                                                        style="width: 40px; height: 40px"
                                                        src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                                        alt="" srcset="">
                                                @endif


                                                <div>
                                                    <h6 class="mb-0 fw-bold">
                                                        {{ $content_discussion->sentBy->first_name . ' ' . $content_discussion->sentBy->last_name }}
                                                    </h6>
                                                    <span
                                                        class="badge bg-primary text-capitalize">{{ $content_discussion->sentBy->role }}</span>
                                                </div>

                                                <div class="card ms-auto my-2 bg-primary text-white">
                                                    <div class="card-body p-2">
                                                        <p class="mb-0 fw-semibold small">
                                                            {{ $content_discussion->contentDiscussionReply->count() }}
                                                            {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <h5 class="fw-semibold mb-0">{{ $content_discussion->discussion_subject }}</h5>
                                    <br>

                                    <p>{!! nl2br(e($content_discussion->discussion_text)) !!}
                                    </p>

                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <p class="my-0 text-secondary small">
                                                {{ $content_discussion->created_at->diffForHumans() }}
                                            </p>
                                            @if ($content_discussion->contentDiscussionReply->count())
                                                <i class="bi bi-dot fs-5"></i>
                                                <a class="btn btn-link mb-1 px-0 text-decoration-none">
                                                    <span class="small">
                                                        {{ $content_discussion->contentDiscussionReply->count() }}
                                                        {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                                    </span>
                                                </a>
                                            @endif
                                            @if ($content_discussion->sent_by_id === Auth::user()->id)
                                                <i class="bi bi-dot fs-5"></i>
                                                <button type="button" data-bs-toggle="modal"
                                                    data-bs-target="#deleteDiscussion{{ $content_discussion->id }}Modal"
                                                    class="btn btn-link mb-1 px-0 text-decoration-none">
                                                    <span class="small">
                                                        Delete Discussion
                                                    </span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="modal fade" id="DiscussionModal{{ $content_discussion->id }}" tabindex="-1"
                                style="z-index: 100000">
                                <div class="modal-dialog modal-fullscreen">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Discussion</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="container">

                                                <div class="card border shadow-none">
                                                    <div class="card-body p-3">

                                                        <div class="card bg-primary bg-opacity-10 shadow-none">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex gap-3 align-items-center">

                                                                    @if ($content_discussion->sentBy->photo)
                                                                        <img class="rounded-circle object-cover"
                                                                            style="width: 40px; height: 40px"
                                                                            src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion->sentBy->photo }}"
                                                                            alt="" srcset="">
                                                                    @elseif($content_discussion->sentBy->gender === 'male')
                                                                        <img class="rounded-circle object-cover"
                                                                            style="width: 40px; height: 40px"
                                                                            src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                                                            alt="" srcset="">
                                                                    @else
                                                                        <img class="rounded-circle object-cover"
                                                                            style="width: 40px; height: 40px"
                                                                            src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                                                            alt="" srcset="">
                                                                    @endif


                                                                    <div>
                                                                        <h6 class="mb-0 fw-bold">
                                                                            {{ $content_discussion->sentBy->first_name . ' ' . $content_discussion->sentBy->last_name }}
                                                                        </h6>
                                                                        <span
                                                                            class="badge bg-primary text-capitalize">{{ $content_discussion->sentBy->role }}</span>
                                                                    </div>

                                                                    <div
                                                                        class="card ms-auto my-2 bg-primary text-white">
                                                                        <div class="card-body p-2">
                                                                            <p class="mb-0 fw-semibold small">
                                                                                {{ $content_discussion->contentDiscussionReply->count() }}
                                                                                {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <h5 class="fw-semibold mb-0">
                                                            {{ $content_discussion->discussion_subject }}</h5>
                                                        <br>


                                                        <p>{!! nl2br(e($content_discussion->discussion_text)) !!}
                                                        </p>

                                                        <div
                                                            class="d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-flex align-items-center flex-wrap">
                                                                <p class="my-1 text-secondary small">
                                                                    {{ $content_discussion->created_at->diffForHumans() }}
                                                                </p>
                                                                @if ($content_discussion->contentDiscussionReply->count())
                                                                    <i class="bi bi-dot fs-5"></i>
                                                                    <a
                                                                        class="btn btn-link mb-1 px-0 text-decoration-none">
                                                                        <span class="small">
                                                                            {{ $content_discussion->contentDiscussionReply->count() }}
                                                                            {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                                                        </span>
                                                                    </a>
                                                                @endif

                                                                @if ($content_discussion->sent_by_id === Auth::user()->id)
                                                                    <i class="bi bi-dot fs-5"></i>
                                                                    <button type="button"
                                                                        class="btn btn-link mb-1 px-0 text-decoration-none"
                                                                        onclick="showModal('deleteDiscussion{{ $content_discussion->id }}Modal')">
                                                                        <span class="small">
                                                                            Delete Discussion
                                                                        </span>
                                                                    </button>
                                                                @endif


                                                            </div>

                                                        </div>


                                                    </div>
                                                </div>

                                                <div>
                                                    <h5 class="mb-4 fw-semibold">
                                                        {{ $content_discussion->contentDiscussionReply->count() }}
                                                        {{ $content_discussion->contentDiscussionReply->count() > 1 ? 'Answers' : 'Answer' }}
                                                    </h5>

                                                    <div class="card border shadow-none">
                                                        <div class="card-body p-3">

                                                            <ul class="list-group list-group-flush">

                                                                @foreach ($content_discussion->contentDiscussionReply as $content_discussion_reply)
                                                                    <li class="list-group-item mb-4">
                                                                        <div
                                                                            class="card bg-primary bg-opacity-10 shadow-none">
                                                                            <div class="card-body p-3">
                                                                                <div
                                                                                    class="d-flex gap-3 align-items-center">
                                                                                    @if ($content_discussion_reply->repliedBy->photo)
                                                                                        <img class="rounded-circle object-cover"
                                                                                            style="width: 40px; height: 40px"
                                                                                            src="{{ env('STORAGE_PATH') . '/profile/photo/' . $content_discussion_reply->repliedBy->photo }}"
                                                                                            alt=""
                                                                                            srcset="">
                                                                                    @elseif($content_discussion_reply->repliedBy->gender === 'male')
                                                                                        <img class="rounded-circle object-cover"
                                                                                            style="width: 40px; height: 40px"
                                                                                            src="/assets/{{ $content_discussion_reply->repliedBy->role }}/img/icons/avatar-male.svg"
                                                                                            alt=""
                                                                                            srcset="">
                                                                                    @else
                                                                                        <img class="rounded-circle object-cover"
                                                                                            style="width: 40px; height: 40px"
                                                                                            src="/assets/{{ $content_discussion_reply->repliedBy->role }}/img/icons/avatar-female.svg"
                                                                                            alt=""
                                                                                            srcset="">
                                                                                    @endif

                                                                                    <div>
                                                                                        <h6 class="mb-0 fw-bold">
                                                                                            {{ $content_discussion_reply->repliedBy->first_name . ' ' . $content_discussion_reply->repliedBy->last_name }}
                                                                                        </h6>
                                                                                        <span
                                                                                            class="badge bg-primary text-capitalize">{{ $content_discussion_reply->repliedBy->role }}</span>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <p>
                                                                            {!! nl2br(e($content_discussion_reply->discussion_reply_text)) !!}

                                                                        </p>

                                                                        <div
                                                                            class="d-flex align-items-center justify-content-between flex-wrap">
                                                                            <div
                                                                                class="d-flex align-items-center flex-wrap">
                                                                                <p class="my-0 text-secondary small">
                                                                                    {{ $content_discussion_reply->created_at->diffForHumans() }}
                                                                                </p>
                                                                                @if ($content_discussion_reply->replied_by_id === Auth::user()->id)
                                                                                    <i class="bi bi-dot fs-5"></i>
                                                                                    <button type="button"
                                                                                        onclick="showModal('deleteDiscussionReply{{ $content_discussion_reply->id }}Modal')"
                                                                                        class="btn btn-link mb-1 px-0 text-decoration-none">
                                                                                        <span class="small">
                                                                                            Delete
                                                                                        </span>
                                                                                    </button>
                                                                                @endif
                                                                            </div>

                                                                        </div>

                                                                    </li>
                                                                @endforeach

                                                                <li class="list-group-item mb-4">
                                                                    <div
                                                                        class="card bg-primary bg-opacity-10 shadow-none">
                                                                        <div class="card-body p-3">
                                                                            <div
                                                                                class="d-flex gap-3 align-items-center mb-3">

                                                                                @if (Auth::user()->photo)
                                                                                    <img class="rounded-circle object-cover"
                                                                                        style="width: 40px; height: 40px"
                                                                                        src="{{ env('STORAGE_PATH') . '/profile/photo/' . Auth::user()->photo }}"
                                                                                        alt="" srcset="">
                                                                                @elseif(Auth::user()->gender === 'male')
                                                                                    <img class="rounded-circle object-cover"
                                                                                        style="width: 40px; height: 40px"
                                                                                        src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                                                                        alt="" srcset="">
                                                                                @else
                                                                                    <img class="rounded-circle object-cover"
                                                                                        style="width: 40px; height: 40px"
                                                                                        src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                                                                        alt="" srcset="">
                                                                                @endif

                                                                                <div>
                                                                                    <h6 class="mb-0 fw-semibold">
                                                                                        {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}
                                                                                    </h6>
                                                                                    <span
                                                                                        class="badge bg-primary text-capitalize">{{ Auth::user()->role }}</span>
                                                                                </div>

                                                                            </div>
                                                                            <form
                                                                                action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/reply/{{ $content_discussion->id }}/store"
                                                                                method="post">
                                                                                @csrf

                                                                                <textarea class="form-control mt-4 mb-3" placeholder="Enter your response ..." id="discussion_reply_text"
                                                                                    name="discussion_reply_text" style="height: 150px;"></textarea>

                                                                                <button type="submit"
                                                                                    class="btn btn-primary">
                                                                                    Submit
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </div>


                                                                </li>
                                                            </ul>
                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade bg-dark bg-opacity-50" style="z-index: 100000"
                                id="deleteDiscussion{{ $content_discussion->id }}Modal" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Are you sure?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete discussion
                                            <b>{{ $content_discussion->discussion_subject }}</b>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <form
                                                action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/delete/{{ $content_discussion->id }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @foreach ($content_discussion->contentDiscussionReply as $content_discussion_reply)
                                <div class="modal fade bg-dark bg-opacity-50"
                                    id="deleteDiscussionReply{{ $content_discussion_reply->id }}Modal"
                                    tabindex="-1" style="z-index: 100000">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Are you sure?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete
                                                your reply?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <form
                                                    action="/{{ Auth::user()->role }}/courses/{{ $student_class->slug }}/{{ $course->slug }}/{{ $course_entry->slug }}/{{ $content_entry->slug }}/content-discussion/reply/{{ $content_discussion->id }}/delete/{{ $content_discussion_reply->id }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach


                        @empty
                            <p class="text-center my-0 py-3">No discussions have been created</p>

                        @endforelse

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

            <div class="modal fade" id="newEntryModal" tabindex="-1" aria-labelledby="newEntryModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="newEntryModalLabel">New Entry</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form
                            action="/{{ Auth::user()->role }}/course/{{ $student_class->slug }}/{{ $course->slug }}/store"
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

<script>
    function showModal(id) {
        new bootstrap.Modal(document.getElementById(id)).show();
    }
</script>

@error('title')
    <script>
        const alertModal = new bootstrap.Modal(document.getElementById('newEntryModal'), {
            keyboard: false
        })

        alertModal.show();
    </script>
@enderror

@if (request()->has('discussion'))
    <script>
        showModal("DiscussionModal{{ request()->get('discussion') }}");
    </script>
@endif
