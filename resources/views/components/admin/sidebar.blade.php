<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-heading">Monitoring</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/cctv*') ? '' : 'collapsed' }}" href="/admin/cctv">
                <i class="bi bi-grid"></i>
                <span>CCTV</span>
            </a>
        </li>

        <li class="nav-heading">Main Menu</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/dashboard*') || request()->is('admin') ? '' : 'collapsed' }}"
                href="/admin/dashboard">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/courses*') ? '' : 'collapsed' }}" data-bs-target="#course-nav"
                data-bs-toggle="collapse" href="#">
                <i class="bi bi-mortarboard"></i><span>Courses</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="course-nav" class="nav-content {{ request()->is('admin/courses*') ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">
                <li class="my-1">
                    <a href="/admin/courses">
                        <i class="bi bi-plus fs-6"></i><span>New Course</span>
                    </a>
                </li>
                @foreach ($courses as $course)
                    <li>
                        <a class="{{ request()->is('admin/courses/' . $course->studentClass->slug . '/show/' . $course->slug) ? 'active' : '' }}"
                            href="/admin/courses/{{ $course->studentClass->slug }}/show/{{ $course->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $course->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/analytics*') ? '' : 'collapsed' }}"
                data-bs-target="#analytics-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i><span>Analytics</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="analytics-nav" class="nav-content {{ request()->is('admin/analytics*') ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">
                <li class="my-1">
                    <a href="#">
                        <i class="bi bi-plus fs-6"></i><span>New Class</span>
                    </a>
                </li>
                @foreach ($student_classes as $student_class)
                    <li>
                        <a class="{{ request()->is('admin/analytics/show/' . $student_class->slug) ? 'active' : '' }}"
                            href="/admin/analytics/show/{{ $student_class->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $student_class->class_name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

        </li>


        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/teachers*') ? '' : 'collapsed' }}" href="/admin/teachers">
                <i class="bi bi-person-video3"></i>
                <span>Teachers</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/students*') ? '' : 'collapsed' }}" href="/admin/students">
                <i class="bi bi-people"></i>
                <span>Students</span>
            </a>
        </li>

        <li class="nav-heading">Settings</li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="/admin/profile">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="/admin/change-password">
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
