<div>
    <ul class="nav nav-tabs nav-tabs-bordered">
        <li class="nav-item">
            <a href="/{{ Auth::user()->role }}/profile"
                class="nav-link fw-semibold {{ request()->is('admin/profile') ? 'active' : '' }}">Profile</a>
        </li>

        <li class="nav-item">
            <a href="/{{ Auth::user()->role }}/change-password"
                class="nav-link fw-semibold {{ request()->is('admin/change-password') ? 'active' : '' }}">
                Change Password
            </a>
        </li>
    </ul>
</div>
