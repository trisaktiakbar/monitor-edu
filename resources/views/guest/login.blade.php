<x-guest.layout>
    <div class="container">
        <div style="min-height: 100vh" class="row justify-content-center align-items-center">
            <div class="d-none d-lg-block col-md-8 col-lg-6">
                <img class="w-100 mt-5 pt-5" src="/assets/guest/img/login.svg" alt="">
            </div>

            <div class="offset-lg-2 col-8 col-md-6 col-lg-4">
                <div class="text-center">
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8">
                            <img class="w-50" src="/assets/guest/img/avatar.svg" alt="" srcset="">
                        </div>
                    </div>
                    <div class="mb-4 py-1">
                        <h4 class="text-secondary fw-normal">Log Into</h4>
                        <h2 class="text-purple fw-light mb-3">Monitor<span class="text-blue">Edu</span>System</h2>
                    </div>
                </div>

                <form action="{{ route('login') }}" method="post">
                    @csrf

                    <div class="input-group input-group-login mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text pl-4"><i class="fa fa-user" aria-hidden="true"></i></span>
                        </div>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Username"
                            value="{{ old('username') }}" required>
                    </div>

                    <div class="input-group input-group-login mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text pl-4"><i class="fa fa-user" aria-hidden="true"></i></span>
                        </div>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Password" value="{{ old('password') }}" required>
                    </div>

                    <button type="submit" class="genric-btn purple circle small w-100 mt-2">
                        <h4 class="py-0 my-0 font-weight-light py-1 my-1">Log In</h4>
                    </button>

                    @error('username')
                        <div style="z-index: 10000" class="modal fade" id="alertModal" tabindex="-1"
                            aria-labelledby="alertModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="alertModalLabel">Login Failed</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Please check your username and password and try again !
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn genric-btn circle btn-outline-danger"
                                            data-dismiss="modal">
                                            <i class="fa fa-times small"></i>&ensp;<span
                                                class="font-weight-bold">Close</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @enderror

                </form>
            </div>
        </div>
    </div>

</x-guest.layout>

<script>
    $('#alertModal').modal('show');
</script>
