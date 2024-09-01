<x-student.layout>
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-md-12">

            <x-student.account.nav-menu-account></x-student.account.nav-menu-account>

            <div class="card mb-4">
                <h5 class="card-header">Change Password</h5>

                <div class="card-body">
                    <form id="formAccountSettings" method="POST" onsubmit="return false">
                        <div class="row">
                            <div class="mb-3 col-12">
                                <label for="firstName" class="form-label">Old Password</label>
                                <input class="form-control" type="password" id="old_password" name="old_password"
                                    placeholder="Old Password" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="lastName" class="form-label">New Password</label>
                                <input class="form-control" type="password" id="new_password" name="new_password"
                                    placeholder="New Password" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="lastName" class="form-label">Confirm Password</label>
                                <input class="form-control" type="password" id="confirm_password"
                                    name="confirm_password" placeholder="Confirm Password" />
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
