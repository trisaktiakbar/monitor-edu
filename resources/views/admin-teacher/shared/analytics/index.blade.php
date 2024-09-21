<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Analytics</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">{{ $student_class->class_name }}</a></li>
                <li class="breadcrumb-item active">Analytics</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="row">
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Modules & Tasks <span>| By Course</span></h5>

                        <x-admin-teacher.shared.column-chart :id="'modulesTasksChart'" :data="$modulesTasksChartData['data']"
                            :labels="$modulesTasksChartData['labels']"></x-admin-teacher.shared.column-chart>
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Number of Contents <span>| All Courses</span></h5>

                        <x-admin-teacher.shared.doughnut-chart :id="'numberOfContentsChart'"
                            :data="$numberOfContentsChartData"></x-admin-teacher.shared.doughnut-chart>

                    </div>

                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Student Activity Points</h5>

                        <x-admin-teacher.shared.radial-bar-chart :id="'studentActivityPointsStatisticChart'" :data="[
                            min($studentActivityPointsChartData['data']),
                            round(
                                array_sum($studentActivityPointsChartData['data']) /
                                    count($studentActivityPointsChartData['data']),
                            ),
                            max($studentActivityPointsChartData['data']),
                        ]" :labels="['Min', 'Average', 'Max']"
                            :centeredData="[
                                'label' => 'Average',
                                'value' => round(
                                    array_sum($studentActivityPointsChartData['data']) /
                                        count($studentActivityPointsChartData['data']),
                                ),
                            ]"></x-admin-teacher.shared.radial-bar-chart>
                    </div>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="filter">
                        <button class="btn btn-outline-primary btn-sm mx-3" data-bs-toggle="modal"
                            data-bs-target="#modalDialogScrollable">Show All</button>

                        <div class="modal fade" id="modalDialogScrollable" tabindex="-1" style="z-index:99999">
                            <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Student Activity Points</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <x-admin-teacher.shared.horizontal-bar-chart :id="'AllStudentsActivityPointsChart'"
                                            :data="$studentActivityPointsChartData['data']"
                                            :labels="$studentActivityPointsChartData['labels']"></x-admin-teacher.shared.horizontal-bar-chart>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">

                        <h5 class="card-title">Most Active Students</h5>

                        <x-admin-teacher.shared.horizontal-bar-chart :id="'mostActiveStudentsChart'" :data="array_slice($studentActivityPointsChartData['data'], 0, 10)"
                            :labels="array_slice($studentActivityPointsChartData['labels'], 0, 10)"></x-admin-teacher.shared.horizontal-bar-chart>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Student Statistic <span>| by Gender</span></h5>

                        <x-admin-teacher.shared.doughnut-chart :id="'studentStatisticByGenderChart'"
                            :data="[
                                ['value' => $students->where('gender', 'female')->count(), 'name' => 'Female'],
                                ['value' => $students->where('gender', 'male')->count(), 'name' => 'Male'],
                            ]"></x-admin-teacher.shared.doughnut-chart>

                    </div>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Student Attendance</h5>

                        <x-admin-teacher.shared.pie-chart id="studentAttendanceChart"
                            :data="[
                                [
                                    'name' => 'Present',
                                    'value' => 30,
                                ],
                                [
                                    'name' => 'Absent',
                                    'value' => 3,
                                ],
                                [
                                    'name' => 'Excused',
                                    'value' => 2,
                                ],
                                [
                                    'name' => 'Sick',
                                    'value' => 4,
                                ],
                            ]"></x-admin-teacher.shared.pie-chart>

                    </div>
                </div>
            </div>
        </div>



    </section>

</x-admin-teacher.shared.layout>
