<ul class="nav nav-pills flex-column flex-md-row mb-3">
    <li class="nav-item">
        <a class="nav-link {{ request()->is('student/profile') ? 'active' : '' }}" href="/student/profile">
            <i class="bx bx-user me-1"></i>&ensp;Profile
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('student/change-password') ? 'active' : '' }}"
            href="/student/change-password">
            <i class="bx bx-lock-open-alt me-1"></i>&ensp;Change Password
        </a>
    </li>
</ul>
