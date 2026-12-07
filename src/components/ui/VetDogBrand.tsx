import React from 'react';

/**
 * Emblema Hexagonal oficial inspirado na fachada real da Vet Dog:
 * Hexágono com "Vet" no topo e o "V" integrado ao bastão de Esculápio ( Veterinária )
 */
export function VetDogHexCrest({ className = 'w-12 h-12' }: { className?: string }) {
  return (
    <svg
      viewBox="0 0 100 110"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
      aria-hidden="true"
    >
      {/* Fundo Hexagonal Verde Musgo da Fachada */}
      <polygon
        points="50,4 94,28 94,82 50,106 6,82 6,28"
        fill="#23533D"
        stroke="#1B3B5A"
        strokeWidth="3"
      />
      {/* Borda Interna Branca do Hexágono (fiel à placa da fachada) */}
      <polygon
        points="50,10 88,31 88,79 50,100 12,79 12,31"
        fill="#23533D"
        stroke="#FAF8F3"
        strokeWidth="3.5"
      />
      {/* Texto "Vet" no topo */}
      <text
        x="50"
        y="38"
        textAnchor="middle"
        fill="#D6E040"
        fontFamily="Georgia, serif"
        fontWeight="bold"
        fontSize="19"
        letterSpacing="0.5"
      >
        Vet
      </text>
      {/* Letra V grande com Bastão Veterinário central */}
      <path
        d="M31 46 L50 88 L69 46"
        stroke="#FAF8F3"
        strokeWidth="7.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      {/* Bastão de Esculápio / Serpente no centro do V */}
      <line x1="50" y1="43" x2="50" y2="82" stroke="#D6E040" strokeWidth="2.8" strokeLinecap="round" />
      <circle cx="50" cy="42" r="3" fill="#D6E040" />
      <path
        d="M44 52 C56 50, 44 62, 56 64 C44 68, 54 74, 50 77"
        stroke="#D6E040"
        strokeWidth="2.4"
        fill="none"
        strokeLinecap="round"
      />
    </svg>
  );
}

/**
 * Selo Circular de Patinha (Inspirado na 1ª imagem de referência de layout humano)
 */
export function PawStampBadge({
  variant = 'moss',
  size = 'md',
  className = '',
}: {
  variant?: 'moss' | 'blue' | 'soft';
  size?: 'sm' | 'md' | 'lg';
  className?: string;
}) {
  const colors = {
    moss: 'bg-[#28543E] text-[#FAF8F3]',
    blue: 'bg-[#1D3E5E] text-[#FAF8F3]',
    soft: 'bg-[#E3ECE6] text-[#28543E]',
  };

  const sizes = {
    sm: 'w-10 h-10 p-2',
    md: 'w-14 h-14 p-3',
    lg: 'w-20 h-20 p-4',
  };

  return (
    <div
      className={`rounded-full inline-flex items-center justify-center shadow-sm shrink-0 ${colors[variant]} ${sizes[size]} ${className}`}
      aria-hidden="true"
    >
      <svg viewBox="0 0 64 64" fill="currentColor" className="w-full h-full">
        {/* Almofada principal da pata */}
        <path d="M32 34c-8.5 0-15 6.2-15 13.5 0 4.8 3.9 7.5 8.5 7.5 2.4 0 4.3-.8 6.5-.8s4.1.8 6.5.8c4.6 0 8.5-2.7 8.5-7.5C47 40.2 40.5 34 32 34z" />
        {/* 4 dedos */}
        <ellipse cx="16.5" cy="28" rx="5.2" ry="7.2" transform="rotate(-22 16.5 28)" />
        <ellipse cx="26.5" cy="20.5" rx="5.2" ry="7.8" transform="rotate(-8 26.5 20.5)" />
        <ellipse cx="37.5" cy="20.5" rx="5.2" ry="7.8" transform="rotate(8 37.5 20.5)" />
        <ellipse cx="47.5" cy="28" rx="5.2" ry="7.2" transform="rotate(22 47.5 28)" />
      </svg>
    </div>
  );
}

/**
 * Marca d'água de patinhas inclinadas (como na fachada real da Vet Dog e na 1ª imagem)
 */
export function PawWatermark({ className = '' }: { className?: string }) {
  return (
    <svg
      viewBox="0 0 120 120"
      fill="currentColor"
      className={className}
      aria-hidden="true"
    >
      <g transform="rotate(-18 60 60)">
        <path d="M60 62c-11 0-19 8-19 17 0 6 5 9.5 11 9.5 3 0 5.5-1 8-1s5 1 8 1c6 0 11-3.5 11-9.5 0-9-8-17-19-17z" />
        <ellipse cx="38" cy="52" rx="6.5" ry="9" transform="rotate(-22 38 52)" />
        <ellipse cx="52" cy="42" rx="6.5" ry="10" transform="rotate(-8 52 42)" />
        <ellipse cx="68" cy="42" rx="6.5" ry="10" transform="rotate(8 68 42)" />
        <ellipse cx="82" cy="52" rx="6.5" ry="9" transform="rotate(22 82 52)" />
      </g>
    </svg>
  );
}
