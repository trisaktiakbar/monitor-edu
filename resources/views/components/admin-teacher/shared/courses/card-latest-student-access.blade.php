@props(['latest_student_accesses'])

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Latest Student Access</h5>

        <table class="w-100">
            @forelse ($latest_student_accesses as $latest_student_access)
                <tr>
                    <td style="vertical-align: middle">
                        <a href="#" class="fw-semibold py-3 d-block">
                            <div class="d-flex align-items-center">
                                <div>
                                    <img class="rounded-pill object-cover me-3" src="/assets/admin/img/profile-img.jpg"
                                        alt="Trisakti Akbar" width="40" height="40">
                                </div>
                                <p class="my-0 py-0">
                                    {{ $latest_student_access->student->first_name . ' ' . $latest_student_access->student->last_name }}
                                </p>
                            </div>
                        </a>
                    </td>
                    <td class="text-end text-secondary" style="vertical-align: middle">
                        <small>{{ $latest_student_access->updated_at->diffForHumans() }}</small>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center py-3">No students have accessed this class</td>
                </tr>
            @endforelse
        </table>
    </div>
</div>
