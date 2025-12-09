<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-heading">Monitoring</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->fullUrlIs(url(Auth::user()->role . '/cctv*')) ? '' : 'collapsed' }}"
                data-bs-target="#cctv-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-camera-video"></i><span>CCTV</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="cctv-nav"
                class="nav-content {{ request()->fullUrlIs(url(Auth::user()->role . '/cctv*')) ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">
                @foreach ($student_classes as $student_class)
                    <li>
                        <a class="{{ request()->is(Auth::user()->role . '/cctv/' . $student_class->slug . '*') ? 'active' : '' }}"
                            href="/{{ Auth::user()->role }}/cctv/{{ $student_class->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $student_class->class_name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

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
            <a class="nav-link {{ request()->fullUrlIs(url(Auth::user()->role . '/courses*')) ? '' : 'collapsed' }}"
                data-bs-target="#course-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-mortarboard"></i><span>Courses</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="course-nav"
                class="nav-content {{ request()->fullUrlIs(url(Auth::user()->role . '/courses*')) ? '' : 'collapse' }}"
                data-bs-parent="#sidebar-nav">
                <li class="my-1">
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#newCourseModal">
                        <i class="bi bi-plus fs-6"></i><span>New Course</span>
                    </a>
                </li>
                @foreach ($student_classes as $student_class)
                    <li>
                        <a class="{{ request()->fullUrlIs(url(Auth::user()->role . '/courses') . '?class=' . $student_class->slug) || request()->is(Auth::user()->role . '/courses/' . $student_class->slug . '*') ? 'active' : '' }}"
                            href="/{{ Auth::user()->role }}/courses?class={{ $student_class->slug }}">
                            <i class="bi bi-circle"></i><span>{{ $student_class->class_name }}</span>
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

        @if (Auth::user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link {{ request()->is(Auth::user()->role . '/messaging*') ? '' : 'collapsed' }}"
                    data-bs-target="#messaging-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-bar-chart"></i><span>Messaging</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="messaging-nav"
                    class="nav-content {{ request()->is(Auth::user()->role . '/messaging*') ? '' : 'collapse' }}"
                    data-bs-parent="#sidebar-nav">

                    @foreach ($student_classes as $student_class)
                        <li>
                            <a class="{{ request()->is(Auth::user()->role . '/messaging/show/' . $student_class->slug) ? 'active' : '' }}"
                                href="/{{ Auth::user()->role }}/messaging/show/{{ $student_class->slug }}">
                                <i class="bi bi-circle"></i><span>{{ $student_class->class_name }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        @endif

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

<!-- Modal -->
<div class="modal fade" id="newCourseModal" tabindex="-1" aria-labelledby="newCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="newCourseModalLabel">New Course</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="form-floating my-3">
                    <select class="form-select" id="student_class" name="student_class" aria-label="Select Class"
                        required>
                        <option value="" selected disabled>-- Select Class --</option>
                        @foreach ($student_classes as $student_class)
                            <option value="{{ $student_class->slug }}">{{ $student_class->class_name }}</option>
                        @endforeach
                    </select>
                    <label for="student_class">Select Class</label>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button id="btn-submit-create-course" type="submit" class="btn btn-primary" disabled>Create
                    Course</button>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        $('#student_class').change(function() {
            if ($('#student_class').val()) {
                $('#btn-submit-create-course').prop('disabled', false)
            } else {
                $('#btn-submit-create-course').prop('disabled', true)
            }
        })

        $('#btn-submit-create-course').click(function() {
            window.location.href =
                `/{{ Auth::user()->role }}/courses/${document.getElementById('student_class').value}/new-course`;
        });
    });
</script>
