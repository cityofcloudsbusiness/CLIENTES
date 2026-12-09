import React from 'react';
import Link from 'next/link';
import { ClubeDoCaoLogoBadge } from '@/components/ui/ClubeDoCaoBrand';

export default function NotFoundPage() {
  return (
    <div className="min-h-screen bg-[#081C4D] text-white flex flex-col items-center justify-center px-4 text-center space-y-6">
      <ClubeDoCaoLogoBadge className="w-20 h-20 rounded-3xl shadow-xl" />
      <div className="space-y-2 max-w-md">
        <span className="font-mono text-xs uppercase tracking-widest text-[#FF4F96] font-bold">
          Erro 404
        </span>
        <h1 className="font-display text-3xl sm:text-4xl font-extrabold">
          Página não encontrada
        </h1>
        <p className="text-sm text-white/75 leading-relaxed">
          O endereço acessado não existe ou foi movido. Volte para a página inicial da Clínica
          Veterinária e Pet Shop Clube do Cão.
        </p>
      </div>
      <Link
        href="/"
        className="px-6 py-3 rounded-xl bg-[#EC3B84] hover:bg-[#D62770] text-white font-bold text-sm shadow-lg transition-colors"
      >
        Voltar ao Início
      </Link>
    </div>
  );
}
