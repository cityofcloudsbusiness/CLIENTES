import React from 'react';
import { CLINIC_CONFIG } from '@/data/mockData';

/**
 * Logo Oficial Dog Clin Veterinária (emblema circular fiel à fachada e ao Instagram @dogclinaraguari)
 */
export function DogClinLogoBadge({
  size = 'md',
  className = '',
}: {
  size?: 'sm' | 'md' | 'lg';
  className?: string;
}) {
  const sizes = {
    sm: 'w-11 h-11 p-1',
    md: 'w-14 h-14 p-1',
    lg: 'w-20 h-20 p-1.5',
  };

  return (
    <div
      className={`rounded-full bg-white border-2 border-[#FFD400] shadow-md flex items-center justify-center overflow-hidden shrink-0 ${sizes[size]} ${className}`}
    >
      <img
        src={CLINIC_CONFIG.logoPath}
        alt="Logo Dog Clin Veterinária"
        className="w-full h-full object-contain"
      />
    </div>
  );
}

/**
 * Selo Circular de Patinha na paleta oficial Azul Royal & Amarelo Dog Clin
 */
export function PawStampBadge({
  variant = 'blue',
  size = 'md',
  className = '',
}: {
  variant?: 'blue' | 'yellow' | 'indigo' | 'soft';
  size?: 'sm' | 'md' | 'lg';
  className?: string;
}) {
  const colors = {
    blue: 'bg-[#1D3FD1] text-[#FFD400]',
    yellow: 'bg-[#FFD400] text-[#1A1D5C]',
    indigo: 'bg-[#1A1D5C] text-[#FFD400]',
    soft: 'bg-[#EBF0FF] text-[#1D3FD1]',
  };

  const sizes = {
    sm: 'w-10 h-10 p-2',
    md: 'w-13 h-13 p-2.5',
    lg: 'w-18 h-18 p-3.5',
  };

  return (
    <div
      className={`rounded-full inline-flex items-center justify-center shadow-sm shrink-0 ${colors[variant]} ${sizes[size]} ${className}`}
      aria-hidden="true"
    >
      <svg viewBox="0 0 64 64" fill="currentColor" className="w-full h-full">
        <path d="M32 34c-8.5 0-15 6.2-15 13.5 0 4.8 3.9 7.5 8.5 7.5 2.4 0 4.3-.8 6.5-.8s4.1.8 6.5.8c4.6 0 8.5-2.7 8.5-7.5C47 40.2 40.5 34 32 34z" />
        <ellipse cx="16.5" cy="28" rx="5.2" ry="7.2" transform="rotate(-22 16.5 28)" />
        <ellipse cx="26.5" cy="20.5" rx="5.2" ry="7.8" transform="rotate(-8 26.5 20.5)" />
        <ellipse cx="37.5" cy="20.5" rx="5.2" ry="7.8" transform="rotate(8 37.5 20.5)" />
        <ellipse cx="47.5" cy="28" rx="5.2" ry="7.2" transform="rotate(22 47.5 28)" />
      </svg>
    </div>
  );
}

/**
 * Marca d'água de patinhas para fundos sutis
 */
export function PawWatermark({ className = '' }: { className?: string }) {
  return (
    <svg
      viewBox="0 0 120 120"
      fill="currentColor"
      className={className}
      aria-hidden="true"
    >
      <g transform="rotate(-16 60 60)">
        <path d="M60 62c-11 0-19 8-19 17 0 6 5 9.5 11 9.5 3 0 5.5-1 8-1s5 1 8 1c6 0 11-3.5 11-9.5 0-9-8-17-19-17z" />
        <ellipse cx="38" cy="52" rx="6.5" ry="9" transform="rotate(-22 38 52)" />
        <ellipse cx="52" cy="42" rx="6.5" ry="10" transform="rotate(-8 52 42)" />
        <ellipse cx="68" cy="42" rx="6.5" ry="10" transform="rotate(8 68 42)" />
        <ellipse cx="82" cy="52" rx="6.5" ry="9" transform="rotate(22 82 52)" />
      </g>
    </svg>
  );
}
