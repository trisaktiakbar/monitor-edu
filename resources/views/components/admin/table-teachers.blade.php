<div class="overflow-x-auto">
    <table class="table table-borderless datatable">
        <thead>
            <tr>
                <th scope="col">Photo</th>
                <th scope="col">Name</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Last Active</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $teacher)
                <tr class="text-nowrap">
                    <td style="vertical-align: middle">

                        @if ($teacher->gender === 'male')
                            <img style="width:40px; height:40px" src="/assets/admin/img/icons/avatar-male.svg"
                                alt="">
                        @else
                            <img style="width:40px; height:40px" src="/assets/admin/img/icons/avatar-female.svg"
                                alt="">
                        @endif

                    </td>
                    <td style="vertical-align: middle">{{ $teacher->first_name . ' ' . $teacher->last_name }}</td>
                    <td style="vertical-align: middle">{{ $teacher->username }}</td>
                    <td style="vertical-align: middle">{{ $teacher->email }}</td>
                    <td style="vertical-align: middle">{{ $teacher->last_seen }}</td>
                    <td style="vertical-align: middle">
                        <a href="/admin/teachers/edit/{{ $teacher->username }}"
                            class="btn btn-warning btn-sm text-white my-1" title="Edit"><i
                                class="bi bi-pencil-fill"></i></a>
                        <button type="button" class="btn btn-danger btn-sm my-1" title="Delete" data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $teacher->id }}">
                            <i class="bi bi-trash3-fill"></i>
                        </button>

                        <div class="modal fade" id="deleteModal{{ $teacher->id }}" tabindex="-1"
                            aria-labelledby="deleteModal{{ $teacher->id }}Label" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="deleteModal{{ $teacher->id }}Label">Are You
                                            Sure
                                        </h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body lh-lg">
                                        Are you sure you want to delete teacher with username
                                        <b>{{ $teacher->username }}</b>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <form action="/admin/teachers/delete/{{ $teacher->username }}" method="post">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>

            @empty
            @endforelse

        </tbody>
    </table>
</div>
