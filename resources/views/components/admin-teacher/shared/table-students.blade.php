@props(['students'])

<table class="table table-borderless datatable">
    <thead>
        <tr>
            <th scope="col">Photo</th>
            <th scope="col">Name</th>
            <th scope="col">Class</th>
            <th scope="col">Username</th>
            <th scope="col">Last Active</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($students as $student)
            <tr>
                <td style="vertical-align: middle">
                    <a class="text-dark" href="/{{ Auth::user()->role }}/students/show/{{ $student->username }}">

                        @if ($student->photo)
                            <img style="width:40px; height:40px; object-position: center top"
                                src="{{ @asset(env('STORAGE_PATH') . '/profile/photo/' . $student->photo) }}"
                                class="rounded-circle object-cover">
                        @elseif ($student->gender === 'male')
                            <img style="width:40px; height:40px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-male.svg" class="rounded-circle">
                        @else
                            <img style="width:40px; height:40px"
                                src="/assets/{{ Auth::user()->role }}/img/icons/avatar-female.svg"
                                class="rounded-circle">
                        @endif
                    </a>
                </td>
                <td style="vertical-align: middle">
                    <a class="text-dark" href="/{{ Auth::user()->role }}/students/show/{{ $student->username }}">
                        {{ $student->first_name . ' ' . $student->last_name }}
                    </a>
                </td>
                <td style="vertical-align: middle">{{ $student->studentClass->class_name }}</td>
                <td style="vertical-align: middle">
                    <a class="text-dark" href="/{{ Auth::user()->role }}/students/show/{{ $student->username }}">
                        {{ $student->username }}
                    </a>
                </td>
                <td style="vertical-align: middle" class="text-center">
                    {{ $student->last_seen ? \Carbon\Carbon::parse($student->last_seen)->diffForHumans() : '-' }}</td>
                <td style="vertical-align: middle">

                    @if (Auth::user()->role === 'teacher')
                        <a href="/{{ Auth::user()->role }}/students/show/{{ $student->username }}"
                            class="btn btn-primary btn-sm text-white my-1" title="Edit"><i
                                class="bi bi-eye-fill"></i>&ensp;Detail</a>
                    @elseif (Auth::user()->role === 'admin')
                        <a href="/{{ Auth::user()->role }}/students/edit/{{ $student->username }}"
                            class="btn btn-warning btn-sm text-white my-1" title="Edit"><i
                                class="bi bi-pencil-fill"></i></a>
                        <button type="button" class="btn btn-danger btn-sm my-1" title="Delete" data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $student->id }}">
                            <i class="bi bi-trash3-fill"></i>
                        </button>

                        <div class="modal fade" id="deleteModal{{ $student->id }}" tabindex="-1"
                            aria-labelledby="deleteModal{{ $student->id }}Label" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="deleteModal{{ $student->id }}Label">
                                            Are You Sure ?
                                        </h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body lh-lg">
                                        Are you sure you want to delete student with username
                                        <b>{{ $student->username }}</b>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <form
                                            action="/{{ Auth::user()->role }}/students/delete/{{ $student->username }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </td>
            </tr>
        @empty
        @endforelse

    </tbody>
</table>
