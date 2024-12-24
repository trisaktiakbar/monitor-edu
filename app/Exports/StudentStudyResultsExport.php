<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentStudyResultsExport implements FromView, WithStyles
{
    protected $arguments;
    public function __construct($arguments)
    {
        $this->arguments = $arguments;
    }

    public function view(): View
    {
        $student =  User::where('username', $this->arguments['student_username'])->firstOrFail();
        return view(
            'admin-teacher.shared.exports.student-study-results',
            [
                'student' => $student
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
