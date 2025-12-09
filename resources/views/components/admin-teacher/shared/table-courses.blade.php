@props(['courses'])

<div class="overflow-x-auto">
    <table class="table table-borderless overflow-x-auto">
        <tbody>
            @foreach ($courses as $course)
                <tr class="text-start @if (!$loop->last) border-bottom @endif">

                    <td>
                        <a href="/{{ Auth::user()->role }}/courses/{{ $course->studentClass?->slug }}/show/{{ $course->slug }}"
                            class="text-start">
                            <div style="background-image: url('{{ $course->cover_image ? asset(env('STORAGE_PATH') . '/course/cover-image/' . $course->cover_image) : '/assets/' . Auth::user()->role . '/img/img.png' }}'); width:100px; height:80px"
                                class="bg-cover rounded"></div>
                        </a>
                    </td>
                    <td>
                        <a href="/{{ Auth::user()->role }}/courses/{{ $course?->studentClass?->slug }}/show/{{ $course->slug }}"
                            class="text-primary fw-bold" style="text-align: start">{{ $course->title }}</a>
                    </td>
                    <td>
                        @if ($course?->teacher?->username)
                            <a href="/{{ Auth::user()->role }}/teachers/show/{{ $course?->teacher?->username }}"
                                class="text-dark fw-bold text-nowrap" style="text-align: start">
                                <i class="bi bi-person-fill text-primary"></i>
                                {{ $course?->teacher?->first_name . ' ' . $course?->teacher?->last_name }}
                            </a>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        {{ count($course?->studentClass?->student) }}
                        {{ count($course?->studentClass?->student) > 1 ? 'students' : 'student' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
