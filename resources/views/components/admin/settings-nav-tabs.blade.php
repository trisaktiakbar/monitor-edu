<div>
    <ul class="nav nav-tabs nav-tabs-bordered">
        <li class="nav-item">
            <a href="/admin/profile"
                class="nav-link fw-semibold {{ request()->is('admin/profile') ? 'active' : '' }}">Profile</a>
        </li>

        <li class="nav-item">
            <a href="/admin/change-password"
                class="nav-link fw-semibold {{ request()->is('admin/change-password') ? 'active' : '' }}">
                Change Password
            </a>
        </li>
    </ul>
</div>
