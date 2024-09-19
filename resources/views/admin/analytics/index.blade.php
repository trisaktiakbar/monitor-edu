<x-admin.layout>

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/profile">Account</a></li>
                <li class="breadcrumb-item"><a href="/admin/profile">Settings</a></li>
                <li class="breadcrumb-item active">Change Password</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="row">
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Modules & Tasks <span>| By Course</span></h5>

                        <x-admin.column-chart :id="'modulesTasksChart'" :data="[
                            [
                                'name' => 'Modules',
                                'data' => [44, 55, 57],
                            ],
                            [
                                'name' => 'Tasks',
                                'data' => [76, 85, 101],
                            ],
                        ]"
                            :labels="['Pemrograman Mobile', 'Pemrograman Web', 'Analisis Data']"></x-admin.column-chart>
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Number of Contents</h5>


                    </div>

                </div>
            </div>
        </div>

    </section>

</x-admin.layout>
