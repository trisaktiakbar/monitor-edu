<x-admin.layout>

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/profile">Account</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="card recent-sales overflow-auto">
            <div class="card-body">
                <form action="/admin/profile/update" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-sm-8 col-md-9 col-xxl-10">

                            <h5 class="card-title">Edit Profile</h5>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('first_name') is-invalid @enderror"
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
                                            <input type="text"
                                                class="form-control @error('last_name') is-invalid @enderror"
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
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <select class="form-select @error('gender') is-invalid @enderror"
                                                id="gender" name="gender" required>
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
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror" id="email"
                                                name="email" placeholder="Email"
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
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('username') is-invalid @enderror"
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
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <a href="/admin/dashboard" type="button" class="btn btn-outline-secondary"
                                        title="Back"><i class="bi bi-chevron-left"></i></a>
                                    <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4 col-md-3 col-xxl-2 order-first order-sm-last">
                            <h5 class="card-title">Photo</h5>

                            <label for="photo" class="w-100">
                                <div id="bgPreview"
                                    style=" background-image: url('{{ $profile->photo ? asset(env('STORAGE_PATH') . '/profile/photo/' . $profile->photo) : '/assets/admin/img/img.png' }}')"
                                    class="bg-cover border rounded mb-3 link-custom-hover cursor-pointer">

                                    <div class="custom-hover-overlay rounded overflow-hidden">
                                        <div class="bg-dark bg-opacity-50 d-flex align-items-center justify-content-center"
                                            style="height: 208px;">
                                            <p
                                                class="small text-white m-0 p-0 d-inline border border-white rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-eye-fill"></i>&ensp;Ganti Foto
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <div class="mb-3">
                                <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                    id="photo" name="photo" placeholder="Photo" onchange="loadImage(event)">

                                @error('photo')
                                    <div class="form-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>

    </section>

</x-admin.layout>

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
                    <a class="btn btn-primary" data-bs-dismiss="modal">Close</a>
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
