<?php

namespace App\Http\Requests\Score;

use App\Models\SkippedGradeSubject;
use App\Models\SubGrade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SingleStudentScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $grade = SubGrade::with('grade')->find($this->sub_grade_id);
        $maxScore = $this->type_id == 1 && $grade?->grade?->number != 9 ? 60 : 100;

        return [
            'student_id' => ['required', 'exists:students,id'],
            'sub_grade_id' => ['required', 'exists:sub_grades,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'year' => ['required', 'exists:years,name'],
            'type_id' => ['required', 'in:1,2'],
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.subject_id' => ['required', 'exists:subjects,id', 'distinct'],
            'scores.*.written' => ['nullable', 'numeric', 'min:0'],
            'scores.*.oral' => ['nullable', 'numeric', 'min:0'],
            'scores.*.attendance' => ['nullable', 'numeric', 'min:0'],
            'scores.*.activity' => ['nullable', 'numeric', 'min:0'],
            'scores.*.homework' => ['nullable', 'numeric', 'min:0'],
            'scores.*.evaluation' => ['nullable', 'numeric', 'min:0'],
            'scores.*.total' => ['required', 'numeric', 'min:0', "max:$maxScore"],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $isEnrolled = $this->student_id
                && \App\Models\Student::whereKey($this->student_id)
                    ->whereHas('enrollments', function ($query) {
                        $query->where('year', $this->year)
                            ->where('sub_grade_id', $this->sub_grade_id);
                    })
                    ->exists();

            if (! $isEnrolled) {
                $validator->errors()->add('student_id', 'This student is not enrolled in the selected class and year.');
            }

            $subjectIds = collect($this->scores)->pluck('subject_id');
            $skipped = SkippedGradeSubject::where('sub_grade_id', $this->sub_grade_id)
                ->where('year', $this->year)
                ->whereIn('subject_id', $subjectIds)
                ->pluck('subject_id');

            if ($skipped->isNotEmpty()) {
                $validator->errors()->add('scores', 'One or more selected subjects are skipped for this class and year.');
            }
        });
    }
}
