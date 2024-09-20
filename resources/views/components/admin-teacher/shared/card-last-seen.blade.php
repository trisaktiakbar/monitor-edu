@props(['users'])

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Last Seen <span>| Students</span></h5>

        <table class="w-100">
            @forelse ($users as $user)
                @if ($user->last_seen)
                    <tr>
                        <td>
                            <a href="#" class="fw-semibold py-3">
                                <div class="d-flex">
                                    <img class="rounded-pill object-cover me-3" src="/assets/admin/img/profile-img.jpg"
                                        alt="Trisakti Akbar" width="40" height="40">
                                    <p>{{ $user->first_name . ' ' . $user->last_name }}</p>
                                </div>
                            </a>
                        </td>
                        <td class="text-end text-secondary py-3">{{ $user->updated_at->diffForHumans() }}</td>
                    </tr>
                @endif
            @empty
                <p class="text-center py-3">Nothing active recently</p>
            @endforelse
        </table>
    </div>
</div>
