<x-guest.layout>
    <div class="container pt-5">
        <div class="row justify-content-center">
            <h2 class="mt-5 pt-5 text-purple text-center">Laporan Hasil Belajar Siswa</h2>
        </div>

        <div class="row my-4">
            <table class="font-weight-semibold mx-3">
                <tr>
                    <td>Nama</td>
                    <td>&ensp;:&ensp;</td>
                    <td class="font-weight-bold text-uppercase">{{ $student->first_name . ' ' . $student->last_name }}
                    </td>
                </tr>

                <tr>
                    <td>NIS</td>
                    <td>&ensp;:&ensp;</td>
                    <td class="font-weight-bold">{{ $student->nis }}</td>
                </tr>

                <tr>
                    <td>NISN</td>
                    <td>&ensp;:&ensp;</td>
                    <td class="font-weight-bold">{{ $student->nisn }}</td>
                </tr>

                <tr>
                    <td>Kelas</td>
                    <td>&ensp;:&ensp;</td>
                    <td class="font-weight-bold">{{ $student_class->class_name }}</td>
                </tr>

            </table>
        </div>

        <div class="row mb-3">
            <div class="col">
                <table class="table table-bordered">
                    @foreach ($student_class->course as $course)
                        <thead class="thead-dark">
                            <tr>
                                <th class="bg-primary border-primary text-uppercase" colspan="3" scope="col">
                                    {{ $course->title }}
                                </th>
                            </tr>
                        </thead>
                        @php
                            $num_tasks = 0;
                            $total_score = 0;
                        @endphp

                        @foreach ($course->courseEntry as $course_entry)
                            <tbody class="table-success">
                                <tr>
                                    <th scope="col" colspan="3">{{ $course_entry->title }}</th>
                                </tr>
                            </tbody>

                            <thead class="thead-light">
                                <tr>
                                    <th>Tugas</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>

                            <tbody>


                                @forelse ($course_entry->contentEntry->where('enable_submission', 1) as $content_entry)
                                    @php
                                        $num_tasks++;
                                    @endphp
                                    <tr>
                                        <td>{{ $content_entry->title }}</td>

                                        @if ($content_entry->studentSubmission->where('student_id', $student->id)->first())
                                            @php
                                                $total_score += $content_entry->studentSubmission
                                                    ->where('student_id', $student->id)
                                                    ->first()->score;
                                            @endphp
                                            <td>Diselesaikan</td>
                                            <td>{{ $content_entry->studentSubmission->where('student_id', $student->id)->first()->score }}
                                            </td>
                                        @else
                                            <td class="text-danger">Tidak Diselesaikan</td>
                                            <td>0</td>
                                        @endif

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-danger">Tidak ada tugas diberikan di kelas ini
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        @endforeach

                        <tbody class="table-info">
                            <tr>
                                <th scope="col" colspan="2">Nilai Rata-Rata</th>

                                @if (!$num_tasks)
                                    <th scope="col">100</th>
                                @else
                                    <th scope="col">{{ number_format($total_score / $num_tasks, 2) }}</th>
                                @endif

                            </tr>
                        </tbody>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</x-guest.layout>
