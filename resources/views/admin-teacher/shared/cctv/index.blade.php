<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>CCTV</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/cctv">Monitor</a></li>
                <li class="breadcrumb-item active">CCTV</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard" style="min-height: 65vh">

        <div class="row">
            <div class="col-12">
                <button type="button" class="btn btn-primary mb-3 btn-sm" data-bs-toggle="modal"
                    data-bs-target="#addCCTVModal">
                    <i class="bi bi-plus-lg"></i>&ensp;Add CCTV
                </button>
            </div>
        </div>

        <div class="modal fade" id="addCCTVModal" tabindex="-1" aria-labelledby="addCCTVModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/{{ Auth::user()->role }}/cctv/store" method="post">
                        @csrf
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="addCCTVModalLabel">Add CCTV</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="CCTV Name">
                                <label for="name">CCTV Name</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-6">
                @forelse ($cctvs as $cctv)
                    <div class="card cursor-pointer" data-bs-toggle="modal"
                        data-bs-target="#cctv-{{ $cctv->id }}Modal">
                        <div class="card-body p-3">
                            <iframe class="bg-dark rounded w-100" src="http://127.0.0.1:8000/api/video-stream/"
                                frameborder="0" allowfullscreen>
                                Browser Anda tidak mendukung tag iframe.
                            </iframe>
                            <h4 class="card-title pb-0 pt-1 mb-0">{{ $cctv->name }}</h4>
                        </div>
                    </div>


                @empty
                @endforelse
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            Student Presence
                        </div>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>NIS</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($student_attendances as $student_attendance)
                                    <tr>
                                        <td>{{ $student_attendance->student->first_name . ' ' . $student_attendance->student->last_name }}
                                        </td>
                                        <td>{{ $student_attendance->student->nis }}</td>
                                        <td>{{ $student_attendance->student->studentClass->class_name }}</td>
                                        <td><span
                                                class="badge bg-success text-capitalize">{{ $student_attendance->status }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">Presence Statistic</div>
                        <div id="studentChartByGender" style="min-height: 400px;" class="echart"></div>

                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                echarts.init(document.querySelector("#studentChartByGender")).setOption({
                                    tooltip: {
                                        trigger: 'item'
                                    },
                                    legend: {
                                        top: '5%',
                                        left: 'center'
                                    },
                                    series: [{
                                        name: 'Status',
                                        type: 'pie',
                                        radius: ['40%', '70%'],
                                        avoidLabelOverlap: false,
                                        label: {
                                            show: false,
                                            position: 'center'
                                        },
                                        emphasis: {
                                            label: {
                                                show: true,
                                                fontSize: '18',
                                                fontWeight: 'bold'
                                            }
                                        },
                                        labelLine: {
                                            show: false
                                        },
                                        data: [{
                                                value: 2,
                                                name: 'Alpha'
                                            },
                                            {
                                                value: 31,
                                                name: 'Hadir'
                                            },
                                            {
                                                value: 1,
                                                name: 'Sakit'
                                            },
                                            {
                                                value: 4,
                                                name: 'Izin'
                                            },
                                        ]
                                    }]
                                });
                            });
                        </script>

                    </div>
                </div>
            </div>
        </div>



    </section>

    @forelse ($cctvs as $cctv)
        <div class="modal fade" id="cctv-{{ $cctv->id }}Modal" tabindex="-1"
            aria-labelledby="cctv-{{ $cctv->id }}ModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="cctv-{{ $cctv->id }}ModalLabel">{{ $cctv->name }}</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex h-100 w-100 justify-content-center">
                            <iframe class="bg-dark rounded w-100" src="http://127.0.0.1:8000/api/video-stream/"
                                frameborder="0" allowfullscreen>
                                Browser Anda tidak mendukung tag iframe.
                            </iframe>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse



</x-admin-teacher.shared.layout>
