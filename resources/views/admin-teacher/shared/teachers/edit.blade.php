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

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">
                        <h5 class="card-title">Edit Teacher</h5>

                        <form action="/{{ Auth::user()->role }}/teachers/update/{{ $teacher->username }}"
                            method="post">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('first_name') is-invalid @enderror"
                                                id="first_name" name="first_name" placeholder="First Name"
                                                value="{{ old('first_name', $teacher->first_name) }}">
                                            <label for="first_name">First Name</label>
                                            @error('first_name')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('last_name') is-invalid @enderror"
                                                id="last_name" name="last_name" placeholder="Last Name"
                                                value="{{ old('last_name', $teacher->last_name) }}">
                                            <label for="last_name">Last Name</label>
                                            @error('last_name')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <select class="form-select @error('gender') is-invalid @enderror"
                                                id="gender" name="gender">
                                                <option value="" disabled
                                                    {{ !old('gender', $teacher->gender) ? 'selected' : '' }}>
                                                    -- Select Gender --
                                                </option>
                                                <option value="male"
                                                    {{ old('gender', $teacher->gender) == 'male' ? 'selected' : '' }}>
                                                    Male
                                                </option>
                                                <option value="female"
                                                    {{ old('gender', $teacher->gender) == 'female' ? 'selected' : '' }}>
                                                    Female
                                                </option>
                                            </select>
                                            <label for="teacher">Gender</label>
                                            @error('gender')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror" id="email"
                                                name="email" placeholder="Email"
                                                value="{{ old('email', $teacher->email) }}">
                                            <label for="email">Email</label>
                                            @error('email')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('username') is-invalid @enderror"
                                                id="username" name="username" placeholder="Username"
                                                value="{{ old('username', $teacher->username) }}">
                                            <label for="username">Username</label>
                                            @error('username')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <a href="/{{ Auth::user()->role }}/teachers" type="button"
                                        class="btn btn-outline-secondary" title="Back"><i
                                            class="bi bi-chevron-left"></i></a>
                                    <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>



            </div>
            <div class="col-md-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>
            </div>
    </section>

</x-admin-teacher.shared.layout>
