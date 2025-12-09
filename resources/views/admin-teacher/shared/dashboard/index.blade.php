<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            <div class="col-lg-8">
                <div class="row">

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card">

                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Menu</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="/{{ Auth::user()?->role }}/courses">View
                                            Classes</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <a href="/{{ Auth::user()?->role }}/courses">
                                    <h5 class="card-title">Class <span>| Kelas</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-mortarboard"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ count($courses) }}</h6>
                                            <span class="text-primary small pt-1 fw-bold">{{ count($courses) }}
                                                course{{ count($courses) > 1 ? 's' : '' }}</span>
                                            <span class="text-muted small pt-2 ps-1">exist</span>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">

                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Menu</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="#">CCTV 1</a></li>
                                    <li><a class="dropdown-item" href="#">CCTV 2</a></li>
                                    <li><a class="dropdown-item" href="#">CCTV 3</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <a href="#">
                                    <h5 class="card-title">CCTV <span>| CCTV</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-camera-video"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $cctvs_count }}</h6>
                                            <span class="text-success small pt-1 fw-bold">{{ $cctvs_count }}
                                                CCTV's</span> <span class="text-muted small pt-2 ps-1">active</span>

                                        </div>
                                    </div>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="col-xxl-4 col-xl-12">

                        <div class="card info-card customers-card">

                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Menu</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="#">View Students</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <a href="/{{ Auth::user()?->role }}/students">
                                    <h5 class="card-title">Students <span>| Siswa</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ count($students) }}</h6>
                                            <span class="text-danger small pt-1 fw-bold">{{ count($students) }}</span>
                                            <span
                                                class="text-muted small pt-2 ps-1">record{{ count($students) > 1 ? 's' : '' }}</span>

                                        </div>
                                    </div>
                                </a>

                            </div>
                        </div>

                    </div>

                    <div class="col-12">
                        <div class="card">

                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Filter</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="#">Today</a></li>
                                    <li><a class="dropdown-item" href="#">This Month</a></li>
                                    <li><a class="dropdown-item" href="#">This Year</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Students Statistic <span>| By Class</span></h5>

                                <x-admin-teacher.shared.bar-chart :id="'studentStatisticByClass'" :labels="$class_name_labels" :data="$students_count">
                                </x-admin-teacher.shared.bar-chart>
                            </div>

                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">

                            <div class="card-body">
                                <h5 class="card-title">Teachers <span>| Guru</span></h5>

                                <x-admin-teacher.shared.table-teachers
                                    :teachers="$teachers"></x-admin-teacher.shared.table-teachers>

                            </div>

                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card top-selling overflow-auto">

                            <div class="card-body pb-0 overflow-x-hidden">
                                <h5 class="card-title">Online Course <span>| Kelas Online</span></h5>

                                <x-admin-teacher.shared.table-courses
                                    :courses="$courses"></x-admin-teacher.shared.table-courses>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>


                <div class="card">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body pb-0">
                        <h5 class="card-title">Students Statistic <span>| By Gender</span></h5>
                        <x-admin-teacher.shared.doughnut-chart :id="'studentStatisticByGender'"
                            :data="$chart_data_students_by_gender"></x-admin-teacher.shared.doughnut-chart>

                    </div>
                </div>

                <x-admin-teacher.shared.card-last-seen :users="$students_last_seen"></x-admin-teacher.shared.card-last-seen>
            </div>

        </div>
    </section>

</x-admin-teacher.shared.layout>
