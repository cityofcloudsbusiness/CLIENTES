import React from 'react';

interface BadgeProps {
  children: React.ReactNode;
  variant?: 'olive' | 'navy' | 'sand' | 'terracotta' | 'glass';
  className?: string;
}

export function Badge({ children, variant = 'olive', className = '' }: BadgeProps) {
  const styles = {
    olive: 'bg-[#3B5339]/12 text-[#3B5339] border border-[#3B5339]/25',
    navy: 'bg-[#1B2A4A] text-[#F9F8F6] border border-white/15',
    sand: 'bg-[#EFECE6] text-[#1B2A4A] border border-[#1B2A4A]/15',
    terracotta: 'bg-[#C2593F]/15 text-[#C2593F] border border-[#C2593F]/30',
    glass: 'bg-white/10 backdrop-blur-md text-[#F9F8F6] border border-white/20',
  };

  return (
    <span
      className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold tracking-wide ${styles[variant]} ${className}`}
    >
      {children}
    </span>
  );
}
