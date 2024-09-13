<x-student.layout>
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-md-12">

            <x-student.account.nav-menu-account></x-student.account.nav-menu-account>

            <div class="card mb-4">
                <h5 class="card-header">Profile Details</h5>

                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-4">
                        @if (Auth::user()->gender == 'male')
                            <img src="/assets/student/img/avatars/avatar-male.svg" alt="user-avatar"
                                class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        @else
                            <img src="/assets/student/img/avatars/avatar-female.svg" alt="user-avatar"
                                class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        @endif


                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" class="account-file-input" hidden
                                    accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                <i class="bx bx-reset d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                        </div>
                    </div>
                </div>
                <hr class="my-0" />
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="first_name" class="form-label">First Name</label>
                                <input class="form-control @error('first_name') is-invalid @enderror" type="text"
                                    id="first_name" name="first_name" placeholder="First Name" />
                                @error('first_name')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input class="form-control @error('last_name') is-invalid @enderror" type="text"
                                    name="last_name" id="last_name" placeholder="Last Name" value="" />
                                @error('last_name')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="birth_place" class="form-label">Birth Place</label>
                                <input class="form-control @error('birth_place') is-invalid @enderror" type="text"
                                    name="birth_place" id="birth_place" placeholder="Birth Place" value="" />
                                @error('birth_place')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="birth_date" class="form-label">Birth Date</label>
                                <input class="form-control @error('birth_date') is-invalid @enderror" type="date"
                                    name="birth_date" id="birth_date" placeholder="Birth Date" value="" />
                                @error('birth_date')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="gender" class="form-label">Gender</label>
                                <select id="gender" name="gender"
                                    class="select2 form-select @error('gender') is-invalid @enderror" required>
                                    <option disabled selected>-- Select Gender --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                                @error('gender')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror"
                                    id="address" name="address" placeholder="Address" />
                                @error('address')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control @error('email') is-invalid @enderror" type="text"
                                    id="email" name="email" value="" placeholder="Email" />
                                @error('email')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="phone_number">Phone Number</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">ID (+62)</span>
                                    <input type="phone" id="phone_number" name="phone_number"
                                        class="form-control @error('phone_number') is-invalid @enderror"
                                        placeholder="Phone Number" />
                                </div>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    id="username" name="username" placeholder="Username" />
                                @error('username')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="nis" class="form-label">NIS</label>
                                <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                    id="nis" name="nis" placeholder="NIS" />
                                @error('nis')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
                <!-- /Account -->
            </div>

        </div>
    </div>



</x-student.layout>
