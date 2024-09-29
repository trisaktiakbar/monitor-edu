<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Teachers</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">


                    <div class="card-body">
                        <h5 class="card-title">Teachers <span>| Guru</span></h5>

                        @if (Auth::user()->role === 'admin')
                            <a href="/{{ Auth::user()->role }}/teachers/new-teacher"
                                class="btn btn-primary btn-sm mb-3">
                                <i class="bi bi-plus-lg"></i>&ensp;Add New Teacher
                            </a>
                        @endif
                        <x-admin-teacher.shared.table-teachers></x-admin-teacher.shared.table-teachers>

                    </div>

                </div>



            </div>
            <div class="col-md-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>
            </div>
    </section>

</x-admin-teacher.shared.layout>
