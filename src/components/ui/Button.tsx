import React from 'react';

type ButtonVariant = 'primary' | 'navy' | 'outline' | 'whatsapp' | 'ghost';
type ButtonSize = 'sm' | 'md' | 'lg';

interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: ButtonVariant;
  size?: ButtonSize;
  href?: string;
  target?: string;
  rel?: string;
  children: React.ReactNode;
}

const variantStyles: Record<ButtonVariant, string> = {
  primary:
    'bg-[#0B8DF5] hover:bg-[#0574CF] text-white shadow-md shadow-[#0B8DF5]/25 border border-transparent',
  navy:
    'bg-[#050E36] hover:bg-[#0B194D] text-white shadow-md shadow-[#050E36]/20 border border-transparent',
  outline:
    'bg-white hover:bg-[#F4F7FC] text-[#050E36] border border-[#0B8DF5] hover:border-[#0574CF]',
  whatsapp:
    'bg-[#1D8F4E] hover:bg-[#16733E] text-white shadow-md shadow-[#1D8F4E]/25 border border-transparent',
  ghost:
    'bg-transparent hover:bg-[#F4F7FC] text-[#050E36] border border-transparent',
};

const sizeStyles: Record<ButtonSize, string> = {
  sm: 'px-4 py-2 text-xs',
  md: 'px-6 py-3 text-sm',
  lg: 'px-7 py-3.5 text-sm sm:text-base',
};

export function Button({
  variant = 'primary',
  size = 'md',
  href,
  target,
  rel,
  className = '',
  children,
  ...props
}: ButtonProps) {
  const baseClasses = `inline-flex items-center justify-center gap-2 font-semibold rounded-md transition-all duration-200 cursor-pointer active:scale-[0.98] ${variantStyles[variant]} ${sizeStyles[size]} ${className}`;

  if (href) {
    return (
      <a href={href} target={target} rel={rel} className={baseClasses}>
        {children}
      </a>
    );
  }

  return (
    <button className={baseClasses} {...props}>
      {children}
    </button>
  );
}
