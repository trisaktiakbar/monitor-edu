<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/profile">Account</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/profile">Settings</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="card recent-sales overflow-auto">
            <div class="card-body pt-3">

                <x-admin-teacher.shared.settings-nav-tabs></x-admin-teacher.shared.settings-nav-tabs>

                <form action="/{{ Auth::user()->role }}/profile/update" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <div class="d-flex align-items-center gap-4">
                                    <label for="photo">
                                        @if (Auth::user()->photo)
                                            <img id="imgPreview"
                                                src="{{ asset(env('STORAGE_PATH') . '/profile/photo/' . $profile->photo) }}"
                                                alt="{{ $profile->first_name . ' ' . $profile->last_name }}"
                                                style="width:90px; height:90px; object-position:center top"
                                                class="object-cover rounded">
                                        @elseif(Auth::user()->gender === 'male')
                                            <img id="imgPreview"
                                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg"
                                                alt="{{ $profile->first_name . ' ' . $profile->last_name }}"
                                                style="width:90px; height:90px; object-position:center top"
                                                class="object-cover rounded">
                                        @else
                                            <img id="imgPreview"
                                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                                alt="{{ $profile->first_name . ' ' . $profile->last_name }}"
                                                style="width:90px; height:90px; object-position:center top"
                                                class="object-cover rounded">
                                        @endif
                                    </label>
                                    <div>
                                        <div class="d-flex mb-3 gap-2">
                                            <label for="photo" class="btn btn-primary btn-sm">
                                                Upload New Photo
                                            </label>
                                            <button id="btn-reset" type="button"
                                                class="btn btn-outline-secondary btn-sm">
                                                Reset
                                            </button>
                                        </div>
                                        <p class="text-secondary mb-0 pb-0">
                                            Allowed JPG, JPEG, or PNG
                                        </p>
                                    </div>
                                </div>

                                <input type="checkbox" name="reset" id="reset" hidden>
                                <input type="file" id="photo" name="photo" onchange="loadImage(event)" hidden>

                                @error('photo')
                                    <div class="form-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name" placeholder="First Name"
                                        value="{{ old('first_name', $profile->first_name) }}">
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
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name" placeholder="Last Name"
                                        value="{{ old('last_name', $profile->last_name) }}">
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('birth_place') is-invalid @enderror" id="birth_place"
                                        name="birth_place" placeholder="First Name"
                                        value="{{ old('birth_place', $profile->birth_place) }}">
                                    <label for="birth_place">Birth Place</label>
                                    @error('birth_place')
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
                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                        id="birth_date" name="birth_date" placeholder="Last Name"
                                        value="{{ old('birth_date', $profile->birth_date) }}">
                                    <label for="birth_date">Birth Date</label>
                                    @error('birth_date')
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
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender"
                                        name="gender" required>
                                        <option value="male"
                                            {{ old('gender', $profile->gender) === 'male' ? 'selected' : '' }}>
                                            Male
                                        </option>
                                        <option value="female"
                                            {{ old('gender', $profile->gender) === 'female' ? 'selected' : '' }}>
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="address" name="address" placeholder="First Name"
                                        value="{{ old('address', $profile->address) }}">
                                    <label for="address">Address</label>
                                    @error('address')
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
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" placeholder="Email"
                                        value="{{ old('email', $profile->email) }}">
                                    <label for="email">Email</label>
                                    @error('email')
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
                                    <input type="tel"
                                        class="form-control @error('phone_number') is-invalid @enderror"
                                        id="phone_number" name="phone_number" placeholder="phone_number"
                                        value="{{ old('phone_number', $profile->phone_number) }}">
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('username') is-invalid @enderror"
                                        id="username" name="username" placeholder="Username"
                                        value="{{ old('username', $profile->username) }}">
                                    <label for="username">Username</label>
                                    @error('username')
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
                                    <input type="text" class="form-control @error('nip') is-invalid @enderror"
                                        id="nip" name="nip" placeholder="nip"
                                        value="{{ old('nip', $profile->nip) }}">
                                    <label for="nip">NIP</label>
                                    @error('nip')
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
                            <a href="/{{ Auth::user()->role }}/dashboard" type="button"
                                class="btn btn-outline-secondary" title="Back"><i
                                    class="bi bi-chevron-left"></i></a>
                            <button type="submit" class="btn btn-primary" title="Submit">Save Changes</button>
                        </div>
                    </div>





                </form>
            </div>

        </div>

    </section>

</x-admin-teacher.shared.layout>

@if (session('success'))
    <div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="alertModalLabel">Changes saved successfully</h1>
                    <a class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body">
                    All changes were saved successfully
                </div>
                <div class="modal-footer">
                    <a class="btn btn-primary" data-bs-dismiss="modal">Ok</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const alertModal = new bootstrap.Modal(document.getElementById('alertModal'), {
            keyboard: false
        })

        alertModal.show();
    </script>
@endif

<script>
    $('#photo').on('change', () => {
        $('#reset').prop('checked', false);
    })
    $('#btn-reset').on('click', function() {
        $('#photo').val('');
        $('#reset').prop('checked', true);
        @if (Auth::user()->gender === 'female')
            $('#imgPreview').attr('src', '/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg');
        @else
            $('#imgPreview').attr('src', '/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg');
        @endif
    })
</script>
