'use client';

import React from 'react';

export type ButtonVariant = 'gold' | 'primary' | 'secondary' | 'whatsapp' | 'urgent';

interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: ButtonVariant;
  size?: 'sm' | 'md' | 'lg';
  fullWidth?: boolean;
  href?: string;
  target?: string;
  rel?: string;
  children: React.ReactNode;
}

export function Button({
  variant = 'primary',
  size = 'md',
  fullWidth = false,
  href,
  target,
  rel,
  className = '',
  children,
  ...props
}: ButtonProps) {
  const baseStyles =
    'inline-flex items-center justify-center gap-2.5 font-bold rounded-full transition-all duration-200 cursor-pointer select-none active:scale-[0.99] disabled:opacity-50 disabled:pointer-events-none';

  const sizeStyles = {
    sm: 'px-4 py-2.5 text-xs tracking-wide',
    md: 'px-5 py-3 text-sm',
    lg: 'px-7 py-3.5 text-sm sm:text-base',
  };

  const variantStyles: Record<ButtonVariant, string> = {
    gold:
      'bg-[#FFD400] hover:bg-[#EBC300] text-[#1A1D5C] shadow-lg shadow-[#FFD400]/25 border border-[#EBC300]',
    primary:
      'bg-[#1D3FD1] hover:bg-[#152D9C] text-white shadow-md shadow-[#1D3FD1]/25 border border-white/10',
    secondary:
      'bg-[#F3F6FF] hover:bg-[#E4ECFF] text-[#1A1D5C] border border-[#1D3FD1]/20 shadow-sm',
    whatsapp:
      'bg-[#1FA855] hover:bg-[#198F47] text-white shadow-lg shadow-[#1FA855]/25 border border-white/15',
    urgent:
      'bg-[#E53935] hover:bg-[#C62828] text-white shadow-lg shadow-[#E53935]/25 border border-white/15',
  };

  const combinedClassName = `${baseStyles} ${sizeStyles[size]} ${variantStyles[variant]} ${
    fullWidth ? 'w-full' : ''
  } ${className}`;

  if (href) {
    return (
      <a href={href} target={target} rel={rel} className={combinedClassName}>
        {children}
      </a>
    );
  }

  return (
    <button className={combinedClassName} {...props}>
      {children}
    </button>
  );
}
