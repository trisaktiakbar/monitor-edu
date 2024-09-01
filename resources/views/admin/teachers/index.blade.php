<x-admin.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Teachers</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-8">
                <div class="card recent-sales overflow-auto">
                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                                <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">Teachers <span>| Guru</span></h5>

                        <a href="/admin/teachers/new-teacher" class="btn btn-primary btn-sm mb-3"><i
                                class="bi bi-plus-lg"></i>&ensp;Add New Teacher</a>

                        <x-admin.table-teachers></x-admin.table-teachers>

                    </div>

                </div>



            </div>
            <div class="col-md-4">
                <x-admin.card-recent-activities></x-admin.card-recent-activities>
            </div>
    </section>

</x-admin.layout>
