<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Recent Activity</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Recent Activity</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard" style="min-height: 65vh">

        <div class="row">
            <div class="col-md-8">
                <x-admin-teacher.shared.card-recent-activities
                    :limitless="true"></x-admin-teacher.shared.card-recent-activities>
            </div>
        </div>

    </section>

</x-admin-teacher.shared.layout>
