import React from 'react';

type BadgeVariant = 'royal' | 'magenta' | 'cyan' | 'navy' | 'ice';

interface BadgeProps {
  children: React.ReactNode;
  variant?: BadgeVariant;
  className?: string;
}

const variantClasses: Record<BadgeVariant, string> = {
  royal: 'bg-[#EAF2FF] text-[#1D5BC8] border-[#256EE8]/25',
  magenta: 'bg-[#FDEBF3] text-[#C62367] border-[#EC3B84]/25',
  cyan: 'bg-[#E6F9FC] text-[#0E7C90] border-[#22B8CF]/30',
  navy: 'bg-[#081C4D] text-[#78B9FF] border-[#256EE8]/30',
  ice: 'bg-[#F4F7FC] text-[#071742] border-[#071742]/15',
};

export function Badge({ children, variant = 'royal', className = '' }: BadgeProps) {
  return (
    <span
      className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold tracking-wide border ${variantClasses[variant]} ${className}`}
    >
      {children}
    </span>
  );
}
