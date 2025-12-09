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

        <form action="" method="get" id="form-filter">

            <div class="card">

                <div class="card-body">
                    <div class="card-title">
                        Tanggal
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" id="date" name="date"
                            value="{{ request()->get('date') }}">
                        <label for="date">Tanggal</label>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Apply</button>
                    </div>
                </div>
            </div>


        </form>

        <div class="row">
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            CCTV
                        </div>

                        <button type="button" class="btn btn-primary mb-3 btn-sm" data-bs-toggle="modal"
                            data-bs-target="#addCCTVModal">
                            <i class="bi bi-plus-lg"></i>&ensp;Add CCTV
                        </button>


                        <div class="modal fade" id="addCCTVModal" tabindex="-1" aria-labelledby="addCCTVModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="/{{ Auth::user()->role }}/cctv/{{ $student_class->slug }}/store"
                                        method="post">
                                        @csrf
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="addCCTVModalLabel">Add CCTV</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="cctv_name"
                                                    name="cctv_name" placeholder="CCTV Name" required>
                                                <label for="name">CCTV Name</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="cctv_source"
                                                    name="cctv_source" placeholder="CCTV Source" required>
                                                <label for="name">CCTV Source</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @forelse ($cctvs as $cctv)
                            <hr>
                            <div class="py-3">
                                <div>

                                    <iframe style="aspect-ratio: 16/9;"
                                        class="bg-dark rounded cursor-pointer ratio ratio-16x9" data-bs-toggle="modal"
                                        data-bs-target="#cctv{{ $cctv->id }}Modal" src="{{ $cctv->source }}"
                                        frameborder="0" allowfullscreen>
                                        Browser Anda tidak mendukung tag iframe.
                                    </iframe>

                                    <div class="d-flex align-items-center justify-content-between">
                                        <h4 class="card-title pb-0 pt-1 mb-0 cursor-pointer" data-bs-toggle="modal"
                                            data-bs-target="#cctv{{ $cctv->id }}Modal">{{ $cctv->name }}</h4>

                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteCCTV{{ $cctv->id }}Modal">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                    <div class="modal fade" id="cctv{{ $cctv->id }}Modal" tabindex="-1"
                                        aria-labelledby="cctv{{ $cctv->id }}ModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-fullscreen">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5"
                                                        id="cctv{{ $cctv->id }}ModalLabel">{{ $cctv->name }}
                                                    </h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="d-flex h-100 w-100 justify-content-center">
                                                        <iframe class="bg-dark rounded w-100"
                                                            src="{{ $cctv->source }}" frameborder="0"
                                                            allowfullscreen>
                                                            Browser Anda tidak mendukung tag iframe.
                                                        </iframe>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="deleteCCTV{{ $cctv->id }}Modal" tabindex="-1"
                                        aria-labelledby="deleteCCTV{{ $cctv->id }}ModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5"
                                                        id="deleteCCTV{{ $cctv->id }}ModalLabel">Are You Sure?
                                                    </h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete CCTV <b>{{ $cctv->name }}</b>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <form
                                                        action="/{{ Auth::user()->role }}/cctv/{{ $student_class->slug }}/destroy/{{ $cctv->id }}"
                                                        method="post">
                                                        @method('delete')
                                                        @csrf

                                                        <button type="submit" class="btn btn-danger"><i
                                                                class="bi bi-trash"></i>&ensp;Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>


                        @empty
                        @endforelse
                    </div>
                </div>


            </div>

            <div class="col-lg-6">

                @foreach ($course_day_times as $course_day_time)
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">
                                Student Presence
                            </div>

                            <table>
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th>&ensp;:&ensp;</th>
                                    <th>{{ $course_day_time->course?->title ?: '-' }}</th>
                                </tr>
                                <tr>
                                    <th>Hari</th>
                                    <th>&ensp;:&ensp;</th>
                                    <th>{{ $course_day_time->day ?: '-' }}</th>
                                </tr>
                                <tr>
                                    <th>Jam</th>
                                    <th>&ensp;:&ensp;</th>
                                    <th>
                                        {{ $course_day_time->start_time ? \Carbon\Carbon::parse($course_day_time->start_time)->format('H:i') : '-' }}
                                        -
                                        {{ $course_day_time->end_time ? \Carbon\Carbon::parse($course_day_time->end_time)->format('H:i') : '-' }}
                                    </th>
                                </tr>

                            </table>
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($student_attendances->whereBetween('datetime', [$date . ' ' . $course_day_time->start_time, $date . ' ' . $course_day_time->end_time]) as $student_attendance) --}}
                                    @php
                                        $jumlah_hadir = 0;
                                        $jumlah_tidak_hadir = 0;
                                    @endphp
                                    @foreach ($student_class->student as $student)
                                        <tr>
                                            <td>
                                                {{ $student?->first_name . ' ' . $student?->last_name }}
                                            </td>
                                            <td>
                                                {{ $student?->studentClass?->class_name ?: '-' }}
                                            </td>
                                            <td>
                                                @if (
                                                    $student?->studentAttendance
                                                        ?->whereBetween('datetime', [
                                                            $date . ' ' . $course_day_time->start_time,
                                                            $date . ' ' . $course_day_time->end_time,
                                                        ])->count() > 2)
                                                    @php
                                                        $jumlah_hadir++;
                                                    @endphp
                                                    Hadir
                                                @else
                                                    @php
                                                        $jumlah_tidak_hadir++;
                                                    @endphp
                                                    Tidak Hadir
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="card-title">Presence Statistic</div>

                            <div id="presenceStatistic{{ $course_day_time->id }}" style="min-height: 400px;"
                                class="echart"></div>

                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    echarts.init(document.querySelector("#presenceStatistic{{ $course_day_time->id }}")).setOption({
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
                                                    value: {{ $jumlah_tidak_hadir }},
                                                    name: 'Tidak Hadir'
                                                },
                                                {
                                                    value: {{ $jumlah_hadir }},
                                                    name: 'Hadir'
                                                },
                                            ]
                                        }]
                                    });
                                });
                            </script>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>



    </section>



</x-admin-teacher.shared.layout>

<script>
    const video = document.getElementById('video');

    navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false
        })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Gagal akses kamera:", err);
        });
</script>
