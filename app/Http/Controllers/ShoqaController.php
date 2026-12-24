<?php

namespace App\Http\Controllers;

use App\Exports\ExportAttendanceShoqa;
use App\Exports\ExportShoqa;
use App\Models\SubGrade;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Year;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ShoqaController extends Controller
{
    public function index(Request $request)
    {
        $grades = SubGrade::whereIsActive(true)->get();
        $subjects = Subject::whereIsActive(true)->get();
        $years = Year::all(['id', 'name']);
        $types = [
            ['id' => 1, 'name' => 'Midterm Exam'],
            ['id' => 2, 'name' => 'Final Exam'],
            ['id' => 3, 'name' => 'Final'],
        ];

        return inertia('Shoqa/Index', ['subjects' => $subjects, 'examTypes' => $types, 'grades' => $grades, 'years' => $years]);
    }

    public function getShoqaAsExcel(Request $request)
    {
        if ($request->grade_id && $request->year && $request->subject_id && $request->type && $request->export_type) {
            $grade = SubGrade::with('grade')->whereId($request->grade_id)->first();
            $className = $grade?->grade?->number.$grade->level;
            $subjectName = Subject::whereId($request->subject_id)->value('name');

            if ($request->export_type == 'score') {

                $response = Excel::download(new ExportShoqa($request->all()), 'shoqa.xlsx', \Maatwebsite\Excel\Excel::XLSX);
                ob_end_clean();

                return $response;
            }

            return Excel::download(new ExportAttendanceShoqa($request->all()), "ضوابط-حاضری-$subjectName-صنف-$className.xlsx");
        }
    }

    public function createStudentShoqaScore()
    {
        $subGrades = SubGrade::whereIsActive(true)->get();
        $years = Year::all(['id', 'name']);
        $types = [
            ['id' => 1, 'name' => 'Midterm Exam'],
            ['id' => 2, 'name' => 'Final Exam'],
        ];

        return inertia('Shoqa/CreateStudentShoqaScore', ['examTypes' => $types, 'subGrades' => $subGrades, 'years' => $years]);
    }

    public function studentShoqaScorePreview(Request $request)
    {
        $request->validate([
            'sub_grade_id' => ['required', 'integer', 'exists:sub_grades,id'],
            'year' => ['required', 'integer', 'exists:years,name'],
            'type' => ['required', 'integer', 'in:1,2'],
        ]);

        $students = Student::where('sub_grade_id', $request->sub_grade_id)
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'id_number', 'name', 'last_name', 'fa_name', 'fa_last_name']);

        $studentIds = $students->pluck('id');
        $logCounts = AttendanceLog::whereIn('student_id', $studentIds)
            ->where('sub_grade_id', $request->sub_grade_id)
            ->where('year', $request->year)
            ->where('first_term', $request->type == 1)
            ->selectRaw('student_id, count(*) as total')
            ->groupBy('student_id')
            ->pluck('total', 'student_id');

        $records = Attendance::whereIn('student_id', $studentIds)
            ->where('sub_grade_id', $request->sub_grade_id)
            ->where('year', $request->year)
            ->where('type', $request->type)
            ->get(['student_id', 'total_class_hours', 'present', 'absent', 'permission'])
            ->keyBy('student_id');

        $students = $students->map(function ($student) use ($logCounts, $records) {
            $record = $records->get($student->id);

            return [
                'id' => $student->id,
                'id_number' => $student->id_number,
                'name' => trim(($student->fa_name ?: $student->name).' '.($student->fa_last_name ?: $student->last_name)),
                'attendance_logs' => (int) ($logCounts[$student->id] ?? 0),
                'has_record' => (bool) $record,
                'record' => $record ? [
                    'total_class_hours' => $record->total_class_hours,
                    'present' => $record->present,
                    'absent' => $record->absent,
                    'permission' => $record->permission,
                ] : null,
            ];
        });

        return response()->json([
            'student_count' => $students->count(),
            'students_with_logs' => $students->where('attendance_logs', '>', 0)->count(),
            'students_with_records' => $students->where('has_record', true)->count(),
            'students' => $students->values(),
        ]);
    }
}
