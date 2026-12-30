<section class="result-card" lang="{{ $english ? 'en' : 'fa' }}" dir="{{ $english ? 'ltr' : 'rtl' }}">
    <div class="card-watermark"></div>
    <div class="card-frame card-border">

        <div class="text-center">
            <img class="card-logo" src="{{ asset('images/logo.png') }}">
        </div>
        <h3 class="text-center">{{ $english ? 'Result Card' : 'اطلاعنامه' }}</h3>
        <table class="table table-bordered border-dark">
            <tr>
                <th class="text-center card-heading" colspan="2">
                    {{ $english ? 'Student Information' : 'مشخصات شاگرد' }}
                </th>
            </tr>
            <tr>
                <th>{{ $english ? 'ID' : 'آی دی' }}</th>
                <th class="text-start">{{ $student->id_number ? $student->id_number : $student->id }}</th>
            </tr>
            <tr>
                <th class="text-right student-name-label">{{ $english ? 'Student Name' : 'اسم شاگرد' }}
                </th>
                <th class="text-start">
                    {{ $english ? ($student->name ?: $student->fa_name) : ($student->fa_name ?: $student->name) }}
                    {{ $english ? ($student->last_name ?: $student->fa_last_name) : ($student->fa_last_name ?: $student->last_name) }}
                </th>
            </tr>
            <tr>
                <th>{{ $english ? 'Father’s Name' : 'اسم پدر' }}</th>
                <th class="text-start">
                    {{ $english ? ($student->father_name ?: $student->fa_father_name) : ($student->fa_father_name ?: $student->father_name) }}
                </th>
            </tr>
            <tr>
                <th>{{ $english ? 'Class' : 'صنف' }}</th>
                <th class="text-start">
                    {{ $english ? $studentResult->subGrade->name : ($studentResult->subGrade->fa_name ?: $studentResult->subGrade->name) }}
                </th>
            </tr>
        </table>
        <br>
        <br>
        <div class="row">
            <div class="col-7 score">
                <div>
                    <table class="table table-bordered border-dark">
                        <tr>
                            <th class="text-start w-25">{{ $english ? 'Subject' : 'مضمون' }}</th>
                            <th class="text-center w-25">{{ $english ? 'Midyear' : 'چهارنم ماهه' }}</th>
                            <th class="text-center w-25">{{ $english ? 'Final Exam' : 'سالانه' }}</th>
                            <th class="text-center w-25">{{ $english ? 'Total' : 'مجموع' }}</th>
                        </tr>
                        <?php
                        $middle = 0;
                        $final = 0;
                        $total = 0;
                        ?>
                        @foreach ($subjects as $subject)
                            <?php
                            $middleScore = $subject->subject?->middle?->total;
                            $finalScore = $subject->subject?->final?->total;
                            $totalScore = $subject->subject?->finalResult?->total;

                            $middle += $middleScore;
                            $final += $finalScore;
                            $total += $totalScore;
                            ?>

                            <tr>
                                <td class="text-start">
                                    {{ $english ? ($subject->subject->en_name ?: $subject->subject->name) : $subject->subject->name }}
                                </td>
                                <td class="text-center {{ $middleScore < 16 ? 'score-failed' : '' }}">
                                    {{ floatval($middleScore) }}</td>
                                <td class="text-center {{ $finalScore < 24 ? 'score-failed' : '' }}">
                                    {{ $finalScore ? floatval($finalScore) : '' }}</td>
                                <td class="text-center {{ $totalScore < 40 ? 'score-failed' : '' }}">
                                    {{ $totalScore > $middleScore ? floatval($totalScore) : ($total > $middle ? floatval($middleScore) : '') }}
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <th
                                class="result-bg text-danger text-start card-summary">
                                {{ $english ? 'Result' : 'نتیجه' }}</th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $english ? getResultName($studentResult->middle_result_name) : $studentResult->middle_result_name }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? ($english ? getResultName($studentResult->final_result_name) : $studentResult->final_result_name) : '' }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? ($english ? getResultName($studentResult->result_name) : $studentResult->result_name) : '' }}
                            </th>
                        </tr>
                        <tr>
                            <th
                                class="text-start text-danger card-summary">
                                {{ $english ? 'Total Marks' : 'مجموعه' }}</th>
                            <th
                                class="result-bg text-danger text-center card-summary">{{ $middle }}</th>
                            <th
                                class="result-bg text-danger text-center card-summary">{{ $final > 0 ? $final : '' }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $total > $middle ? $total : '' }}</th>
                        </tr>
                        <tr>
                            <th
                                class="result-bg text-danger text-start card-summary">
                                {{ $english ? 'Percentage' : 'فیصدی' }}</th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ round($studentResult->middle_percentage, 2) }}%
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? round($studentResult->final_percentage, 2) . '%' : '' }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? round($studentResult->percentage, 2) . '%' : '' }}
                            </th>
                        </tr>
                        <tr>
                            <th
                                class="result-bg text-danger text-start card-summary">{{ $english ? 'Grade' : 'درجه' }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $studentResult->middleResult->name }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? $studentResult->finalResult->name : '' }}
                            </th>
                            <th
                                class="result-bg text-danger text-center card-summary">
                                {{ $final > 0 ? $studentResult->result->name : '' }}
                            </th>
                        </tr>
                    </table>
                </div>
                <div>
                    <table class="table table-bordered border-dark">
                        <tr>
                            <th class="text-center w-75 card-heading">
                                {{ $english
                                    ? 'Grading Scale by Percentage'
                                    : 'درجه بندی
                                                                            شاگردان بر اساس فیصدی' }}
                            </th>
                            <th class="text-center w-25 card-heading">
                                {{ $english ? 'Result' : 'نتیجه' }}</th>
                        </tr>
                        @foreach ($results as $result)
                            <tr>
                                <td class="text-center"> {{ $english ? 'From' : 'از' }}
                                    {{ $result->from }} {{ $english ? 'to' : 'الی' }} {{ $result->to }}
                                    @if ($result->result == 'تکرار صنف')
                                        ({{ $english ? 'Repeat Course' : 'تکرار صنف' }})
                                    @endif
                                </td>
                                <td class="text-center">{{ $result->name }}</td>
                            </tr>
                        @endforeach

                    </table>
                </div>
            </div>
            <div class="col-5 card-sidebar card-sidebar-spacing">
                <div>
                    <table class="table table-bordered border-dark">
                        <tr>
                            <th class="text-center card-heading" colspan="2">
                                {{ $english ? 'Attendance' : 'حاضری' }}</th>
                        </tr>
                        <tr>
                            <th class="text-right attendance-label">
                                {{ $english ? 'Total Class Hours' : 'مجموع ساعات درسی' }}</th>
                            <th class="text-start">
                                {{ $student->middleAttendance?->total_class_hours + $student->finalAttendance?->total_class_hours }}
                            </th>
                        </tr>
                        <tr>
                            <th>{{ $english ? 'Present' : 'حاضر' }}</th>
                            <th class="text-start">
                                {{ $student->middleAttendance?->present + $student->finalAttendance?->present }}
                            </th>
                        </tr>
                        <tr>
                            <th>{{ $english ? 'Absent' : 'غیر حاضر' }}</th>
                            <th class="text-start">
                                {{ $student->middleAttendance?->absent + $student->finalAttendance?->absent }}
                            </th>
                        </tr>
                        <tr>
                            <th>{{ $english ? 'Leave' : 'رخصتی' }}</th>
                            <th class="text-start">
                                {{ $student->middleAttendance?->permission + $student->finalAttendance?->permission }}
                            </th>
                        </tr>
                        <tr>
                            <th>{{ $english ? 'Sick Leave' : 'مریضی' }}</th>
                            <th class="text-start">
                                {{ $student->middleAttendance?->patien + $student->finalAttendance?->patien }}
                            </th>
                        </tr>
                    </table>
                </div>
                <div class="text-center card-signature teacher-signature">
                    {{ $english ? 'Class Teacher’s Signature' : 'امضاء استاد نگران' }}
                    <table class="table table-bordered border-dark">
                        <tr>
                            <th class="text-center signature-box">
                                @if ($responsible)
                                    <img src="{{ $responsible->teacher->signature }}"
                                        class="signature-image">
                                @endif
                            </th>
                        </tr>
                    </table>
                </div>

                <div class="text-center card-signature principal-signature">
                    {{ $english ? 'Principal’s Signature' : 'امضاء مدیر مکتب' }}
                    <table class="table table-bordered border-dark">
                        <tr>
                            <th class="text-center signature-box">
                                <img class="signature-image" src="{{ asset('images/boss.png') }}">
                            </th>
                        </tr>
                    </table>
                </div>
                <div class="text-right card-verification verification-row">

                    <div class="verification-spacer"></div>
                    <div  >
                        <div class="card-qrcode"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
