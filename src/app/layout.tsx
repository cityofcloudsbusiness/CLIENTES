import type { Metadata } from 'next';
import { Plus_Jakarta_Sans, Outfit, JetBrains_Mono } from 'next/font/google';
import { CLINIC_CONFIG } from '@/data/clinicData';
import './globals.css';

const jakarta = Plus_Jakarta_Sans({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700', '800'],
  variable: '--font-jakarta',
  display: 'swap',
});

const outfit = Outfit({
  subsets: ['latin'],
  weight: ['600', '700', '800'],
  variable: '--font-outfit',
  display: 'swap',
});

const jetbrains = JetBrains_Mono({
  subsets: ['latin'],
  weight: ['400', '500', '600'],
  variable: '--font-jetbrains',
  display: 'swap',
});

export const metadata: Metadata = {
  metadataBase: new URL(CLINIC_CONFIG.siteUrl),
  title:
    'Clube do Cão — Clínica Veterinária e Pet Shop em Araguari | Consultas, Banho e Tosa e Rações',
  description:
    'Clínica Veterinária e Pet Shop Clube do Cão na Rua Uberaba, 305 - Centro, Araguari-MG. Consultas clínicas, vacinação, exames, banho e tosa, farmácia veterinária e rações PremieR e Golden. Tel: (34) 3246-6087 | WhatsApp: (34) 98858-7525.',
  keywords: [
    'Clube do Cão Araguari',
    'Clínica Veterinária Araguari',
    'Pet Shop Araguari',
    'Banho e Tosa Araguari',
    'Veterinário Centro Araguari',
    'Ração Premier Araguari',
    'Vacina cachorro gato Araguari',
  ],
  alternates: {
    canonical: '/',
  },
  openGraph: {
    title: 'Clube do Cão — Clínica Veterinária e Pet Shop em Araguari',
    description:
      'Cuidado veterinário ético, vacinas, banho e tosa carinhoso e pet shop completo na Rua Uberaba, 305 - Centro, Araguari/MG.',
    url: CLINIC_CONFIG.siteUrl,
    siteName: 'Clube do Cão — Clínica Veterinária e Pet Shop',
    locale: 'pt_BR',
    type: 'website',
    images: [
      {
        url: '/images/fachada.webp',
        width: 680,
        height: 383,
        alt: 'Fachada da Clínica Veterinária e Pet Shop Clube do Cão em Araguari-MG',
      },
    ],
  },
  twitter: {
    card: 'summary_large_image',
    title: 'Clube do Cão — Clínica Veterinária e Pet Shop em Araguari',
    description:
      'Consultas veterinárias, vacinas, exames, banho e tosa e rações Super Premium no Centro de Araguari-MG.',
    images: ['/images/fachada.webp'],
  },
};

const structuredData = {
  '@context': 'https://schema.org',
  '@type': ['VeterinaryCare', 'PetStore'],
  name: 'Clube do Cão — Clínica Veterinária e Pet Shop',
  url: CLINIC_CONFIG.siteUrl,
  image: `${CLINIC_CONFIG.siteUrl}/images/fachada.webp`,
  telephone: '+55-34-3246-6087',
  priceRange: '$$',
  address: {
    '@type': 'PostalAddress',
    streetAddress: 'Rua Uberaba, 305 - Centro',
    addressLocality: 'Araguari',
    addressRegion: 'MG',
    postalCode: '38440-252',
    addressCountry: 'BR',
  },
  openingHoursSpecification: [
    {
      '@type': 'OpeningHoursSpecification',
      dayOfWeek: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
      opens: '08:00',
      closes: '18:15',
    },
    {
      '@type': 'OpeningHoursSpecification',
      dayOfWeek: 'Saturday',
      opens: '08:00',
      closes: '14:00',
    },
  ],
  sameAs: [CLINIC_CONFIG.instagramUrl, CLINIC_CONFIG.facebookUrl],
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html
      lang="pt-BR"
      className={`${jakarta.variable} ${outfit.variable} ${jetbrains.variable}`}
    >
      <head>
        <link rel="preload" as="image" href="/images/fachada.webp" />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(structuredData) }}
        />
      </head>
      <body>{children}</body>
    </html>
  );
}
