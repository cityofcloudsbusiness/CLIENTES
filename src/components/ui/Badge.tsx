import React from 'react';

type BadgeVariant = 'sky' | 'navy' | 'drop' | 'ice' | 'outline';

interface BadgeProps {
  children: React.ReactNode;
  variant?: BadgeVariant;
  className?: string;
}

const variantClasses: Record<BadgeVariant, string> = {
  sky: 'bg-white text-[#050E36] border border-[#050E36]/18 border-l-[3px] border-l-[#0B8DF5]',
  navy: 'bg-[#050E36] text-white border border-[#050E36]',
  drop: 'bg-white text-[#050E36] border border-[#050E36]/18 border-l-[3px] border-l-[#C24124]',
  ice: 'bg-[#F4F7FC] text-[#050E36] border border-[#050E36]/18 border-l-[3px] border-l-[#233876]',
  outline: 'bg-transparent text-[#050E36] border border-[#050E36]/25',
};

export function Badge({ children, variant = 'sky', className = '' }: BadgeProps) {
  return (
    <span
      className={`inline-flex items-center px-3 py-1.5 rounded-none text-[11px] font-sans font-bold uppercase tracking-[0.12em] leading-none ${variantClasses[variant]} ${className}`}
    >
      {children}
    </span>
  );
}
