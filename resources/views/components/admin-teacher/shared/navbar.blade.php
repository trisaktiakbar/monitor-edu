<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center">
            <img src="/assets/{{ Auth::user()->role }}/img/logo.png" alt="">
            <span class="d-none d-lg-block">EduSystem</span>
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    <div class="search-bar">
        <form class="search-form d-flex align-items-center" method="POST" action="#">
            <input type="text" name="query" placeholder="Search" title="Enter search keyword">
            <button type="submit" title="Search"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle " href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li>

            <li class="nav-item dropdown">

                <a class="nav-link nav-icon mx-2" href="/{{ Auth::user()->role }}/profile" title="Settings">
                    <i class="bi bi-gear"></i>
                </a>

            </li>

            <li class="nav-item dropdown">

                <a id="btn-notification" class="nav-link nav-icon ms-2" href="#" data-bs-toggle="dropdown"
                    title="Notification">
                    <i class="bi bi-bell"></i>
                    <span id="notification-number" class="badge bg-primary badge-number"
                        {{ count($recent_activities) - count($seen_notifications) === 0 ? 'hidden' : '' }}>
                        {{ count($recent_activities) - count($seen_notifications) }}
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages overflow-y-scroll"
                    style="max-height: 80vh">
                    <li class="dropdown-header pe-5 me-5">
                        <span class="pe-5 me-4">Recent Activities</span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>



                    @foreach ($recent_activities as $recent_activity)
                        <li
                            class="message-item {{ $recent_activity->seenNotification->count() ? '' : 'bg-primary bg-opacity-10' }} ">
                            <a
                                href="
                                    {{ $recent_activity->studentClass ? '/' . Auth::user()->role . '/students' : '' }}
                                    {{ $recent_activity->course ? '/' . Auth::user()->role . '/courses/' . $recent_activity->course->studentClass->slug . '/show/' . $recent_activity->course->slug : '' }}
                                    {{ $recent_activity->courseEntry ? '/' . Auth::user()->role . '/courses/' . $recent_activity->courseEntry->course->studentClass->slug . '/show/' . $recent_activity->courseEntry->course->slug : '' }}
                                    {{ $recent_activity->contentEntry ? '/' . Auth::user()->role . '/courses/' . $recent_activity->contentEntry->courseEntry->course->studentClass->slug . '/' . $recent_activity->contentEntry->courseEntry->course->slug . '/' . $recent_activity->contentEntry->courseEntry->slug . '/show/' . $recent_activity->contentEntry->slug : '' }}
                                    {{ $recent_activity->contentDiscussion ? '/' . Auth::user()->role . '/courses/' . $recent_activity->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug . '/' . $recent_activity->contentDiscussion->contentEntry->courseEntry->course->slug . '/' . $recent_activity->contentDiscussion->contentEntry->courseEntry->slug . '/show/' . $recent_activity->contentDiscussion->contentEntry->slug . '?discussion=' . $recent_activity->contentDiscussion->id : '' }}
                                    {{ $recent_activity->contentDiscussionReply ? '/' . Auth::user()->role . '/courses/' . $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->studentClass->slug . '/' . $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->slug . '/' . $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->slug . '/show/' . $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->slug . '?discussion=' . $recent_activity->contentDiscussionReply->contentDiscussion->id : '' }}
                                    {{ $recent_activity->student ? '/' . Auth::user()->role . '/students/show/' . $recent_activity->student->username : '' }}
                                    {{ $recent_activity->teacher ? '/' . Auth::user()->role . '/teachers/show/' . $recent_activity->teacher->username : '' }}
                                    ">

                                @if ($recent_activity->updatedBy->photo)
                                    <div>
                                        <img src="{{ env('STORAGE_PATH') . '/profile/photo/' . $recent_activity->updatedBy->photo }}"
                                            class="rounded-circle object-cover ratio ratio-1x1"
                                            style="width:40px; height:40px; object-position: center top">
                                    </div>
                                @elseif($recent_activity->updatedBy->gender === 'female')
                                    <img src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                        alt="" class="rounded-circle" style="width: 40px; height: 40px">
                                @else
                                    <img src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                        alt="" class="rounded-circle" style="width: 40px; height: 40px">
                                @endif

                                <div>

                                    <h4>{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}
                                    </h4>
                                    <p>
                                        @if ($recent_activity->studentClass)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            kelas
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->studentClass->class_name }}</span>
                                        @endif

                                        @if ($recent_activity->course)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            course
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->course->title }}</span>
                                        @endif

                                        @if ($recent_activity->courseEntry)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            entry
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->courseEntry->title }}</span>
                                            pada course
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->courseEntry->course->title }}</span>
                                        @endif

                                        @if ($recent_activity->contentEntry)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            konten
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentEntry->title }}</span>
                                            pada entry
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentEntry->courseEntry->title }}</span>
                                            course
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentEntry->courseEntry->course->title }}</span>
                                        @endif

                                        @if ($recent_activity->contentDiscussion)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @endif
                                            diskusi
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussion->discussion_subject }}</span>
                                            pada content
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussion->contentEntry->title }}</span>
                                            pada entry
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->title }}</span>
                                            course
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussion->contentEntry->courseEntry->course->title }}</span>
                                        @endif

                                        @if ($recent_activity->contentDiscussionReply)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @endif
                                            balasan untuk diskusi
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->discussion_subject }}</span>
                                            pada content
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->title }}</span>
                                            pada entry
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->title }}</span>
                                            course
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->contentDiscussionReply->contentDiscussion->contentEntry->courseEntry->course->title }}</span>
                                        @endif

                                        @if ($recent_activity->student)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            siswa
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->student->first_name . ' ' . $recent_activity->student->last_name }}</span>
                                            di kelas
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->student->studentClass->class_name }}</span>
                                        @endif

                                        @if ($recent_activity->teacher)
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</span>
                                            @if ($recent_activity->action === 'insert')
                                                menambahkan
                                            @elseif ($recent_activity->action === 'update')
                                                memperbarui
                                            @endif
                                            guru
                                            <span
                                                class="text-dark fw-semibold">{{ $recent_activity->teacher->first_name . ' ' . $recent_activity->teacher->last_name }}</span>
                                        @endif
                                    </p>
                                    <p>— {{ $recent_activity->created_at->diffForHumans() }}</p>

                                </div>
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                    @endforeach

                    <li class="dropdown-footer">
                        <a href="/{{ Auth::user()->role }}/notifications">Show All</a>
                    </li>



                </ul>
            </li>



            <li class="nav-item dropdown pe-3">

                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    @if (Auth::user()->photo)
                        <img src="{{ @asset(env('STORAGE_PATH') . '/profile/photo/' . Auth::user()->photo) }}"
                            alt="Profile" class="rounded-circle shadow-sm">
                    @else
                        @if (Auth::user()->gender === 'male')
                            <img src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg" alt="Profile"
                                class="rounded-circle shadow-sm">
                        @else
                            <img src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg" alt="Profile"
                                class="rounded-circle shadow-sm">
                        @endif
                    @endif



                    <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6>{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}</h6>
                        <span>{{ Auth::user()->username }}</span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ Auth::user()->role }}/courses">
                            <i class="bi bi-mortarboard"></i>
                            <span>Class</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="/{{ Auth::user()->role }}/profile">
                            <i class="bi bi-person"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="/{{ Auth::user()->role }}/change-password">
                            <i class="bi bi-key"></i>
                            <span>Change Password</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center text-danger" href="#"
                            data-bs-toggle="modal" data-bs-target="#logOutModal">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign Out</span>
                        </a>
                    </li>

                </ul>
            </li>

        </ul>
    </nav>

</header>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#btn-notification').click(function() {
        $('#notification-number').hide();

        $.ajax({
            url: '/{{ Auth::user()->role }}/update-seen-notification',
            type: 'POST',
            success: function(response) {
                console.log('Success');
            },
            error: function(xhr) {
                console.log(xhr.responseJSON.message);
            }
        });

        $('#btn-notification').click(function() {
            $('.message-item').removeClass('bg-primary');
        })
    });
</script>
