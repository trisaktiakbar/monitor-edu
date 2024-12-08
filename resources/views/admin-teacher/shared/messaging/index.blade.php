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
                                            Are you sure you want to send a broadcast message via WhatsApp to the
                                            student's
                                            parents?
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
</script>
