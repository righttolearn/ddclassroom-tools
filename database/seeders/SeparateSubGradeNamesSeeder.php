<?php

namespace Database\Seeders;

use App\Models\SubGrade;
use Illuminate\Database\Seeder;

class SeparateSubGradeNamesSeeder extends Seeder
{
    public function run(): void
    {
        $updated = 0;

        SubGrade::with('grade')->orderBy('id')->chunkById(100, function ($subGrades) use (&$updated) {
            foreach ($subGrades as $subGrade) {
                if (! $subGrade->grade) {
                    continue;
                }

                $englishLevel = $this->englishLevel($subGrade->level);
                $farsiLevel = $this->farsiLevel($subGrade->level);

                $subGrade->updateQuietly([
                    'name' => trim($subGrade->grade->name.' '.$englishLevel),
                    'fa_name' => trim(($subGrade->grade->fa_name ?: $subGrade->grade->number).' '.$farsiLevel),
                ]);

                $updated++;
            }
        });

        $this->command->info($updated.' sub grades updated.');
    }

    private function englishLevel(?string $level): string
    {
        return match (mb_strtoupper(trim($level ?? ''))) {
            'الف' => 'A',
            'ب' => 'B',
            'ج' => 'C',
            'د', 'دال' => 'D',
            'ه', 'هـ' => 'E',
            default => trim($level ?? ''),
        };
    }

    private function farsiLevel(?string $level): string
    {
        return match (mb_strtoupper(trim($level ?? ''))) {
            'A' => 'الف',
            'B' => 'ب',
            'C' => 'ج',
            'D' => 'د',
            'E' => 'هـ',
            default => trim($level ?? ''),
        };
    }
}
