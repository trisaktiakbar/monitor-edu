<x-student.layout>
    <h5 class="fw-bold py-3 mb-3">
        <a href="/student" class="text-muted fw-light">Dashboard /</a>
        <a href="/student/courses" class="text-muted fw-light">Courses /</a>
        <span>{{ $course->title }}</span>
    </h5>

    <div class="row">
        <div class="col-lg-8 mb-4">

            <div class="card">
                <div class="d-flex align-items-end">
                    <div class="card-body">
                        <h4 class="card-title text-primary mb-4">{{ $course->title }}</h4>

                        <table class="mb-4">
                            <tr>
                                <td>
                                    Teacher
                                </td>
                                <td class="px-2">
                                    :
                                </td>
                                <td class="fw-bold">
                                    {{ $course->teacher->first_name . ' ' . $course->teacher->last_name }}
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    Number of Modules
                                </td>
                                <td class="px-2">
                                    :
                                </td>
                                <td class="fw-bold">
                                    {{ $course->num_modules }}
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    Number of Tasks
                                </td>
                                <td class="px-2">
                                    :
                                </td>
                                <td class="fw-bold">
                                    {{ $course->num_tasks }}
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    Number of Students
                                </td>
                                <td class="px-2">
                                    :
                                </td>
                                <td class="fw-bold">
                                    {{ $course->num_students }}
                                </td>
                            </tr>
                        </table>

                        <p class="fw-bold mb-1">Course Description</p>
                        <p>
                            {{ $course->description ?: '-' }}
                        </p>

                    </div>

                </div>
            </div>

            <div class="divider text-start-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-star"></i>
                </div>
            </div>

            <h5 class="mt-4">Course Entries</h5>

            <div class="accordion mt-3" id="accordionExample">

                @foreach ($course->courseEntry as $course_entry)
                    <div class="card accordion-item">
                        <h2 class="accordion-header" id="headingCourseEntry{{ $course_entry->id }}">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#accordionCourseEntry{{ $course_entry->id }}" aria-expanded="false"
                                aria-controls="accordionCourseEntry{{ $course_entry->id }}">
                                {{ $course_entry->title }}
                            </button>
                        </h2>
                        <div id="accordionCourseEntry{{ $course_entry->id }}" class="accordion-collapse collapse"
                            aria-labelledby="headingCourseEntry{{ $course_entry->id }}"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">

                                <p> <small class="text-light fw-semibold pb-2">{{ $course_entry->title }}</small>
                                </p>

                                <div class="demo-inline-spacing mt-3">
                                    <div class="list-group list-group-flush">
                                        @forelse ($course_entry->contentEntry as $content_entry)
                                            <a href="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/show/{{ $content_entry->slug }}"
                                                class="list-group-item list-group-item-action py-2">
                                                <div class="d-flex my-2 gap-2 justify-content-between">
                                                    <div class="d-flex gap-2">
                                                        <div>
                                                            @if ($content_entry->enable_submission)
                                                                <i class="bx bx-book-content h3 mb-0 text-primary"></i>
                                                            @else
                                                                <i class="bx bx-book h3 mb-0 text-primary"></i>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div>{{ $content_entry->title }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="form-check d-flex justify-content-center">
                                                        <input class="form-check-input content-entry-checkbox"
                                                            type="checkbox" data-slug="{{ $content_entry->slug }}"
                                                            {{ $content_entry->completedContentByStudent->where('content_entry_id', $content_entry->id)->where('student_id', Auth::user()->id)->count() > 0? 'checked': '' }} />
                                                    </div>
                                                </div>
                                            </a>
                                        @empty
                                            <p class="text-center text-light mb-4">
                                                <small>There is no content in this entry</small>
                                            </p>
                                        @endforelse


                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                @endforeach


            </div>

        </div>
        <div class="col-lg-4">

            <x-student.card-course-detail :course="$course"></x-student.card-course-detail>

            <div class="divider text-end-center mb-3">
                <div class="divider-text">
                    <i class="bx bx-group"></i>
                </div>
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

    $('.content-entry-checkbox').on('change', function() {

        let isChecked = $(this).is(':checked');
        let slug = $(this).data('slug');

        let formData = {
            status: isChecked ? 1 : 0, // Jika checked, kirim 1, jika tidak, kirim 0
            slug: slug,
        };

        // Kirim data via AJAX
        $.ajax({
            url: '/completed-content-by-student/update',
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
