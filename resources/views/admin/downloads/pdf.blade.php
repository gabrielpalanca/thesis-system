<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Evaluation Report - {{ $student->student_no }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #dc2626;
            padding-bottom: 8px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 3px 0;
        }
        .header h2 {
            font-size: 14px;
            margin: 0;
            font-weight: normal;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 8px;
            margin: 10px 0;
        }
        .info-item {
            width: 50%;
            margin-bottom: 4px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 90px;
        }
        .period-box {
            background: #e0f2fe;
            border-left: 4px solid #0284c7;
            padding: 6px 10px;
            margin: 10px 0;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 10px;
        }
        th {
            background: #334155;
            color: white;
            padding: 6px 4px;
            text-align: left;
        }
        td {
            padding: 4px;
            border-bottom: 1px solid #e2e8f0;
        }
        .summary-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 8px 12px;
            margin: 10px 0;
        }
        .summary-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }
        .summary-item {
            margin-right: 25px;
            white-space: nowrap;
        }
        .summary-item:last-child {
            margin-right: 0;
        }
        .summary-label {
            font-weight: bold;
        }
        .evaluation-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 5px;
            padding: 8px;
            margin: 10px 0;
        }
        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 9px;
            text-align: center;
        }
        .status-passed { color: #059669; font-weight: bold; }
        .status-failed { color: #dc2626; font-weight: bold; }
        .status-inc { color: #d97706; font-weight: bold; }
        .no-data {
            background: #fff3cd;
            border: 1px solid #ffeeba;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .findings-item {
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }
        .info-row {
            display: flex;
            margin-bottom: 6px;
        }
        .info-row:last-child {
            margin-bottom: 0;
        }
        .info-label-fixed {
            font-weight: bold;
            width: 70px;
            flex-shrink: 0;
        }
        .info-content {
            flex: 1;
        }
        .findings-list {
            margin: 0;
            padding: 0;
        }
        .findings-list .findings-item {
            margin-bottom: 2px;
        }
        .findings-list .findings-item:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sacred Heart College of Lucena</h1>
        <h2>Student Evaluation Report</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Student No.:</span>
            <span>{{ $student->student_no }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Name:</span>
            <span>{{ $student->full_name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Course:</span>
            <span>{{ $student->course_code }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Current Year:</span>
            <span>{{ $student->year_level }} Year - Sem {{ $student->semester }} ({{ $student->academic_year }})</span>
        </div>
    </div>

    <div class="period-box">
        REPORT PERIOD: 
        @if($yearLevelAtThatTime)
            Year {{ $yearLevelAtThatTime }} - {{ $semesterLabel }} Semester ({{ $academicYear }})
        @else
            {{ $semesterLabel }} Semester ({{ $academicYear }})
        @endif
    </div>

    <h3 style="margin: 10px 0 5px 0;">Subject Grades</h3>
    
    @if($grades->isNotEmpty())
         <table>
            <thead>
                 <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th style="text-align:center;">Units</th>
                    <th style="text-align:center;">Final Grade</th>
                    <th style="text-align:center;">Numeric</th>
                    <th>Status</th>
                 </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                    @php
                        if (!$grade->subject) continue;
                        
                        $numericGrade = '-';
                        if ($grade->final_grade) {
                            if ($grade->final_grade >= 97) $numericGrade = '1.0';
                            elseif ($grade->final_grade >= 94) $numericGrade = '1.25';
                            elseif ($grade->final_grade >= 91) $numericGrade = '1.5';
                            elseif ($grade->final_grade >= 88) $numericGrade = '1.75';
                            elseif ($grade->final_grade >= 85) $numericGrade = '2.0';
                            elseif ($grade->final_grade >= 82) $numericGrade = '2.25';
                            elseif ($grade->final_grade >= 79) $numericGrade = '2.5';
                            elseif ($grade->final_grade >= 76) $numericGrade = '2.75';
                            elseif ($grade->final_grade >= 75) $numericGrade = '3.0';
                            else $numericGrade = '5.0';
                        }
                        
                        $statusClass = '';
                        if ($grade->grade_status == 'Passed') $statusClass = 'status-passed';
                        elseif ($grade->grade_status == 'Failed') $statusClass = 'status-failed';
                        elseif ($grade->grade_status == 'Incomplete') $statusClass = 'status-inc';
                    @endphp
                    <tr>
                        <td>{{ $grade->subject_code }}</td>
                        <td>{{ $grade->subject->subject_name ?? 'Unknown' }}</td>
                        <td style="text-align:center;">{{ $grade->subject->total_units ?? 0 }}</td>
                        <td style="text-align:center;">{{ $grade->final_grade ?? '-' }}</td>
                        <td style="text-align:center;">{{ $numericGrade }}</td>
                        <td class="{{ $statusClass }}">{{ $grade->grade_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-item"><span class="summary-label">Total Units:</span> {{ $statistics['total_units'] }}</span>
                <span class="summary-item"><span class="summary-label">Passed:</span> {{ $statistics['passed_units'] }}</span>
                <span class="summary-item"><span class="summary-label">Failed:</span> {{ $statistics['failed_units'] }}</span>
                <span class="summary-item"><span class="summary-label">INC:</span> {{ $statistics['inc_units'] }}</span>
                <span class="summary-item"><span class="summary-label">Sem GPA:</span> {{ number_format($statistics['semester_gpa'], 2) }}%</span>
            </div>
        </div>
        
    @else
        <div class="no-data">
            <strong>No grades recorded</strong> for this period.
        </div>
    @endif

    <!-- EVALUATION RESULTS - WITH PROPER ALIGNMENT -->
    @if($evaluation)
        <div class="evaluation-box">
            <!-- Status Row -->
            <div class="info-row">
                <div class="info-label-fixed">Status:</div>
                <div class="info-content">{{ str_replace('_', ' ', $evaluation->overall_status) }}</div>
            </div>
            
            <!-- Findings Row -->
            @if($evaluation->results && $evaluation->results->count() > 0)
                <div class="info-row">
                    <div class="info-label-fixed">Findings:</div>
                    <div class="info-content">
                        <div class="findings-list">
                            @foreach($evaluation->results as $result)
                                <div class="findings-item">{{ $result->message }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Remarks Row - WITH "?" REMOVED -->
            @if($evaluation->recommendation)
                @php
                    // Remove ALL question marks from the recommendation
                    $cleanRecommendation = str_replace('?', '', $evaluation->recommendation);
                    $cleanRecommendation = trim($cleanRecommendation);
                    $cleanRecommendation = ltrim($cleanRecommendation);
                @endphp
                <div class="info-row">
                    <div class="info-label-fixed">Remarks:</div>
                    <div class="info-content">{{ $cleanRecommendation }}</div>
                </div>
            @endif
        </div>
    @endif

    <div class="footer">
        <span>Document: EVAL-{{ $student->student_no }}-{{ $academicYear }}-S{{ $semester }}</span>
        <span style="margin-left: 20px;">Printed: {{ now()->setTimezone('Asia/Manila')->format('Y-m-d H:i:s') }}</span>
    </div>
</body>
</html>