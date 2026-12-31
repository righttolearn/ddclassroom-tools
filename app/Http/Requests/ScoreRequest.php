<?php

namespace App\Http\Requests;

use App\Models\Score;
use Illuminate\Foundation\Http\FormRequest;

class ScoreRequest extends FormRequest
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
        $score = $this->route('score');
        $isGradeNine = $score instanceof Score
            && $score->subGrade?->grade?->number == 9;

        $maxScore = $isGradeNine || $this->type != 1 ? 100 : 60;

        return [
            'total' => ['required', 'numeric', 'min:0', "max:$maxScore"],
            'written' => ['nullable', 'numeric', 'min:0'],
            'activity' => ['nullable', 'numeric', 'min:0'],
            'verbal' => ['nullable', 'numeric', 'min:0'],
            'attendance' => ['nullable', 'numeric', 'min:0'],
            'homework' => ['nullable', 'numeric', 'min:0'],
            'evaluation' => ['nullable', 'numeric', 'min:0'],
            'chance' => ['sometimes', 'nullable', 'string', 'in:first,second,third'],
        ];
    }
}
