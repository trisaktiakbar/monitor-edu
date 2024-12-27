<table>

    <tr>
        <td><b>NAMA SISWA</b></td>
        <td><b>{{ strtoupper($student->first_name . ' ' . $student->last_name) }}</b></td>
    </tr>
    <tr>
        <td><b>NIS</b></td>
        <td><b>{{ $student->nis }}</b></td>
    </tr>
    <tr>
        <td><b>KELAS</b></td>
        <td><b>{{ strtoupper($student->studentClass->class_name) }}</b></td>
    </tr>
    <tr></tr>
    @foreach ($student->studentClass->course as $course)
        <tr>
            <th colspan="5" style="background-color:  #FFFF00; border: 5px solid black;">
                <b>{{ strtoupper($course->title) }}</b>
            </th>
        </tr>
        @php
            $num_tasks = 0;
        @endphp
        <tr>
            <td style="border: 5px solid black;"><b>Jumlah Tugas</b></td>
            @foreach ($course->courseEntry as $course_entry)
                @php
                    $num_tasks += $course_entry->contentEntry->where('enable_submission', 1)->count();
                @endphp
            @endforeach
            <td style="border: 5px solid black;"><b>Tugas Diselesaikan</b></td>
            <td style="border: 5px solid black;"><b>Tugas Tidak Diselesaikan</b></td>
            <td style="border: 5px solid black;"><b>Total Nilai</b></td>
            <td style="border: 5px solid black;"><b>Nilai Akhir</b></td>

        </tr>
        <tr>
            <td style="border: 5px solid black;">{{ $num_tasks }}</td>
            @php
                $total_score = 0;
                $total_finished_tasks = 0;
            @endphp
            @foreach ($course->courseEntry as $course_entry)
                @foreach ($course_entry->contentEntry->where('enable_submission', 1) as $content_entry)
                    @foreach ($student->studentSubmission->where('student_id', $student->id)->where('content_entry_id', $content_entry->id) as $student_submission)
                        @php
                            $total_score += $student_submission->score;
                            $total_finished_tasks++;
                        @endphp
                    @endforeach
                @endforeach
            @endforeach
            <td style="border: 5px solid black;">{{ $total_finished_tasks }}</td>
            <td style="border: 5px solid black;">{{ $num_tasks - $total_finished_tasks }}</td>
            <td style="border: 5px solid black;" align="right">
                <b>{{ $total_score }}</b> / <b>{{ $num_tasks * 100 }}</b>
            </td>
            <td style="border: 5px solid black;">
                <b>{{ $num_tasks ? number_format($total_score / $num_tasks, 2) : 100 }}</b>
            </td>
        </tr>
    @endforeach
</table>
