<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                {{-- <img src="" alt="" srcset=""> --}}
            </span>
            <span class="app-brand-text demo menu-text fw-semibold ms-2 text-capitalize">Edu<span
                    class="text-primary">System</span></span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <li class="menu-item {{ request()->is('student') || request()->is('student/dashboard') ? 'active' : '' }}">
            <a href="/student" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li
            class="menu-item {{ request()->is('student/courses') || request()->is('student/courses/*') ? 'open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div data-i18n="Layouts">Courses</div>
            </a>

            <ul class="menu-sub">
                @foreach ($courses as $course)
                    <li
                        class="menu-item {{ request()->is('student/courses/show/' . $course->slug) || request()->is('student/courses/' . $course->slug . '/*') ? 'active' : '' }}">
                        <a href="/student/courses/show/{{ $course->slug }}" class="menu-link">
                            <div data-i18n="Without menu">{{ $course->title }}</div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>

        <li class="menu-item {{ request()->is('student/tasks') ? 'active' : '' }}">
            <a href="/student/tasks" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-content"></i>
                <div data-i18n="Analytics">Tasks</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('student/to-do-lists') ? 'active' : '' }}">
            <a href="/student/to-do-lists" class="menu-link">
                <i class="menu-icon tf-icons bx bx-customize"></i>
                <div data-i18n="Analytics">To Do List</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Account</span>
        </li>

        <li class="menu-item {{ request()->is('student/profile') ? 'active' : '' }}">
            <a href="/student/profile" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">Profile</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('student/change-password') ? 'active' : '' }}">
            <a href="/student/change-password" class="menu-link">
                <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                <div data-i18n="Basic">Change Password</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="javascript:void(0)" class="menu-link text-danger" data-bs-toggle="modal"
                data-bs-target="#modalLogOut">
                <i class="menu-icon tf-icons bx bx-power-off"></i>
                <div data-i18n="Basic">Log Out</div>
            </a>
        </li>
    </ul>
</aside>
