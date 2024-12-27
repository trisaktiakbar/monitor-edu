<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/students">Students</a></li>
                <li class="breadcrumb-item active">{{ $student->first_name . ' ' . $student->last_name }}</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">
                        <h5 class="card-title">Edit Student</h5>

                        <form action="/{{ Auth::user()->role }}/students/update/{{ $student->username }}"
                            method="post">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('nis') is-invalid @enderror" id="nis"
                                                name="nis" placeholder="First Name" required
                                                value="{{ old('nis', $student->nis) }}">
                                            <label for="nis">NIS</label>
                                            @error('nis')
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
                                                class="form-control @error('nisn') is-invalid @enderror" id="nisn"
                                                name="nisn" placeholder="Last Name" required
                                                value="{{ old('nisn', $student->nisn) }}">
                                            <label for="nisn">NISN</label>
                                            @error('nisn')
                                                <div class="form-text text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('first_name') is-invalid @enderror"
                                                id="first_name" name="first_name" placeholder="First Name"
                                                value="{{ old('first_name', $student->first_name) }}">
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
                                                value="{{ old('last_name', $student->last_name) }}">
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
                                                    {{ old('gender', $student->gender) !== 'male' && old('gender', $student->gender) !== 'female' ? 'selected' : '' }}>
                                                    --- Select Gender ---
                                                </option>

                                                <option value="male"
                                                    {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>
                                                    Male
                                                </option>
                                                <option value="female"
                                                    {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>
                                                    Female
                                                </option>

                                            </select>
                                            <label for="student">Gender</label>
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
                                            <input type="tel"
                                                class="form-control @error('phone_number') is-invalid @enderror"
                                                id="phone_number" name="phone_number" placeholder="phone_number"
                                                value="{{ old('phone_number', $student->phone_number) }}">
                                            <label for="phone_number">Phone Number</label>
                                            @error('phone_number')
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
                                                value="{{ old('email', $student->email) }}">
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
                                                class="form-control @error('parent_name') is-invalid @enderror"
                                                id="parent_name" name="parent_name" placeholder="parent_name"
                                                value="{{ old('parent_name', $student->parent_name) }}">
                                            <label for="parent_name">Parent Name</label>
                                            @error('parent_name')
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
                                            <input type="tel"
                                                class="form-control @error('parent_phone_number') is-invalid @enderror"
                                                id="parent_phone_number" name="parent_phone_number"
                                                placeholder="parent_phone_number"
                                                value="{{ old('parent_phone_number', $student->parent_phone_number) }}">
                                            <label for="parent_phone_number">Parent Phone Number</label>
                                            @error('parent_phone_number')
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
                                                value="{{ old('username', $student->username) }}">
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
                                    <a href="/{{ Auth::user()->role }}/students" type="button"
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
