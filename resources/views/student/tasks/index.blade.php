<x-student.layout>
    <h5 class="fw-bold py-3 mb-3">
        <a href="/student" class="text-muted fw-light">Dashboard /</a>
        <span>Tasks</span>
    </h5>

    <div class="row">
        <div class="col-lg-8 mb-4">

            @foreach ($courses as $course)
                @if ($course->courseEntry->pluck('contentEntry')->flatten()->where('enable_submission', true)->count())
                    <div class="accordion mt-3" id="accordionExample">
                        <div class="card accordion-item">
                            <h2 class="accordion-header" id="headingAccordionCourse{{ $course->id }}">
                                <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#accordionCourse{{ $course->id }}" aria-expanded="false"
                                    aria-controls="accordionCourse{{ $course->id }}">
                                    {{ $course->title }}
                                </button>
                            </h2>
                            <div id="accordionCourse{{ $course->id }}" class="accordion-collapse collapse"
                                aria-labelledby="headingAccordionCourse{{ $course->id }}"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    @foreach ($course->courseEntry as $course_entry)
                                        @if (count($course_entry->contentEntry->where('enable_submission', true)))
                                            <p class="text-light fw-semibold my-3">{{ $course_entry->title }}</p>


                                            <div class="demo-inline-spacing my-0 py-0">
                                                <div class="list-group list-group-flush">
                                                    @foreach ($course_entry->contentEntry->where('enable_submission', true) as $content_entry)
                                                        <a href="/student/courses/{{ $course->slug }}/{{ $course_entry->slug }}/show/{{ $content_entry->slug }}"
                                                            class="list-group-item list-group-item-action py-2">
                                                            <div class="d-flex my-2 gap-2 justify-content-between">
                                                                <div class="d-flex gap-2">
                                                                    <div>
                                                                        @if ($content_entry->enable_submission)
                                                                            <i
                                                                                class="bx bx-book-content h3 mb-0 text-primary"></i>
                                                                        @else
                                                                            <i
                                                                                class="bx bx-book h3 mb-0 text-primary"></i>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <div>{{ $content_entry->title }}</div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-check d-flex justify-content-center">
                                                                    <input
                                                                        class="form-check-input content-entry-checkbox"
                                                                        type="checkbox" data-slug="{{ 'data-slug' }}"
                                                                        {{ 'checked' }} />
                                                                </div>
                                                            </div>
                                                        </a>
                                                    @endforeach


                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            @endforeach


        </div>
        <div class="col-lg-4">

            {{-- <x-student.card-course-detail :course="$course"></x-student.card-course-detail> --}}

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
            url: '/finished-content-by-student/update',
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log('Success finished content entry');
            },
            error: function(xhr) {
                console.log(xhr.responseJSON.message);
            }
        });
    });
</script>
