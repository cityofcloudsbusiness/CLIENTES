@extends('layouts.portal')

@section('title', 'Backup Geral JSON')
@section('page_title', 'Backup Geral do Sistema (JSON)')
@section('page_subtitle', 'Gere e baixe backups completos em JSON com todos os dados da escola, salvos diretamente em public_html/backup/ com proteção .htaccess.')

@section('header_actions')
    <form method="POST" action="{{ route('admin.backups.generate') }}">
        @csrf
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs sm:text-sm shadow-xs cursor-pointer transition">
            ⬇ Gerar Backup JSON Agora
        </button>
    </form>
@endsection

@section('content')
<div class="bg-brand-navy text-white rounded-2xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-extrabold">Protegido contra acesso público (.htaccess 403)</span>
        <h2 class="text-lg font-extrabold mt-2">Pasta Física no Servidor: <code class="text-[#FFC727]">{{ $backupDirDisplay }}</code></h2>
        <p class="text-xs text-slate-300 mt-1 max-w-2xl">
            Cada backup exporta todas as 18 tabelas do banco (alunos, responsáveis, professores, cursos, grades modelo, turmas, matrículas, presenças, diários de classe, notas, reposições, intensivos, feriados e configurações) em um único arquivo JSON legível.
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <h2 class="font-extrabold text-brand-navy">Backups Salvos em <code class="text-xs bg-slate-100 px-2 py-0.5 rounded">{{ $backupDirDisplay }}</code> ({{ $files->count() }})</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($files as $file)
            <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70">
                <div>
                    <p class="font-extrabold text-sm text-brand-navy font-mono">{{ $file['name'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Gerado em {{ $file['modified_at'] }} • Tamanho: {{ $file['size_human'] }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.backups.download', $file['name']) }}" class="px-4 py-2 rounded-xl bg-teal-50 text-teal-800 hover:bg-teal-100 text-xs font-extrabold">
                        ⬇ Baixar JSON
                    </a>
                    <form method="POST" action="{{ route('admin.backups.destroy', $file['name']) }}" onsubmit="return confirm('Excluir este backup do servidor?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold cursor-pointer">Excluir</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-400">
                Nenhum backup gerado ainda. Clique em <strong>"Gerar Backup JSON Agora"</strong> acima!
            </div>
        @endforelse
    </div>
</div>
@endsection
