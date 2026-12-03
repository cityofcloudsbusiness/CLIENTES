<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Boletim e Histórico — {{ $enrollment->student->name }}</title>
    <style>
        @page { margin: 22px 26px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0F2537; font-size: 10px; line-height: 1.4; }
        .header { border-bottom: 3px solid #FFC727; padding-bottom: 10px; margin-bottom: 14px; }
        .header table { width: 100%; border-collapse: collapse; }
        .logo { height: 38px; }
        .title { font-size: 15px; font-weight: bold; color: #0F2537; margin: 0; }
        .subtitle { font-size: 9px; color: #64748B; margin: 2px 0 0; }
        .box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px; margin-bottom: 12px; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .kpi-table td { border: 1px solid #E2E8F0; padding: 8px; text-align: center; background: #FFFFFF; }
        .kpi-label { font-size: 8px; text-transform: uppercase; color: #64748B; font-weight: bold; }
        .kpi-val { font-size: 14px; font-weight: bold; color: #0F2537; margin-top: 2px; }
        h2 { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; background: #0F2537; color: #FFC727; padding: 5px 8px; margin: 14px 0 6px; border-radius: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #F1F5F9; color: #0F2537; font-size: 8.5px; text-transform: uppercase; padding: 5px 6px; border: 1px solid #CBD5E1; text-align: left; }
        table.data td { padding: 5px 6px; border: 1px solid #E2E8F0; vertical-align: top; font-size: 9px; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .b-present { background: #D1FAE5; color: #065F46; }
        .b-absent { background: #FFE4E6; color: #9F1239; }
        .b-makeup { background: #FEF3C7; color: #92400E; }
        .b-done { background: #CCFBF1; color: #115E59; }
        .b-sched { background: #F1F5F9; color: #475569; }
        .footer { margin-top: 18px; border-top: 1px solid #CBD5E1; padding-top: 8px; font-size: 8px; color: #64748B; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 35%;">
                    @if($logo)<img src="{{ $logo }}" class="logo" alt="Logo">@endif
                </td>
                <td style="text-align: right;">
                    <p class="title">BOLETIM ESCOLAR & HISTÓRICO DE AULAS</p>
                    <p class="subtitle">{{ $schoolName }} • Emitido em {{ now()->format('d/m/Y H:i') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table style="width: 100%; border-collapse: collapse; font-size: 9.5px;">
            <tr>
                <td style="width: 55%; padding: 2px 0;"><strong>Aluno:</strong> {{ $enrollment->student->name }}</td>
                <td style="width: 45%; padding: 2px 0;"><strong>Curso:</strong> {{ $enrollment->course->name }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;"><strong>E-mail:</strong> {{ $enrollment->student->email }} {{ $enrollment->student->cpf ? '• CPF: '.$enrollment->student->cpf : '' }}</td>
                <td style="padding: 2px 0;"><strong>Turma / Horário:</strong> {{ $enrollment->classGroup?->name ?: ($enrollment->dayOfWeekLabel().' às '.$enrollment->start_time) }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;"><strong>Professor:</strong> {{ $enrollment->classGroup?->teacher?->name ?: 'Coordenação' }}</td>
                <td style="padding: 2px 0;"><strong>Período:</strong> {{ $enrollment->start_date->format('d/m/Y') }} a {{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}</td>
            </tr>
        </table>
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Frequência</div>
                <div class="kpi-val">{{ $stats['attendance_rate'] }}%</div>
            </td>
            <td>
                <div class="kpi-label">Progresso</div>
                <div class="kpi-val">{{ $stats['progress_percent'] }}% ({{ $stats['completed_effective'] }}/{{ $stats['total'] }})</div>
            </td>
            <td>
                <div class="kpi-label">Presenças / Repostas</div>
                <div class="kpi-val">{{ $stats['present'] }} / {{ $stats['makeup_completed'] }}</div>
            </td>
            <td>
                <div class="kpi-label">Faltas Pendentes</div>
                <div class="kpi-val">{{ $stats['absent'] }}</div>
            </td>
            <td>
                <div class="kpi-label">Média Geral</div>
                <div class="kpi-val">{{ $gradeStats['average'] !== null ? number_format($gradeStats['average'], 1, ',', '.') : '—' }}</div>
            </td>
        </tr>
    </table>

    <h2>1. Boletim de Notas (Módulos e Participação)</h2>
    @if($enrollment->grades->isNotEmpty())
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 12%;">Data</th>
                    <th style="width: 18%;">Tipo</th>
                    <th style="width: 24%;">Módulo</th>
                    <th style="width: 34%;">Descrição / Observação</th>
                    <th style="width: 12%; text-align: center;">Nota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollment->grades as $g)
                    <tr>
                        <td>{{ $g->evaluated_date->format('d/m/Y') }}</td>
                        <td><strong>{{ $g->typeLabel() }}</strong></td>
                        <td>{{ $g->module_title ?: '—' }}</td>
                        <td>
                            <strong>{{ $g->title }}</strong>
                            @if($g->notes)<br><span style="color:#475569;">{{ $g->notes }}</span>@endif
                        </td>
                        <td style="text-align: center; font-weight: bold; font-size: 10px;">
                            {{ number_format((float)$g->score, 1, ',', '.') }} / {{ number_format((float)$g->max_score, 0) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color:#64748B; font-size: 9px; margin: 4px 0 10px;">Nenhuma nota lançada até o momento.</p>
    @endif

    @if($enrollment->needs->isNotEmpty())
        <h2>2. Acompanhamento Pedagógico & Pontos de Reforço</h2>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 12%;">Data</th>
                    <th style="width: 26%;">Tópico</th>
                    <th style="width: 44%;">Parecer & Recomendação</th>
                    <th style="width: 18%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollment->needs as $n)
                    <tr>
                        <td>{{ $n->created_at->format('d/m/Y') }}</td>
                        <td><strong>{{ $n->topic }}</strong></td>
                        <td>{{ $n->description }}@if($n->recommendation)<br><em>Ação: {{ $n->recommendation }}</em>@endif</td>
                        <td>{{ $n->statusLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>{{ $enrollment->needs->isNotEmpty() ? '3.' : '2.' }} Histórico e Cronograma de Aulas ({{ $enrollment->lessons->count() }} encontros)</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 7%;">#</th>
                <th style="width: 12%;">Data</th>
                <th style="width: 24%;">Módulo</th>
                <th style="width: 41%;">Aula & Conteúdo Ministrado</th>
                <th style="width: 16%;">Situação</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollment->lessons as $l)
                @php
                    $bc = match($l->attendance_status) {
                        'present' => 'b-present',
                        'absent' => 'b-absent',
                        'makeup_scheduled' => 'b-makeup',
                        'makeup_completed' => 'b-done',
                        default => 'b-sched',
                    };
                @endphp
                <tr>
                    <td><strong>{{ str_pad((string)$l->sequence_number, 2, '0', STR_PAD_LEFT) }}</strong></td>
                    <td>{{ $l->scheduled_date->format('d/m/Y') }}</td>
                    <td>{{ $l->module_title }}</td>
                    <td>
                        <strong>{{ $l->lesson_title }}</strong>
                        @if($l->taught_content)<br><span style="color:#0F766E;">Dado em aula: {{ $l->taught_content }}</span>@endif
                        @if($l->makeup_date)<br><span style="color:#92400E;">Reposição: {{ $l->makeup_date->format('d/m/Y') }} {{ $l->makeup_time }}</span>@endif
                    </td>
                    <td><span class="badge {{ $bc }}">{{ $l->statusLabel() }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Documento oficial emitido pelo Portal Acadêmico {{ $schoolName }}.
    </div>
</body>
</html>
