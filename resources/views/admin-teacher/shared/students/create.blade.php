<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/students">Students</a></li>
                <li class="breadcrumb-item active">New Student</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">
                        <h5 class="card-title">New Students</h5>

                        <form action="/{{ Auth::user()->role }}/students/store" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control input-number @error('nis') is-invalid @enderror"
                                                id="nis" name="nis" placeholder="First Name"
                                                value="{{ old('nis') }}" required>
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
                                                class="form-control input-number @error('nisn') is-invalid @enderror"
                                                id="nisn" name="nisn" placeholder="Last Name"
                                                value="{{ old('nisn') }}">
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
                                                value="{{ old('first_name') }}" required>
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
                                                value="{{ old('last_name') }}">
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
                                                <option value="" disabled {{ !old('gender') ? 'selected' : '' }}>
                                                    -- Select Gender --
                                                </option>
                                                <option value="male"
                                                    {{ old('gender') === 'male' ? 'selected' : '' }}>
                                                    Male
                                                </option>
                                                <option value="female"
                                                    {{ old('gender') === 'female' ? 'selected' : '' }}>
                                                    Female
                                                </option>
                                            </select>
                                            <label for="gender">Gender</label>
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
                                            <select class="form-select @error('student_class') is-invalid @enderror"
                                                id="student_class" name="student_class" required>
                                                <option value="" disabled
                                                    {{ !request()->get('class') ? 'selected' : '' }}>
                                                    -- Select Class --
                                                </option>
                                                @foreach ($student_classes as $student_class)
                                                    <option value="{{ $student_class->slug }}"
                                                        {{ old('student_class') === $student_class->slug ? 'selected' : (request()->get('class') === $student_class->slug ? 'selected' : '') }}>
                                                        {{ $student_class->class_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="student_class">Class</label>
                                            @error('student_class')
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
                                                value="{{ old('phone_number') }}" required>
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
                                                class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" placeholder="Email"
                                                value="{{ old('email') }}">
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
                                                value="{{ old('parent_name') }}" required>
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
                                                value="{{ old('parent_phone_number') }}" required>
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
                                                value="{{ old('username') }}" required>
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
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="password" name="password" placeholder="Password"
                                                value="{{ old('password') }}" required>
                                            <label for="password">Password</label>
                                            @error('password')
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
                                            <input type="password"
                                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                                id="password_confirmation" name="password_confirmation"
                                                placeholder="Confirm Password"
                                                value="{{ old('password_confirmation') }}" required>
                                            <label for="password_confirmation">Confirm Password</label>
                                            @error('password_confirmation')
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
        </div>
    </section>

</x-admin-teacher.shared.layout>
