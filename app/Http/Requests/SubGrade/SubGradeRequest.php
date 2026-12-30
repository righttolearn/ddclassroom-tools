<?php

namespace App\Http\Requests\SubGrade;

use App\Models\SubGrade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SubGradeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['nullable', 'integer', 'exists:sub_grades,id'],
            'level' => ['nullable', 'string'],
            'fa_name' => ['nullable', 'string', 'max:255'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'grade_id' => ['required', 'numeric', 'exists:grades,id'],
            'location' => ['required', 'string'],
            'is_active' => ['required', 'boolean'],
            'year' => ['required'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $query = SubGrade::where('country_id', $this->country_id)
                ->where('grade_id', $this->grade_id);

            if ($this->id) {
                $query->where('id', '!=', $this->id);
            }

            $level = $this->normalizeLevel($this->level);
            $subGrades = $query->get(['level']);

            foreach ($subGrades as $subGrade) {
                if ($this->normalizeLevel($subGrade->level) == $level) {
                    $validator->errors()->add('level', 'This sub grade already exists in the selected country and grade.');

                    return;
                }
            }
        });
    }

    private function normalizeLevel(?string $level): string
    {
        $level = mb_strtoupper(trim($level ?? ''));

        return match ($level) {
            'الف' => 'A',
            'ب' => 'B',
            'ج' => 'C',
            'دال', 'د' => 'D',
            'ه', 'هـ' => 'E',
            default => $level,
        };
    }
}
