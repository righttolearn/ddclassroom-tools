<?php

namespace App\Traits;

use App\Enums\ResultCardEnum;
use App\Models\Score;
use App\Models\SkippedGradeSubject;

trait CalculateStudentResultTrait
{
    private function calculateStudentResult($grade, $studentResult, $scores = null, $skippedSubjects = null)
    {
        $studentResultWhere = [
            'student_id' => $studentResult->student_id,
            'sub_grade_id' => $studentResult->sub_grade_id,
            'year' => $studentResult->year,
        ];
        $skippedSubjects = $skippedSubjects ?? SkippedGradeSubject::where('sub_grade_id', $studentResult->sub_grade_id)
            ->where('year', $studentResult->year)
            ->distinct()
            ->pluck('subject_id');
        $skippedSubjectsCount = $skippedSubjects->count();

        $scores = $scores ?? Score::where($studentResultWhere)->get(['subject_id', 'type', 'total', 'is_passed']);
        $scores = $scores->whereNotIn('subject_id', $skippedSubjects);
        $firstTerm = $scores->where('type', 1)->sum('total');
        $secondTerm = $scores->where('type', 2)->sum('total');
        $final = $firstTerm + $secondTerm;

        $firstTermSubjectPassedCount = $scores->where('type', 1)->where('is_passed', true)->count();
        $secondTermSubjectPassedCount = $scores->where('type', 2)->where('is_passed', true)->count();
        $finalSubjectPassedCount = $scores->where('type', 3)->where('is_passed', true)->count();

        $middleMaxScore = $grade->middle_max_number - ($skippedSubjectsCount * 40);
        $finalMaxScore = $grade->final_max_number - ($skippedSubjectsCount * 60);
        $totalScores = $middleMaxScore + $finalMaxScore;

        $middlePercentage = $middleMaxScore > 0 ? ($firstTerm * 100) / $middleMaxScore : 0;
        $finalPercentage = $finalMaxScore > 0 ? ($secondTerm * 100) / $finalMaxScore : 0;
        $percentage = $totalScores > 0 ? ($final * 100) / $totalScores : 0;

        $studentResult->fill([
            'middle' => $firstTerm,
            'final' => $secondTerm,
            'total' => $final,

            'middle_percentage' => $middlePercentage,
            'final_percentage' => $finalPercentage,
            'percentage' => $percentage,

            'middle_result_id' => $this->result($middlePercentage),
            'final_result_id' => $this->result($finalPercentage),
            'result_id' => $this->result($percentage),

            'middle_subject_passed' => $firstTermSubjectPassedCount,
            'final_subject_passed' => $secondTermSubjectPassedCount,
            'subject_passed' => $finalSubjectPassedCount,
        ]);

        $studentResult->middle_result_name = $this->resultStatus($grade, $studentResult, 1, $skippedSubjectsCount);
        $studentResult->final_result_name = $this->resultStatus($grade, $studentResult, 2, $skippedSubjectsCount);
        $studentResult->result_name = $this->finalResult($grade, $studentResult, $skippedSubjectsCount);
        $studentResult->unsetRelation('middleResult');
        $studentResult->unsetRelation('finalResult');
        $studentResult->unsetRelation('result');
    }

    private function result($percentage)
    {
        if ($percentage >= 90) {
            return 1;
        } elseif ($percentage >= 75) {
            return 2;
        } elseif ($percentage >= 60) {
            return 3;
        } elseif ($percentage >= 50) {
            return 4;
        }

        return 5;
    }

    private function resultStatus($grade, $studentResult, $type, $skippedSubjectsCount)
    {
        $totalSubjects = $grade->total_subjects - $skippedSubjectsCount;

        if ($type == 2) {
            if ($totalSubjects > $studentResult->final_subject_passed + 3 || $studentResult->final_result_id == 5) {
                return ResultCardEnum::Repeat->value;
            } elseif ($totalSubjects > $studentResult->final_subject_passed && $studentResult->final_result_id != 5) {
                return ResultCardEnum::TrayAgain->value;
            }
        } else {
            if ($totalSubjects > $studentResult->middle_subject_passed || $studentResult->middle_result_id == 5) {
                return 'ناکام';
            }
        }

        return 'کامیاب';
    }

    private function finalResult($grade, $studentResult, $skippedSubjectsCount)
    {
        $totalSubjects = $grade->total_subjects - $skippedSubjectsCount;

        if ($totalSubjects > $studentResult->subject_passed + 3 || $studentResult->result_id == 5) {
            return ResultCardEnum::Repeat->value;
        } elseif ($totalSubjects > $studentResult->subject_passed && $studentResult->result_id != 5) {
            return ResultCardEnum::TrayAgain->value;
        }

        return 'کامیاب';
    }
}
