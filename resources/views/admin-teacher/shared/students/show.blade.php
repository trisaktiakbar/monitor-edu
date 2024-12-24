<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Student</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/students">Students</a></li>
                <li class="breadcrumb-item active">{{ $student->first_name . ' ' . $student->last_name }}</li>
            </ol>
        </nav>
    </div>

    <section class="section profile" style="min-height: 60vh">
        <div class="row">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">


                        @if ($student->photo)
                            <img style="width:100px; height:100px; object-position: center top"
                                src="{{ @asset(env('STORAGE_PATH') . '/profile/photo/' . $student->photo) }}"
                                class="rounded-circle object-cover">
                        @elseif ($student->gender === 'male')
                            <img style="width:100px; height:100px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg">
                        @else
                            <img style="width:100px; height:100px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg">
                        @endif

                        <h2>{{ $student->first_name . ' ' . $student->last_name }}</h2>
                        <h3>{{ $student->username }}</h3>
                    </div>
                </div>

            </div>
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">

                        <h3 class="card-title">Student Details</h3>

                        <div class="profile-overview">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">NISN</div>
                                <div class="col-lg-9 col-md-8">{{ $student->nisn ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">NIS</div>
                                <div class="col-lg-9 col-md-8">{{ $student->nis ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label ">Full Name</div>
                                <div class="col-lg-9 col-md-8">{{ $student->first_name . ' ' . $student->last_name }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Place of Birth</div>
                                <div class="col-lg-9 col-md-8">
                                    {{ $student->birth_place ?: '-' }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Date of Birth</div>
                                <div class="col-lg-9 col-md-8">
                                    {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d F Y') : '-' }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Gender</div>
                                <div class="col-lg-9 col-md-8 text-capitalize">{{ $student->gender }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Address</div>
                                <div class="col-lg-9 col-md-8">{{ $student->address ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Email</div>
                                <div class="col-lg-9 col-md-8">{{ $student->email ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Phone Number</div>
                                <div class="col-lg-9 col-md-8">{{ $student->phone_number ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Parent Name</div>
                                <div class="col-lg-9 col-md-8">{{ $student->parent_name ?: '-' }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Parent Phone Number</div>
                                <div class="col-lg-9 col-md-8">{{ $student->parent_phone_number ?: '-' }}</div>
                            </div>

                            <div class="row mt-4">
                                <div>
                                    <form action="/{{ Auth::user()->role }}/students/{{ $student->username }}/export"
                                        method="post">
                                        @csrf
                                        <button type="submit" class="btn btn-primary">Print Study Results</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-admin-teacher.shared.layout>
