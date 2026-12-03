<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ficha de Módulo Intensivo — {{ $intensive->student->name }}</title>
    <style>
        @page { margin: 22px 26px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0F2537; font-size: 10px; line-height: 1.4; }
        .header { border-bottom: 3px solid #00BFA6; padding-bottom: 10px; margin-bottom: 14px; }
        .header table { width: 100%; border-collapse: collapse; }
        .logo { height: 38px; }
        .title { font-size: 15px; font-weight: bold; color: #0F2537; margin: 0; }
        .subtitle { font-size: 9px; color: #64748B; margin: 2px 0 0; }
        .box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px; margin-bottom: 12px; }
        h2 { font-size: 11px; text-transform: uppercase; background: #0F2537; color: #FFC727; padding: 5px 8px; margin: 14px 0 6px; border-radius: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #F1F5F9; color: #0F2537; font-size: 8.5px; text-transform: uppercase; padding: 5px 6px; border: 1px solid #CBD5E1; text-align: left; }
        table.data td { padding: 5px 6px; border: 1px solid #E2E8F0; vertical-align: top; font-size: 9px; }
        .sig-table { width: 100%; margin-top: 34px; border-collapse: collapse; }
        .sig-table td { width: 50%; text-align: center; padding: 0 24px; }
        .sig-line { border-top: 1px solid #0F2537; padding-top: 4px; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 35%;">@if($logo)<img src="{{ $logo }}" class="logo" alt="Logo">@endif</td>
                <td style="text-align: right;">
                    <p class="title">FICHA INDIVIDUAL DE MÓDULO INTENSIVO</p>
                    <p class="subtitle">{{ $schoolName }} • Emitido em {{ now()->format('d/m/Y H:i') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table style="width: 100%; border-collapse: collapse; font-size: 9.5px;">
            <tr>
                <td style="width: 55%; padding: 2px 0;"><strong>Aluno:</strong> {{ $intensive->student->name }}</td>
                <td style="width: 45%; padding: 2px 0;"><strong>Situação:</strong> {{ $intensive->statusLabel() }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;"><strong>Módulo Intensivo:</strong> {{ $intensive->title }}</td>
                <td style="padding: 2px 0;"><strong>Professor:</strong> {{ $intensive->teacher?->name ?: 'Coordenação' }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;"><strong>Carga Horária:</strong> {{ $metrics['formatted_time'] }} cumpridas de {{ number_format((float)$intensive->planned_hours, 1, ',', '.') }}h ({{ $metrics['progress_percent'] }}%)</td>
                <td style="padding: 2px 0;"><strong>Nota Final:</strong> {{ $intensive->final_grade !== null ? number_format((float)$intensive->final_grade, 1, ',', '.') : '—' }} • Início: {{ $intensive->start_date->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>

    @if($intensive->syllabus_notes)
        <h2>1. Ementa / Conteúdo Previsto do Intensivo</h2>
        <div class="box">{{ $intensive->syllabus_notes }}</div>
    @endif

    <h2>Registro de Encontros (Carga Horária Variável)</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">#</th>
                <th style="width: 13%;">Data / Hora</th>
                <th style="width: 12%;">Tempo</th>
                <th style="width: 45%;">Conteúdo Trabalhado & Observações</th>
                <th style="width: 24%;">Presença / Reposição</th>
            </tr>
        </thead>
        <tbody>
            @forelse($intensive->sessions as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->session_date->format('d/m/Y') }}<br>{{ $s->start_time }}</td>
                    <td><strong>{{ $s->formattedDuration() }}</strong><br>({{ $s->duration_minutes }}m)</td>
                    <td>
                        {{ $s->content_taught }}
                        @if($s->observations)<br><em>Obs: {{ $s->observations }}</em>@endif
                    </td>
                    <td>
                        <strong>{{ $s->statusLabel() }}</strong>
                        @if($s->makeup_date)<br>Reposição: {{ $s->makeup_date->format('d/m/Y') }} {{ $s->makeup_time }}@endif
                        @if($s->makeup_notes)<br>{{ $s->makeup_notes }}@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; color: #64748B;">Nenhum encontro registrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Parecer e Detalhamentos para Conclusão da Ficha</h2>
    <div class="box">
        {{ $intensive->conclusion_notes ?: 'Ficha em andamento — detalhamento de conclusão ainda não preenchido.' }}
        @if($intensive->completed_at)
            <p style="margin: 6px 0 0; font-size: 8.5px; color: #0F766E;"><strong>Concluído em:</strong> {{ $intensive->completed_at->format('d/m/Y H:i') }}</p>
        @endif
    </div>

    <table class="sig-table">
        <tr>
            <td><div class="sig-line">Assinatura do Professor ({{ $intensive->teacher?->name ?: 'Docente' }})</div></td>
            <td><div class="sig-line">Assinatura da Coordenação / Aluno</div></td>
        </tr>
    </table>
</body>
</html>
