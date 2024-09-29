@props(['limitless' => false])

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Recent Activity </h5>

        <div class="activity pt-2">

            @forelse ($recent_activities as $recent_activity)
                @if (!$limitless && $loop->iteration > 5)
                    <div class="mt-4 text-center">
                        <a href="/{{ Auth::user()->role }}/recent-activities"
                            class="btn btn-link text-decoration-none">Show More</a>
                    </div>
                @break
            @endif

            <div href="{{ $recent_activity->redirect_link }}" class="activity-item d-flex text-dark">
                <div class="activite-label" style="width: 110px">
                    {{ $recent_activity->created_at->DiffForHumans() }} &ensp;
                </div>
                <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
                <div class="activity-content lh-lg mb-2">

                    @if ($recent_activity->updatedBy->role === 'teacher')
                        <a href="/{{ Auth::user()->role }}/teachers/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                    @elseif ($recent_activity->updatedBy->role === 'admin')
                        <a href="/{{ Auth::user()->role }}/admins/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                    @elseif ($recent_activity->updatedBy->role === 'student')
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                    @endif

                    @if ($recent_activity->studentClass)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        kelas
                        <a href="/{{ Auth::user()->role }}/students?class={{ $recent_activity->studentClass->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->studentClass->class_name }}</a>
                    @endif

                    @if ($recent_activity->course)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        course
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->course->studentClass->slug }}/show/{{ $recent_activity->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->course->title }}</a>
                    @endif

                    @if ($recent_activity->courseEntry)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        entry
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->courseEntry->title }}</a>
                        pada course
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->courseEntry->course->title }}</a>
                    @endif

                    @if ($recent_activity->contentEntry)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif

                        content
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentEntry->courseEntry->course->studentClass->slug }}/{{ $recent_activity->contentEntry->courseEntry->course->slug }}/{{ $recent_activity->contentEntry->courseEntry->slug }}/show/{{ $recent_activity->contentEntry->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentEntry->title }}</a>
                        pada entry
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentEntry->courseEntry->title }}</a>
                        course
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentEntry->courseEntry->course->title }}</a>
                    @endif

                    @if ($recent_activity->contentDiscussion)
                        menambahkan diskusi
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->slug }}/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->slug }}/show/{{ $recent_activity->contentDiscussion->contentEntry->slug }}?discussion={{ $recent_activity->contentDiscussion->id }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussion->discussion_subject }}</a>
                        pada content
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->slug }}/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->slug }}/show/{{ $recent_activity->contentDiscussion->contentEntry->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussion->contentEntry->title }}</a>
                        entry
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->title }}</a>
                        course
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->title }}</a>
                    @endif

                    @if ($recent_activity->contentDiscussionReply)
                        menambahkan balasan untuk diskusi
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug }}/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->slug }}/show/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->slug }}?discussion={{ $recent_activity->contentDiscussionReply->contentDiscussion->id }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->discussion_subject }}</a>
                        pada content
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug }}/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->slug }}/show/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->title }}</a>
                        entry
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->title }}</a>
                        course
                        <a href="/{{ Auth::user()->role }}/courses/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug }}/show/{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->title }}</a>
                    @endif

                    @if ($recent_activity->student)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        siswa
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $recent_activity->student->username }}"
                            class="text-dark fw-bold">{{ $recent_activity->student->first_name . ' ' . $recent_activity->student->last_name }}</a>
                        di kelas
                        <a href="/{{ Auth::user()->role }}/students?class={{ $recent_activity->student->studentClass->slug }}"
                            class="text-dark fw-bold">{{ $recent_activity->student->studentClass->class_name }}</a>
                    @endif

                    @if ($recent_activity->teacher)
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        guru
                        <a href="/{{ Auth::user()->role }}/teachers/show/{{ $recent_activity->teacher->username }}"
                            class="text-dark fw-bold">{{ $recent_activity->teacher->first_name . ' ' . $recent_activity->teacher->last_name }}</a>
                    @endif

                </div>
            </div>
        @empty
            <p class="text-center py-3">No recent activity found</p>
        @endforelse
    </div>

</div>
</div>
