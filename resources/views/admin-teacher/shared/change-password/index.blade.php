<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/profile">Account</a></li>
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/profile">Settings</a></li>
                <li class="breadcrumb-item active">Change Password</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="card recent-sales overflow-auto">
            <div class="card-body pt-3">

                <x-admin-teacher.shared.settings-nav-tabs></x-admin-teacher.shared.settings-nav-tabs>

                <form action="/{{ Auth::user()->role }}/change-password/update" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')



                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="password"
                                        class="form-control @error('old_password') is-invalid @enderror"
                                        id="old_password" name="old_password" placeholder="Old Password"
                                        value="{{ old('old_password') }}">
                                    <label for="old_password">Old Password</label>
                                    @error('old_password')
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
                                        class="form-control @error('new_password') is-invalid @enderror"
                                        id="new_password" name="new_password" placeholder="Old Password"
                                        value="{{ old('new_password') }}">
                                    <label for="new_password">New Password</label>
                                    @error('new_password')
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
                                        class="form-control @error('confirm_password') is-invalid @enderror"
                                        id="confirm_password" name="confirm_password" placeholder="Old Password"
                                        value="{{ old('confirm_password') }}">
                                    <label for="confirm_password">Confirm Password</label>
                                    @error('confirm_password')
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
                                class="btn btn-outline-secondary" title="Back"><i class="bi bi-chevron-left"></i></a>
                            <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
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
                    Password changes were saved successfully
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
        @if (Auth::user()->gender === 'male')
            $('#imgPreview').attr('src', '/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg');
        @else
            $('#imgPreview').attr('src', '/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg');
        @endif
    })
</script>
