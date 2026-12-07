import type { Metadata } from 'next';
import './globals.css';

const SITE_URL = 'https://siteteste.cityofclouds.com.br';

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  title: 'Dog Clin Veterinária — Clínica, Banho & Tosa com Táxi PET e Pet Shop | Araguari - MG',
  description:
    'Há 16 anos em Araguari cuidando do seu pet. Clínica Veterinária, Cirurgia, Vacinação, Banho & Tosa com Táxi PET e Pet Shop com Rações PremieR. Av. Cel. Teodolino Pereira de Araújo, 2405.',
  alternates: {
    canonical: '/',
  },
  openGraph: {
    title: 'Dog Clin Veterinária — Clínica, Banho & Tosa e Pet Shop | Araguari - MG',
    description:
      'Há 16 anos cuidando dos pets de Araguari. Consultas, vacinas, cirurgias, Banho & Tosa com Táxi PET e Rações PremieR Super Premium.',
    url: SITE_URL,
    siteName: 'Dog Clin Veterinária',
    locale: 'pt_BR',
    type: 'website',
    images: [
      {
        url: '/images/dogclin-fachada.jpg',
        width: 783,
        height: 417,
        alt: 'Fachada da Dog Clin Veterinária em Araguari - MG',
      },
    ],
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="pt-BR">
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet"
        />
      </head>
      <body>{children}</body>
    </html>
  );
}
