<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Notification</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Notification</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard" style="min-height: 65vh">

        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body py-2">
                        <ul class="list-group list-group-flush">
                            @forelse ($notifications as $notification)
                                <li class="list-group-item my-0">
                                    <a href="
                                        {{ $notification->studentClass ? '/' . Auth::user()->role . '/students' : '' }}
                                        {{ $notification->course ? '/' . Auth::user()->role . '/courses/' . $notification->course->studentClass->slug . '/show/' . $notification->course->slug : '' }}
                                        {{ $notification->courseEntry ? '/' . Auth::user()->role . '/courses/' . $notification->courseEntry->course->studentClass->slug . '/show/' . $notification->courseEntry->course->slug : '' }}
                                        {{ $notification->contentEntry ? '/' . Auth::user()->role . '/courses/' . $notification->contentEntry->courseEntry->course->studentClass->slug . '/' . $notification->contentEntry->courseEntry->course->slug . '/' . $notification->contentEntry->courseEntry->slug . '/show/' . $notification->contentEntry->slug : '' }}
                                        {{ $notification->contentDiscussion ? '/' . Auth::user()->role . '/courses/' . $notification->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug . '/' . $notification->contentDiscussion->contentEntry->courseEntry->course->slug . '/' . $notification->contentDiscussion->contentEntry->courseEntry->slug . '/show/' . $notification->contentDiscussion->contentEntry->slug . '?discussion=' . $notification->contentDiscussion->id : '' }}
                                        {{ $notification->contentDiscussionReply ? '/' . Auth::user()->role . '/courses/' . $notification->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug . '/' . $notification->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug . '/' . $notification->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->slug . '/show/' . $notification->contentDiscussionReply->contentDiscussion->contentEntry->slug . '?discussion=' . $notification->contentDiscussionReply->contentDiscussion->id : '' }}
                                        {{ $notification->student ? '/' . Auth::user()->role . '/students/show/' . $notification->student->username : '' }}
                                        {{ $notification->teacher ? '/' . Auth::user()->role . '/teachers/show/' . $notification->teacher->username : '' }}
                                        "
                                        class="text-dark">
                                        <div class="d-flex gap-3">

                                            @if ($notification->updatedBy->photo)
                                                <div>
                                                    <img class="rounded-circle object-cover"
                                                        style="width: 40px; height: 40px; object-position:center top"
                                                        src="{{ env('STORAGE_PATH') . '/profile/photo/' . $notification->updatedBy->photo }}">
                                                </div>
                                            @elseif($notification->updatedBy->gender === 'male')
                                                <img class="rounded-circle object-cover"
                                                    style="width: 40px; height: 40px"
                                                    src="/assets/admin/img/icons/avatar-male.svg">
                                            @else
                                                <img class="rounded-circle object-cover"
                                                    style="width: 40px; height: 40px"
                                                    src="/assets/admin/img/icons/avatar-female.svg">
                                            @endif





                                            <div>
                                                <h6 class="card-title py-1">
                                                    {{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}
                                                </h6>
                                                <p class="mb-2">
                                                    @if ($notification->studentClass)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        kelas
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->studentClass->class_name }}</span>
                                                    @endif

                                                    @if ($notification->course)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        course
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->course->title }}</span>
                                                    @endif

                                                    @if ($notification->courseEntry)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        entry
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->courseEntry->title }}</span>
                                                        pada course
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->courseEntry->course->title }}</span>
                                                    @endif

                                                    @if ($notification->contentEntry)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        konten
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentEntry->title }}</span>
                                                        pada entry
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentEntry->courseEntry->title }}</span>
                                                        course
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentEntry->courseEntry->course->title }}</span>
                                                    @endif

                                                    @if ($notification->contentDiscussion)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @endif
                                                        diskusi
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussion->discussion_subject }}</span>
                                                        pada content
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussion->contentEntry->title }}</span>
                                                        pada entry
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussion->contentEntry->courseEntry->title }}</span>
                                                        course
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussion->contentEntry->courseEntry->course->title }}</span>
                                                    @endif

                                                    @if ($notification->contentDiscussionReply)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @endif
                                                        balasan untuk diskusi
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussionReply->contentDiscussion->discussion_subject }}</span>
                                                        pada content
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussionReply->contentDiscussion->contentEntry->title }}</span>
                                                        pada entry
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->title }}</span>
                                                        course
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->title }}</span>
                                                    @endif

                                                    @if ($notification->student)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        siswa
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->student->first_name . ' ' . $notification->student->last_name }}</span>
                                                        di kelas
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->student->studentClass->class_name }}</span>
                                                    @endif

                                                    @if ($notification->teacher)
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->updatedBy->first_name . ' ' . $notification->updatedBy->last_name }}</span>
                                                        @if ($notification->action === 'insert')
                                                            menambahkan
                                                        @elseif ($notification->action === 'update')
                                                            memperbarui
                                                        @endif
                                                        guru
                                                        <span
                                                            class="text-dark fw-semibold">{{ $notification->teacher->first_name . ' ' . $notification->teacher->last_name }}</span>
                                                    @endif
                                                </p>


                                            </div>

                                        </div>

                                        <p class="text-end text-secondary mb-0">
                                            <small>{{ $notification->created_at->diffForHumans() }}</small>
                                        </p>
                                    </a>
                                </li>
                            @empty
                            @endforelse
                        </ul>

                    </div>

                </div>
            </div>
        </div>

    </section>

</x-admin-teacher.shared.layout>
