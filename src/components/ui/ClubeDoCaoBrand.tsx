import React from 'react';

interface BrandProps {
  className?: string;
}

/**
 * Emblema oficial inspirado fielmente na placa da fachada da Clube do Cão:
 * silhueta de cão e gato formando um coração integrado a um estetoscópio com patinha.
 */
export function ClubeDoCaoLogoBadge({ className = 'w-12 h-12' }: BrandProps) {
  return (
    <svg
      viewBox="0 0 80 80"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
      aria-hidden="true"
    >
      <defs>
        <linearGradient id="cdcSignBg" x1="8" y1="6" x2="72" y2="74" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stopColor="#3B86F6" />
          <stop offset="100%" stopColor="#1E5FD6" />
        </linearGradient>
      </defs>

      <rect x="2" y="2" width="76" height="76" rx="20" fill="url(#cdcSignBg)" />
      <rect x="2" y="2" width="76" height="76" rx="20" stroke="#EC3B84" strokeOpacity="0.45" strokeWidth="2" />

      {/* Patinhas decorativas sutis */}
      <circle cx="17" cy="20" r="1.6" fill="#FFFFFF" fillOpacity="0.85" />
      <circle cx="63" cy="18" r="1.6" fill="#FFFFFF" fillOpacity="0.85" />

      {/* Coração + Cão (esquerda) + Gato (direita) + Estetoscópio */}
      <path
        d="M40 53.5C30 46 19.5 39 19.5 29.5C19.5 24 23.8 20.5 28.5 20.5C32.4 20.5 35.6 22.8 37.3 25.5"
        stroke="#FFFFFF"
        strokeWidth="2.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      {/* Orelha e focinho do cãozinho à esquerda */}
      <path
        d="M22.5 27.5C22.5 23.5 25.2 21 28.2 21.8C30.2 22.4 31.6 24.4 32.8 26.8C34.1 26.8 35.2 27.8 35 29.1C34.8 30.2 33.8 31 32.5 31.2"
        stroke="#FFFFFF"
        strokeWidth="2.2"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      {/* Rostinho e orelhas do gato à direita */}
      <path
        d="M42.7 25.5C44.4 22.8 47.6 20.5 51.5 20.5C56.2 20.5 60.5 24 60.5 29.5C60.5 39 50 46 40 53.5"
        stroke="#FFFFFF"
        strokeWidth="2.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      <path
        d="M44.5 24.2L45.5 18.8L49.5 21.5M53.5 21.5L57.5 18.8L58.5 24.2"
        stroke="#FFFFFF"
        strokeWidth="2.1"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      {/* Bigodes do gato */}
      <path
        d="M55.5 28.5H61M55.5 31.2H60.5M47 28.5H42.5M47 31.2H43"
        stroke="#FFFFFF"
        strokeWidth="1.6"
        strokeLinecap="round"
      />
      {/* Olhos */}
      <circle cx="27.2" cy="26.5" r="1.2" fill="#FFFFFF" />
      <circle cx="49.2" cy="27" r="1.2" fill="#FFFFFF" />
      <circle cx="53.8" cy="27" r="1.2" fill="#FFFFFF" />

      {/* Tubo do estetoscópio descendo até a patinha */}
      <path
        d="M40 53.5C40 60.5 46 64 52.5 62.5C56.8 61.5 59.5 58.2 60 54.5"
        stroke="#FFFFFF"
        strokeWidth="2.5"
        strokeLinecap="round"
      />
      <circle cx="60.5" cy="51.5" r="4.5" fill="#EC3B84" stroke="#FFFFFF" strokeWidth="2" />
      <circle cx="60.5" cy="51.5" r="1.5" fill="#FFFFFF" />
    </svg>
  );
}

export function BoneDecorIcon({ className = 'w-7 h-7' }: BrandProps) {
  return (
    <svg viewBox="0 0 48 24" fill="currentColor" className={className} aria-hidden="true">
      <path d="M10.5 5.5a4.5 4.5 0 0 0-6.2 6.2 4.5 4.5 0 1 0 6.2 6.8l.8-.8h25.4l.8.8a4.5 4.5 0 1 0 6.2-6.8 4.5 4.5 0 1 0-6.2-6.2l-.8.8H11.3l-.8-.8Z" />
    </svg>
  );
}

export function PawDecorIcon({ className = 'w-6 h-6' }: BrandProps) {
  return (
    <svg viewBox="0 0 32 32" fill="currentColor" className={className} aria-hidden="true">
      <circle cx="9.5" cy="11.5" r="2.6" />
      <circle cx="16" cy="8.5" r="2.6" />
      <circle cx="22.5" cy="11.5" r="2.6" />
      <path d="M16 14.5c-4.2 0-7.2 3.2-7.2 6.7 0 2.4 1.8 4 4.1 4 1.3 0 2.1-.6 3.1-.6s1.8.6 3.1.6c2.3 0 4.1-1.6 4.1-4 0-3.5-3-6.7-7.2-6.7Z" />
    </svg>
  );
}
