@extends('layouts.portal')

@section('title', 'Configurações & SEO')
@section('page_title', 'Configurações da Escola & Otimização Google (SEO)')
@section('page_subtitle', 'Personalize nome da instituição, dados de contato e meta tags para ranqueamento no Google.')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nome Completo da Escola *</label>
                <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? 'Flow Up • CNI Centro de Formação Profissional') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nome Curto *</label>
                <input type="text" name="school_short_name" value="{{ old('school_short_name', $settings['school_short_name'] ?? 'Flow Up • CNI') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Frase Principal (Subtítulo do Hero)</label>
            <textarea name="school_tagline" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('school_tagline', $settings['school_tagline'] ?? '') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Telefone</label>
                <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">E-mail de Contato</label>
                <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Endereço / Horário de Atendimento</label>
            <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-4">
            <h3 class="text-sm font-extrabold text-brand-teal">Otimização para Buscadores (Google SEO)</h3>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Meta Title Padrão</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $settings['seo_title'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Meta Description Padrão (ideal: 140–160 caracteres)</label>
                <textarea name="seo_description" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('seo_description', $settings['seo_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Palavras-chave (separadas por vírgula)</label>
                <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                Salvar Configurações
            </button>
        </div>
    </form>
</div>
@endsection
