<x-guest.layout>
    <div class="container">
        <div style="min-height: 100vh" class="row justify-content-center align-items-center">
            <div class="col-sm-10 col-md-8 col-lg-6">
                <img class="w-100 mt-5 pt-5" src="/assets/guest/img/home.png" alt="">
            </div>

            <div class="offset-lg-1 col-lg-5">
                <div>
                    <h2 class="mb-4">Belajar-mengajar lebih efektif dengan solusi inovatif</h2>
                    <p class="lead">
                        Dengan fitur monitoring siswa yang inovatif, kami mendukung pengelolaan pendidikan dan
                        pembelajaran digital yang efektif.
                    </p>
                    <p class="lead mb-4">
                        Proses belajar-mengajar lebih inovatif dengan akses materi yang mudah dan terarah.
                    </p>
                    <a class="primary_btn" href="/about"><span class="fs-large">Learn More</span></a>

                    {{-- <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <a :href="route('logout')" class="btn btn-danger"
                            onclick="event.preventDefault();
                        this.closest('form').submit();">Log
                            Out</a>
                    </form> --}}

                </div>
            </div>
        </div>
    </div>
</x-guest.layout>
