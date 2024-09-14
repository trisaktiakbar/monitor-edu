<x-student.layout>
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-md-12">

            <x-student.account.nav-menu-account></x-student.account.nav-menu-account>

            <div class="card mb-4">
                <h5 class="card-header">Change Password</h5>

                <div class="card-body">
                    <form action="/student/change-password/update" id="formAccountSettings" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="mb-3 col-12">
                                <label for="old_password" class="form-label">Old Password</label>
                                <input class="form-control @error('old_password') is-invalid @enderror" type="password"
                                    id="old_password" name="old_password" placeholder="Old Password" />
                                @error('old_password')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="new_password" class="form-label">New Password</label>
                                <input class="form-control @error('new_password') is-invalid @enderror" type="password"
                                    id="new_password" name="new_password" placeholder="New Password" />
                                @error('new_password')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input class="form-control @error('confirm_password') is-invalid @enderror"
                                    type="password" id="confirm_password" name="confirm_password"
                                    placeholder="Confirm Password" />
                                @error('confirm_password')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-secondary" title="Back"><i
                                    class="bx bx-chevron-left"></i></button>
                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                        </div>
                    </form>
                </div>
                <!-- /Account -->
            </div>

        </div>
    </div>

</x-student.layout>

@if (session('success'))
    <div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertModalTitle">All changes were saved</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ session('success') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Ok</button>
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
