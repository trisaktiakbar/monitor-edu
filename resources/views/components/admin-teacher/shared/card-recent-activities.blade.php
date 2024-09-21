<div class="card">
    <div class="card-body">
        <h5 class="card-title">Recent Activity <span>| Today</span></h5>

        <div class="activity pt-2">

            @forelse ($recent_activities as $recent_activity)

                @if ($loop->iteration > 5)
                    <div class="mt-4 text-center">
                        <a href="#" class="btn btn-link text-decoration-none">Show More</a>
                    </div>
                @break
            @endif

            <div href="{{ $recent_activity->redirect_link }}" class="activity-item d-flex text-dark">
                <div class="activite-label" style="width: 110px">
                    {{ $recent_activity->created_at->DiffForHumans() }} &ensp;
                </div>
                <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
                <div class="activity-content lh-lg">

                    @if ($recent_activity->studentClass)
                        <a href="/{{ Auth::user()->role }}/teachers/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        kelas
                        <a href="#"
                            class="text-dark fw-bold">{{ $recent_activity->studentClass->class_name }}</a>
                    @endif

                    @if ($recent_activity->course)
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        course
                        <a href="#" class="text-dark fw-bold">{{ $recent_activity->course->title }}</a>
                    @endif

                    @if ($recent_activity->courseEntry)
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        entry
                        <a href="#" class="text-dark fw-bold">{{ $recent_activity->courseEntry->title }}</a>
                        pada course
                        <a href="#"
                            class="text-dark fw-bold">{{ $recent_activity->courseEntry->course->title }}</a>
                    @endif

                    @if ($recent_activity->contentEntry)
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $recent_activity->updatedBy->username }}"
                            class="text-dark fw-bold">
                            {{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                        </a>
                        @if ($recent_activity->action === 'insert')
                            menambahkan
                        @elseif ($recent_activity->action === 'update')
                            memperbarui
                        @endif
                        konten

                        <a href="#" class="text-dark fw-bold">{{ $recent_activity->contentEntry->title }}</a>
                        pada entry
                        <a href="#"
                            class="text-dark fw-bold">{{ $recent_activity->contentEntry->courseEntry->title }}</a>
                        course
                        <a href="#"
                            class="text-dark fw-bold">{{ $recent_activity->contentEntry->courseEntry->course->title }}</a>
                    @endif

                </div>
            </div>
        @empty
            <p class="text-center py-3">No recent activity found</p>
        @endforelse
    </div>

</div>
</div>
