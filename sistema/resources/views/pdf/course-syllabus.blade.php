<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ementa Oficial — {{ $course->name }}</title>
    <style>
        @page { margin: 22px 26px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0F2537; font-size: 9.5px; line-height: 1.4; }
        .header { border-bottom: 3px solid #FFC727; padding-bottom: 10px; margin-bottom: 14px; }
        .header table { width: 100%; border-collapse: collapse; }
        .logo { height: 38px; }
        .title { font-size: 15px; font-weight: bold; margin: 0; }
        .meta { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        h2 { font-size: 10.5px; background: #0F2537; color: #FFC727; padding: 5px 8px; margin: 12px 0 5px; border-radius: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.data th { background: #F1F5F9; font-size: 8px; text-transform: uppercase; padding: 4px 6px; border: 1px solid #CBD5E1; text-align: left; }
        table.data td { padding: 4.5px 6px; border: 1px solid #E2E8F0; vertical-align: top; font-size: 8.8px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 35%;">@if($logo)<img src="{{ $logo }}" class="logo" alt="Logo">@endif</td>
                <td style="text-align: right;">
                    <p class="title">EMENTA & CARGA HORÁRIA DO CURSO</p>
                    <p style="font-size:9px; color:#64748B; margin:2px 0 0;">{{ $schoolName }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta">
        <p style="font-size:13px; font-weight:bold; margin:0 0 4px;">{{ $course->name }}</p>
        <p style="margin:0 0 6px; color:#334155;">{{ $course->description ?: $course->short_description }}</p>
        @php
            $totalLessons = $course->curriculumTemplate?->modules->sum(fn($m) => $m->lessons->count()) ?? 0;
            $totalHours = round(($totalLessons * $course->lesson_duration_minutes) / 60, 1);
        @endphp
        <p style="margin:0; font-size:9px;">
            <strong>Duração:</strong> {{ $course->duration_label }} •
            <strong>Frequência:</strong> {{ $course->lessons_per_week }}x/semana ({{ $course->lessonDurationFormatted() }} por aula) •
            <strong>Total:</strong> {{ $totalLessons }} aulas ({{ number_format($totalHours, 1, ',', '.') }} horas-relógio)
        </p>
    </div>

    @if($course->curriculumTemplate)
        @foreach($course->curriculumTemplate->modules as $mod)
            <h2>{{ $mod->title }}</h2>
            <table class="data">
                <thead>
                    <tr>
                        <th style="width: 9%;">Aula</th>
                        <th style="width: 10%;">Tempo</th>
                        <th style="width: 32%;">Tema</th>
                        <th style="width: 49%;">Conteúdo Programático</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mod->lessons as $lesson)
                        <tr>
                            <td><strong>#{{ str_pad((string)$lesson->sequence_number, 2, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $lesson->duration_minutes }} min</td>
                            <td><strong>{{ $lesson->title }}</strong></td>
                            <td>{{ $lesson->content }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif
</body>
</html>
