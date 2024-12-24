<x-admin-teacher.shared.layout>

    <div class="pagetitle">
        <h1>Students</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/{{ Auth::user()->role }}/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Students</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">



        <div class="row">
            <div class="col-md-8">

                <div class="card recent-sales overflow-auto card-student-class"
                    data-student-class="{{ $student_class->slug }}">
                    <div class="filter">
                        <a class="icon" href="" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li>
                                <a class="dropdown-item cursor-pointer">
                                    View message example
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">{{ $student_class->class_name }} <span>| Messaging</span></h5>

                        <form action="/{{ Auth::user()->role }}/messaging/{{ $student_class->slug }}/send"
                            method="post">
                            @csrf

                            <div class="modal fade" id="sendBroadcastMessageModal" aria-hidden="true"
                                aria-labelledby="sendBroadcastMessageModalLabel" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="sendBroadcastMessageModalLabel">
                                                Send Whatsapp Broadcast Messages
                                            </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-floating">
                                                <textarea class="form-control" name="message_template" id="message_template" style="min-height: 200px"
                                                    placeholder="Message Template">Kepada Yth.
                                                Bapak/Ibu
                                                {nama_orang_tua_siswa}
                                                Selaku orang tua dari siswa:

                                                Nama : {nama_siswa}
                                                NIS : {nis_siswa}
                                                NISN : {nisn_siswa}
                                                Kelas : {kelas_siswa}

                                                Kami ingin menginformasikan bahwa kami telah memonitoring aktivitas dan perkembangan pembelajaran siswa tersebut sebagai bagian dari upaya kami untuk mendukung kemajuan akademik siswa. Untuk keterbukaan informasi akademik, berikut kami lampirkan tautan laporan aktivitas siswa yang bersangkutan dan tautan untuk memonitoring siswa di kelas IX 1.

                                                Tautan Laporan Hasil Studi:
                                                {tautan_laporan_hasil_studi}

                                                Demikian yang dapat kami sampaikan, atas perhatiannya kami ucapkan terima kasih.

                                                Makassar, 9 Desember 2024
                                                Admin SMKN 10 Makassar</textarea>
                                                <label for="floatingTextarea">Message Template</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button class="btn btn-primary" type="submit">
                                                <i class="bi bi-send"></i>&ensp;Send
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-primary mb-3" type="button"
                                data-bs-target="#sendBroadcastMessageModal" data-bs-toggle="modal">
                                <i class="bi bi-whatsapp"></i>&ensp;Send Broadcast Message
                            </button>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Student Name</th>
                                        <th scope="col">Parent Name</th>
                                        <th scope="col">Parent Phone Number</th>
                                        <th scope="col">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="check-all">
                                                <label class="form-check-label" for="check-all">Check All</label>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($student_class->student as $student)
                                        <tr>
                                            <td scope="row">{{ $loop->iteration }}</td>
                                            <td>{{ $student->first_name . ' ' . $student->last_name }}</td>
                                            <td>{{ $student->parent_name }}</td>
                                            <td>{{ $student->parent_phone_number }}</td>
                                            <td>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" name="students[]"
                                                        value="{{ $student->username }}"
                                                        {{ $student->parent_phone_number ?: 'disabled' }}>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </form>
                    </div>

                </div>





            </div>
            <div class="col-md-4">
                <x-admin-teacher.shared.card-recent-activities></x-admin-teacher.shared.card-recent-activities>
            </div>
    </section>

    <div class="modal fade" id="sendMessageStatusModal" tabindex="-1" aria-labelledby="sendMessageStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="sendMessageStatusModalLabel">Message Sent Successfully</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    The message you created has been sent successfully.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

</x-admin-teacher.shared.layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkAll = document.querySelector('#check-all');

        if (checkAll) {
            checkAll.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll(
                    'input.form-check-input[name="students[]"]:not([disabled])');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this
                        .checked;
                });
            });
        }
    });

    textarea_message_template = document.getElementById("message_template");
    textarea_message_template.value = textarea_message_template.value
        .split("\n")
        .map(line => line.trim())
        .join("\n");

    @if (session('status') && session('status') === 'success')
        new bootstrap.Modal(document.getElementById('sendMessageStatusModal')).show()
    @endif
</script>
