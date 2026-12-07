import type { Metadata } from 'next';
import './globals.css';

const SITE_URL = 'https://siteteste2.cityofclouds.com.br';

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  title: 'Animal Lab — Centro de Diagnóstico Veterinário em Araguari | Raio-X e Análises Clínicas',
  description:
    'Laboratório de análises clínicas e centro de diagnóstico por imagem veterinário em Araguari-MG. Hemograma, bioquímico, Raio-X digital e ultrassom para cães e gatos. Credenciado Petlove e Pet Life. Tel: (34) 3246-3013.',
  alternates: {
    canonical: '/',
  },
  openGraph: {
    title: 'Animal Lab — Centro de Diagnóstico Veterinário em Araguari',
    description:
      'Exames laboratoriais, Raio-X digital com manejo acolhedor e laudos ágeis na Av. Minas Gerais, 2526 - Araguari/MG.',
    url: SITE_URL,
    siteName: 'Animal Lab — Centro de Diagnóstico Veterinário',
    locale: 'pt_BR',
    type: 'website',
    images: [
      {
        url: '/images/fachada.jpg',
        width: 1200,
        height: 630,
        alt: 'Fachada da Animal Lab — Centro de Diagnóstico Veterinário em Araguari',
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
          href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet"
        />
      </head>
      <body>{children}</body>
    </html>
  );
}
