import type { Metadata, Viewport } from "next";
import { getJsonLd, SITE_URL } from "@/data/catalog";
import "./globals.css";

const PAGE_TITLE =
  "Espaço Mariana Ribas — Saúde Corporal, Head Spa & Estética em Araguari - MG";
const PAGE_DESCRIPTION =
  "Espaço Mariana Ribas em Araguari - MG. Head Spa, Massagem Relaxante, Drenagem Linfática, Liberação Miofascial, Photon Dome, Banho Gold, Escalda Pés e Spa Noiva. Agende pelo WhatsApp (34) 99103-0026.";

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  title: PAGE_TITLE,
  description: PAGE_DESCRIPTION,
  robots: {
    index: true,
    follow: true,
    googleBot: {
      index: true,
      follow: true,
      "max-image-preview": "large",
      "max-snippet": -1,
    },
  },
  alternates: {
    canonical: `${SITE_URL}/`,
  },
  icons: {
    icon: [
      { url: "/favicon-32x32.png", sizes: "32x32", type: "image/png" },
      { url: "/favicon.ico", sizes: "any" },
    ],
    apple: [{ url: "/apple-touch-icon.png", sizes: "180x180" }],
  },
  openGraph: {
    type: "website",
    locale: "pt_BR",
    siteName: "Espaço Mariana Ribas",
    title: PAGE_TITLE,
    description: PAGE_DESCRIPTION,
    url: `${SITE_URL}/`,
    images: [
      {
        url: "/images/opt/og-image.jpg",
        width: 1200,
        height: 630,
        alt: "Atendimento de Head Spa e bem-estar no Espaço Mariana Ribas em Araguari",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: PAGE_TITLE,
    description: PAGE_DESCRIPTION,
    images: ["/images/opt/og-image.jpg"],
  },
};

export const viewport: Viewport = {
  themeColor: "#171512",
  width: "device-width",
  initialScale: 1,
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const jsonLd = getJsonLd();

  return (
    <html lang="pt-BR">
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
          rel="preconnect"
          href="https://fonts.gstatic.com"
          crossOrigin="anonymous"
        />
        <link
          href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap"
          rel="stylesheet"
        />
        <link
          rel="preload"
          as="image"
          href="/images/opt/hero-desktop.webp"
          media="(min-width: 768px)"
          fetchPriority="high"
        />
        <link
          rel="preload"
          as="image"
          href="/images/opt/hero-mobile.webp"
          media="(max-width: 767px)"
          fetchPriority="high"
        />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
        />
      </head>
      <body>{children}</body>
    </html>
  );
}
