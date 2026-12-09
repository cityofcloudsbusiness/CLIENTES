import React from 'react';

type ButtonVariant = 'primary' | 'secondary' | 'outlineLight' | 'outlineDark' | 'whatsapp';
type ButtonSize = 'sm' | 'md' | 'lg';

interface ButtonProps {
  children: React.ReactNode;
  variant?: ButtonVariant;
  size?: ButtonSize;
  href?: string;
  target?: string;
  rel?: string;
  type?: 'button' | 'submit' | 'reset';
  onClick?: () => void;
  className?: string;
  ariaLabel?: string;
}

const variantStyles: Record<ButtonVariant, string> = {
  primary:
    'bg-[#EC3B84] hover:bg-[#D62770] text-white shadow-lg shadow-[#EC3B84]/30 border border-transparent',
  secondary:
    'bg-[#256EE8] hover:bg-[#1B5AC4] text-white shadow-lg shadow-[#256EE8]/30 border border-transparent',
  outlineLight:
    'bg-transparent hover:bg-white/10 text-white border-[1.5px] border-white/75 hover:border-white',
  outlineDark:
    'bg-white hover:bg-[#F4F7FC] text-[#071742] border-[1.5px] border-[#071742]/20 hover:border-[#256EE8]',
  whatsapp:
    'bg-[#1D8F4E] hover:bg-[#16733E] text-white shadow-lg shadow-[#1D8F4E]/25 border border-transparent',
};

const sizeStyles: Record<ButtonSize, string> = {
  sm: 'px-4 py-2 text-xs rounded-lg',
  md: 'px-5 py-2.5 text-sm rounded-xl',
  lg: 'px-7 py-3.5 text-sm sm:text-base rounded-xl',
};

export function Button({
  children,
  variant = 'primary',
  size = 'md',
  href,
  target,
  rel,
  type = 'button',
  onClick,
  className = '',
  ariaLabel,
}: ButtonProps) {
  const classes = `inline-flex items-center justify-center gap-2 font-bold transition-all duration-200 hover:-translate-y-0.5 cursor-pointer ${variantStyles[variant]} ${sizeStyles[size]} ${className}`;

  if (href) {
    return (
      <a
        href={href}
        target={target}
        rel={rel || (target === '_blank' ? 'noopener noreferrer' : undefined)}
        aria-label={ariaLabel}
        className={classes}
      >
        {children}
      </a>
    );
  }

  return (
    <button type={type} onClick={onClick} aria-label={ariaLabel} className={classes}>
      {children}
    </button>
  );
}
