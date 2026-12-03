<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Relatório da Turma — {{ $classGroup->name }}</title>
    <style>
        @page { margin: 20px 24px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0F2537; font-size: 9.5px; line-height: 1.4; }
        .header { border-bottom: 3px solid #00BFA6; padding-bottom: 8px; margin-bottom: 12px; }
        .header table { width: 100%; border-collapse: collapse; }
        .logo { height: 34px; }
        h2 { font-size: 10.5px; background: #0F2537; color: #FFC727; padding: 5px 8px; margin: 12px 0 5px; border-radius: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #F1F5F9; font-size: 8px; text-transform: uppercase; padding: 5px 6px; border: 1px solid #CBD5E1; text-align: left; }
        table.data td { padding: 5px 6px; border: 1px solid #E2E8F0; vertical-align: top; font-size: 8.8px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 30%;">@if($logo)<img src="{{ $logo }}" class="logo" alt="Logo">@endif</td>
                <td style="text-align: right;">
                    <p style="font-size:14px; font-weight:bold; margin:0;">RELATÓRIO GERAL DA TURMA — {{ $classGroup->name }}</p>
                    <p style="font-size:9px; color:#64748B; margin:2px 0 0;">
                        {{ $classGroup->course->name }} • {{ $classGroup->dayOfWeekLabel() }} às {{ $classGroup->start_time }} • Prof. {{ $classGroup->teacher?->name ?: '—' }} • {{ now()->format('d/m/Y H:i') }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <h2>1. Alunos Matriculados — Frequência e Notas</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 26%;">Aluno</th>
                <th style="width: 12%;">Início</th>
                <th style="width: 12%;">Término Prev.</th>
                <th style="width: 10%; text-align:center;">Presenças</th>
                <th style="width: 10%; text-align:center;">Faltas</th>
                <th style="width: 10%; text-align:center;">Repostas</th>
                <th style="width: 10%; text-align:center;">Frequência</th>
                <th style="width: 10%; text-align:center;">Média Notas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classGroup->activeEnrollments as $enr)
                @php
                    $st = $enr->attendanceStats();
                    $gs = $enr->gradeStats();
                @endphp
                <tr>
                    <td><strong>{{ $enr->student->name }}</strong></td>
                    <td>{{ $enr->start_date->format('d/m/Y') }}</td>
                    <td>{{ $enr->expected_end_date?->format('d/m/Y') ?: '—' }}</td>
                    <td style="text-align:center;">{{ $st['present'] }}</td>
                    <td style="text-align:center; color:#BE123C; font-weight:bold;">{{ $st['absent'] }}</td>
                    <td style="text-align:center;">{{ $st['makeup_completed'] }}</td>
                    <td style="text-align:center; font-weight:bold;">{{ $st['attendance_rate'] }}%</td>
                    <td style="text-align:center; font-weight:bold;">{{ $gs['average'] !== null ? number_format($gs['average'], 1, ',', '.') : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center; color:#64748B;">Sem alunos ativos.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Diário de Classe — Conteúdos Ministrados</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 9%;">Aula</th>
                <th style="width: 12%;">Data</th>
                <th style="width: 25%;">Tema Previsto</th>
                <th style="width: 54%;">O que foi dado em sala / Tarefa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classGroup->sessionLogs as $log)
                <tr>
                    <td><strong>#{{ str_pad((string)$log->sequence_number, 2, '0', STR_PAD_LEFT) }}</strong></td>
                    <td>{{ $log->session_date->format('d/m/Y') }}</td>
                    <td>{{ $log->planned_title }}</td>
                    <td>
                        {{ $log->taught_content }}
                        @if($log->homework_notes)<br><em>Tarefa: {{ $log->homework_notes }}</em>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#64748B;">Nenhum diário registrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
