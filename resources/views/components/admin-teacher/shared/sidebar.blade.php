<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-heading">Monitoring</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/cctv*') ? '' : 'collapsed' }}"
                href="/{{ Auth::user()->role }}/cctv">
                <i class="bi bi-grid"></i>
                <span>CCTV</span>
            </a>
        </li>

        <li class="nav-heading">Main Menu</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/dashboard*') || request()->is(Auth::user()->role) ? '' : 'collapsed' }}"
                href="/{{ Auth::user()->role }}/dashboard">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/courses*') ? '' : 'collapsed' }}"
                data-bs-target="#course-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-mortarboard"></i><span>Courses</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="course-nav"
                class="nav-content {{ request()->is(Auth::user()->role . '/courses*') ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">
                <li class="my-1">
                    <a href="/{{ Auth::user()->role }}/courses">
                        <i class="bi bi-plus fs-6"></i><span>New Course</span>
                    </a>
                </li>
                @foreach ($courses as $course)
                    <li>
                        <a class="{{ request()->is(Auth::user()->role . '/courses/' . $course->studentClass->slug . '/show/' . $course->slug) ? 'active' : '' }}"
                            href="/{{ Auth::user()->role }}/courses/{{ $course->studentClass->slug }}/show/{{ $course->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $course->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/analytics*') ? '' : 'collapsed' }}"
                data-bs-target="#analytics-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i><span>Analytics</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="analytics-nav"
                class="nav-content {{ request()->is(Auth::user()->role . '/analytics*') ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">

                @foreach ($student_classes as $student_class)
                    <li>
                        <a class="{{ request()->is(Auth::user()->role . '/analytics/show/' . $student_class->slug) ? 'active' : '' }}"
                            href="/{{ Auth::user()->role }}/analytics/show/{{ $student_class->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $student_class->class_name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

        </li>


        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/teachers*') ? '' : 'collapsed' }}"
                href="/{{ Auth::user()->role }}/teachers">
                <i class="bi bi-person-video3"></i>
                <span>Teachers</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is(Auth::user()->role . '/students*') ? '' : 'collapsed' }}"
                href="/{{ Auth::user()->role }}/students">
                <i class="bi bi-people"></i>
                <span>Students</span>
            </a>
        </li>

        <li class="nav-heading">Settings</li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="/{{ Auth::user()->role }}/profile">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="/{{ Auth::user()->role }}/change-password">
                <i class="bi bi-key"></i>
                <span>Change Password</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed text-danger" href="#" data-bs-toggle="modal"
                data-bs-target="#logOutModal">
                <i class="bi bi-box-arrow-in-left text-danger"></i>
                <span>Log Out</span>
            </a>
        </li>


    </ul>

</aside>
