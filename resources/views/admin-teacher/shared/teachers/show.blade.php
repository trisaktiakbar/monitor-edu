<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/teachers">Teachers</a></li>
                <li class="breadcrumb-item active">{{ $teacher->first_name . ' ' . $teacher->last_name }}</li>
            </ol>
        </nav>
    </div>

    <section class="section profile" style="min-height: 60vh">
        <div class="row">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">


                        @if ($teacher->photo)
                            <img style="width:100px; height:100px; object-position: center top"
                                src="{{ @asset(env('STORAGE_PATH') . '/profile/photo/' . $teacher->photo) }}"
                                class="rounded-circle object-cover">
                        @elseif ($teacher->gender === 'male')
                            <img style="width:100px; height:100px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg">
                        @else
                            <img style="width:100px; height:100px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg">
                        @endif

                        <h2>{{ $teacher->first_name . ' ' . $teacher->last_name }}</h2>
                        <h3>{{ $teacher->username }}</h3>
                    </div>
                </div>

            </div>
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">

                        <h3 class="card-title">Teacher Details</h3>

                        <div class="profile-overview">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label ">Full Name</div>
                                <div class="col-lg-9 col-md-8">{{ $teacher->first_name . ' ' . $teacher->last_name }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Place of Birth</div>
                                <div class="col-lg-9 col-md-8">
                                    {{ $teacher->birth_place ?: '-' }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Date of Birth</div>
                                <div class="col-lg-9 col-md-8">
                                    {{ $teacher->birth_date ? \Carbon\Carbon::parse($teacher->birth_date)->format('d F Y') : '-' }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Gender</div>
                                <div class="col-lg-9 col-md-8 text-capitalize">{{ $teacher->gender }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Address</div>
                                <div class="col-lg-9 col-md-8">{{ $teacher->address ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Email</div>
                                <div class="col-lg-9 col-md-8">{{ $teacher->email ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Phone Number</div>
                                <div class="col-lg-9 col-md-8">{{ $teacher->phone_number ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">NIP</div>
                                <div class="col-lg-9 col-md-8">{{ $teacher->nip ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-admin-teacher.shared.layout>
