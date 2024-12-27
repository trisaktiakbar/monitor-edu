<table>

    <tr>
        <td colspan="5"><b>LAPORAN HASIL BELAJAR SISWA</b></td>
    </tr>
    <tr>
        <td><b>Mata Pelajaran</b></td>
        <td><b>{{ $course->title }}</b></td>
    </tr>
    <tr>
        <td><b>Kelas</b></td>
        <td><b>{{ $course->studentClass->class_name }}</b></td>
    </tr>
    <tr></tr>
    <tr>
        <td style="border: 5px solid black; background-color: #FFFF00"><b>NAMA SISWA</b></td>
        <td style="border: 5px solid black; background-color: #FFFF00"><b>TUGAS DISELESAIKAN</b></td>
        <td style="border: 5px solid black; background-color: #FFFF00"><b>TUGAS TIDAK DISELESAIKAN</b></td>
        <td style="border: 5px solid black; background-color: #FFFF00"><b>NILAI TOTAL</b></td>
        <td style="border: 5px solid black; background-color: #FFFF00"><b>NILAI AKHIR</b></td>
    </tr>
    @foreach ($course->studentClass->student as $student)
        <tr>
            <td style="border: 5px solid black">{{ $student->first_name . ' ' . $student->last_name }}</td>

            @php
                $num_tasks = 0;
                $total_finished_tasks = 0;
                $total_score = 0;

            @endphp

            @foreach ($course->courseEntry as $course_entry)
                @foreach ($course_entry->contentEntry->where('enable_submission', 1) as $content_entry)
                    @php
                        $num_tasks++;
                    @endphp

                    @foreach ($student->studentSubmission->where('content_entry_id', $content_entry->id) as $student_submission)
                        @php
                            $total_finished_tasks++;
                            $total_score += $student_submission->score;
                        @endphp
                    @endforeach
                @endforeach
            @endforeach
            <td style="border: 5px solid black">{{ $total_finished_tasks }}</td>
            <td style="border: 5px solid black">{{ $num_tasks - $total_finished_tasks }}</td>
            <td style="border: 5px solid black" align="right">
                <b>{{ $total_score }}</b> / <b>{{ $num_tasks * 100 }}</b>
            </td>
            <td style="border: 5px solid black">
                <b>{{ $num_tasks ? number_format($total_score / $num_tasks, 2) : 100 }}</b></td>
        </tr>
    @endforeach
</table>
