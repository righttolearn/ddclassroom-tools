<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    <title>اطلاعنامه {{ $student->fa_name }} {{ $student->fa_father_name }} - {{ $student->subGrade->fa_name ?: $student->subGrade->name }}</title>
    <link href="{{ asset('assets/css/student-result-card.css') }}" rel="stylesheet">
</head>

<body class="result-card-body">
    <div class="container">
        <button id="print" class="btn btn-success my-2">چاپ</button>
        <?php $param = $studentResult->subGrade->grade_id == 9 ? '?en_result=grade-9' : '?en_result=english'; ?>
        <a href="{{ url('student-result-card/' . $student->uuid . '/' . base64_decode($year) . '/' . $studentResult->id . $param) }}"
            class="card-link">English Result Card</a>

        @if ($studentResult->subGrade->grade_id == 9)
            <a href="{{ url('student-result-card/' . $student->uuid . '/' . base64_decode($year) . '/' . $studentResult->id . $param . '&semester=2') }}"
                class="card-link mx-2">Second Semester</a>

            <a href="{{ url('student-result-card/' . $student->uuid . '/' . base64_decode($year) . '/' . $studentResult->id . $param . '&semester=2&full_report=1') }}"
                class="card-link mx-2">Grade 9 Result Card</a>
        @endif
        <div id="container" data-qr-url="{{ $qrCode }}">
            @include('students.partials.result-card-page', ['english' => false])
            @include('students.partials.result-card-page', ['english' => true])
        </div>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/js/jquery-min.js') }}"></script>
    <script src="{{ asset('assets/js/print-this.js') }}"></script>
    <script src="{{ asset('assets/js/qrcode.js') }}"></script>
    <script src="{{ asset('assets/js/student-result-card.js') }}"></script>
    </div>
</body>

</html>
