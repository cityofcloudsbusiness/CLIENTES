import React from 'react';

interface BrandProps {
  className?: string;
}

/**
 * Logo oficial recriada em alta definição da Animal Lab (circular perfeita)
 */
export function AnimalLabLogoCircle({ className = 'w-14 h-14' }: BrandProps) {
  return (
    <div
      className={`relative rounded-full overflow-hidden bg-white shadow-sm ring-2 ring-[#233876]/15 shrink-0 ${className}`}
    >
      <img
        src="/images/animal-lab-logo.jpg"
        alt="Logo Animal Lab — Centro de Diagnóstico Veterinário"
        className="w-full h-full object-cover scale-[1.03]"
      />
    </div>
  );
}

/**
 * Patinha azul inspirada diretamente na imagem de referência (Pet Vet Hero)
 */
export function BluePawIcon({ className = 'w-10 h-10' }: BrandProps) {
  return (
    <svg
      viewBox="0 0 64 64"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
      aria-hidden="true"
    >
      <ellipse cx="14.5" cy="27.5" rx="6.2" ry="8.2" transform="rotate(-18 14.5 27.5)" fill="#0B8DF5" />
      <ellipse cx="26.5" cy="17.5" rx="6.5" ry="8.8" transform="rotate(-6 26.5 17.5)" fill="#0B8DF5" />
      <ellipse cx="41.5" cy="18.2" rx="6.4" ry="8.6" transform="rotate(9 41.5 18.2)" fill="#0B8DF5" />
      <ellipse cx="52.2" cy="29.2" rx="5.8" ry="7.8" transform="rotate(24 52.2 29.2)" fill="#0B8DF5" />
      <path
        d="M32.5 29.5C23.5 29.5 16.5 38.2 17.5 46.2C18.3 52.6 24.4 55.2 32.5 54.6C40.6 55.2 46.7 52.6 47.5 46.2C48.5 38.2 41.5 29.5 32.5 29.5Z"
        fill="#0B8DF5"
      />
    </svg>
  );
}

/**
 * Ornamentos vetoriais posicionados matematicamente fora do círculo central (74%)
 * reproduzindo fielmente todos os elementos da imagem de referência (Pet Vet)
 */
export function HeroOrbitDecor({ className = '' }: BrandProps) {
  return (
    <svg
      viewBox="0 0 600 600"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
      aria-hidden="true"
    >
      {/* 1. Círculos concêntricos finos no topo esquerdo */}
      <circle cx="104" cy="172" r="76" stroke="#050E36" strokeWidth="1.8" strokeOpacity="0.82" />
      <circle cx="104" cy="172" r="55" stroke="#050E36" strokeWidth="1.6" strokeOpacity="0.72" />
      <circle cx="104" cy="172" r="34" stroke="#050E36" strokeWidth="1.4" strokeOpacity="0.62" />

      {/* 2. Esfera azul vibrante superior esquerda */}
      <circle cx="156" cy="96" r="32" fill="#0B8DF5" />

      {/* 3. Seta tracejada curva + ponta azul acima do topo da foto */}
      <path
        d="M310 98C296 72 302 48 332 34"
        stroke="#050E36"
        strokeWidth="2.1"
        strokeDasharray="6 6"
        strokeLinecap="round"
      />
      <path
        d="M326 16L359 26L340 54L333 37L326 16Z"
        fill="#0B8DF5"
      />

      {/* 4. Esfera azul grande superior direita */}
      <circle cx="510" cy="172" r="76" fill="#0B8DF5" />

      {/* 5. Anel tracejado escuro cruzando a esfera azul superior direita */}
      <circle
        cx="476"
        cy="156"
        r="64"
        stroke="#050E36"
        strokeWidth="2"
        strokeDasharray="8 7"
        strokeOpacity="0.85"
      />

      {/* 6. Trilha tracejada direita + coração azul flutuante */}
      <path
        d="M508 376C530 388 538 416 556 420C568 422 574 414 576 402"
        stroke="#050E36"
        strokeWidth="2"
        strokeDasharray="5 6"
        strokeLinecap="round"
      />
      <path
        d="M576 380C571.5 374 562 375.5 560 382.5C558 389.5 566.5 396.5 576 404C585.5 396.5 594 389.5 592 382.5C590 375.5 580.5 374 576 380Z"
        fill="#0B8DF5"
      />
    </svg>
  );
}
