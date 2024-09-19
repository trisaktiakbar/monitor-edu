<x-student.layout>
    <h5 class="fw-bold py-3 mb-3">
        <a href="/student" class="text-muted fw-light">Dashboard /</a>
        <span>To Do List</span>
    </h5>

    <div class="row">
        <div class="col-lg-9">
            <div class="card mb-4">
                <h5 class="card-header">To Do List</h5>

                <div class="card-body mb-0 pb-0">
                    <button type="button" class="btn btn-primary mb-0" data-bs-toggle="modal"
                        data-bs-target="#addToDoListModal">
                        + Add
                    </button>
                </div>


                <div class="card-body">
                    @forelse ($to_do_lists as $date => $to_do_list_items)
                        <div class="mb-4">
                            <p class="text-light fw-semibold mb-0 pb-0">
                                {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</p>
                            <div class="demo-inline-spacing">
                                <div class="list-group list-group-flush">
                                    @foreach ($to_do_list_items->sortBy('time') as $to_do_list_item)
                                        <label class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-2">
                                                    <input class="form-check-input me-1 to-do-list-checkbox"
                                                        type="checkbox" value="{{ $to_do_list_item->id }}"
                                                        {{ $to_do_list_item->status === 'completed' ? 'checked' : '' }} />
                                                    <div class="badge bg-label-primary" style="width: 48px">
                                                        {{ \Carbon\Carbon::parse($to_do_list_item->time)->format('H:i') }}
                                                    </div>
                                                    <div data-to-do-list="{{ $to_do_list_item->id }}"
                                                        class="to-do-list-text {{ $to_do_list_item->status === 'completed' ? 'text-decoration-line-through' : '' }}">
                                                        {{ $to_do_list_item->description }}</div>
                                                </div>
                                                <span class="badge bg-label-danger cursor-pointer btn-delete-to-do-list"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalToDoListItem{{ $to_do_list_item->id }}">
                                                    <i class="bx bx-trash"></i>
                                                </span>

                                            </div>
                                        </label>


                                        <div class="modal fade" id="modalToDoListItem{{ $to_do_list_item->id }}"
                                            tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="modalToDoListItem{{ $to_do_list_item->id }}Title">
                                                            Are you sure ?
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are sure you want to delete
                                                        <b>{{ $to_do_list_item->description }}</b> ?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary"
                                                            data-bs-dismiss="modal">
                                                            Close
                                                        </button>
                                                        <form
                                                            action="/student/to-do-lists/delete/{{ $to_do_list_item->id }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-3 text-center">No data has been added yet</p>
                    @endforelse
                </div>

            </div>

        </div>
    </div>

    <div class="modal fade" id="addToDoListModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addToDoListModalTitle">New To Do List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/student/to-do-lists/add" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col mb-3">
                                <label for="description" class="form-label">Description</label>
                                <input type="text" id="description" name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Description" value="{{ old('description') }}" required />
                                @error('description')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col mb-0">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" id="date" name="date"
                                    class="form-control @error('date') is-invalid @enderror" placeholder="Date"
                                    value="{{ old('date') }}" required />
                                @error('date')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col mb-0">
                                <label for="time" class="form-label">Time</label>
                                <input type="time" id="time" name="time"
                                    class="form-control @error('time') is-invalid @enderror" placeholder="Time"
                                    value="{{ old('time') }}" required />
                                @error('time')
                                    <div class="form-text text-danger text-start">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-student.layout>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.btn-delete-to-do-list', function(event) {
        event.preventDefault();
        event.stopPropagation();
    })

    $('.to-do-list-checkbox').on('change', function() {
        let isChecked = $(this).is(':checked');
        let id = $(this).val();

        let to_do_list_text = $(`.to-do-list-text[data-to-do-list="${id}"]`)

        if (isChecked) {
            to_do_list_text.addClass('text-decoration-line-through');
        } else {
            to_do_list_text.removeClass('text-decoration-line-through');
        }

        let formData = {
            status: isChecked ? 'completed' : 'not_completed',
            id: id,
        };

        $.ajax({
            url: '/student/to-do-lists/update',
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log('Success');
            },
            error: function(xhr) {
                console.log(xhr.responseJSON.message);
            }
        });
    });
</script>

@if ($errors->any())
    <script>
        const addToDoListModal = new bootstrap.Modal(document.getElementById('addToDoListModal'), {
            keyboard: false
        })

        addToDoListModal.show();
    </script>
@endif
