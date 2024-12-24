<?php

namespace App\Exports;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentsStudyResultsByCourseExport implements FromView, WithStyles
{
    protected $arguments;
    public function __construct($arguments)
    {
        $this->arguments = $arguments;
    }

    public function view(): View
    {
        $course = Course::where('slug', $this->arguments['course_slug'])->firstOrFail();
        return view(
            'admin-teacher.shared.exports.students-study-results-by-course',
            [
                'course' => $course
            ]
        );
    }

    public function styles(Worksheet $sheet)
    {
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
