"use client";

import { useEffect, useRef, useState } from "react";
import { Menu, X, ChevronLeft, ChevronRight } from "lucide-react";
import {
  BRAND_TAGS,
  CATALOG,
  CategoryKey,
  FILTER_TABS,
  INSTAGRAM_HANDLE,
  INSTAGRAM_URL,
  MAPS_URL,
  PHOTON_BENEFITS,
  PILLARS,
  POLICIES,
  SERVICE_OPTION_GROUPS,
  WHATSAPP_DEFAULT_URL,
  WHATSAPP_DISPLAY,
  WHATSAPP_NUMBER,
} from "@/data/catalog";

const NAV_LINKS = [
  { href: "#espaco", label: "Espaço" },
  { href: "#headspa", label: "Head Spa" },
  { href: "#servicos", label: "Serviços & Preços" },
  { href: "#photon-dome", label: "Photon Dome" },
  { href: "#politica", label: "Agendamento" },
  { href: "#galeria", label: "Galeria" },
];

export default function SpaLanding() {
  const [scrolled, setScrolled] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);
  const [activeCategory, setActiveCategory] = useState<CategoryKey>("todos");
  const [slide, setSlide] = useState(0);

  // Form state
  const [name, setName] = useState("");
  const [phone, setPhone] = useState("");
  const [service, setService] = useState("");
  const [date, setDate] = useState("");
  const [period, setPeriod] = useState("");
  const [notes, setNotes] = useState("");
  const [feedback, setFeedback] = useState("");
  const [minDate, setMinDate] = useState("");

  const heroRef = useRef<HTMLElement | null>(null);
  const nameInputRef = useRef<HTMLInputElement | null>(null);
  const touchStartX = useRef(0);

  const totalSlides = 3;

  useEffect(() => {
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, "0");
    const dd = String(today.getDate()).padStart(2, "0");
    setMinDate(`${yyyy}-${mm}-${dd}`);
  }, []);

  // Navbar scrolled state
  useEffect(() => {
    const heroEl = heroRef.current;
    if (!heroEl || !("IntersectionObserver" in window)) return;
    const obs = new IntersectionObserver(
      ([entry]) => setScrolled(!entry.isIntersecting),
      { threshold: 0.08 }
    );
    obs.observe(heroEl);
    return () => obs.disconnect();
  }, []);

  // Escape key closes mobile menu
  useEffect(() => {
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") setMenuOpen(false);
    };
    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, []);

  // Auto-advance gallery
  useEffect(() => {
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduced) return;
    const id = window.setInterval(() => {
      if (!document.hidden) {
        setSlide((prev) => (prev + 1) % totalSlides);
      }
    }, 6000);
    return () => window.clearInterval(id);
  }, []);

  function handleQuickSelect(selectedService: string) {
    setService(selectedService);
    setFeedback("");
    const target = document.getElementById("agendamento");
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    }
    window.setTimeout(() => {
      nameInputRef.current?.focus({ preventScroll: true });
    }, 550);
  }

  function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const trimmedName = name.trim();
    const trimmedService = service.trim();

    if (!trimmedName || !trimmedService) {
      setFeedback("Por favor, informe seu nome e selecione o serviço desejado.");
      if (!trimmedName) nameInputRef.current?.focus();
      return;
    }

    let formattedDate = "";
    if (date) {
      const parts = date.split("-");
      if (parts.length === 3) formattedDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
    }

    const lines = [
      "Olá! Gostaria de agendar um horário no *Espaço Mariana Ribas*.",
      "",
      `*Nome:* ${trimmedName}`,
      phone.trim() ? `*Telefone:* ${phone.trim()}` : null,
      `*Serviço escolhido:* ${trimmedService}`,
      formattedDate ? `*Data preferida:* ${formattedDate}` : null,
      period ? `*Período:* ${period}` : null,
      notes.trim() ? `*Observações:* ${notes.trim()}` : null,
    ].filter(Boolean);

    const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(
      lines.join("\n")
    )}`;
    setFeedback("Abrindo o WhatsApp com os detalhes do seu agendamento…");
    window.open(url, "_blank", "noopener,noreferrer");
  }

  const filteredCatalog =
    activeCategory === "todos"
      ? CATALOG
      : CATALOG.filter((item) => item.cat === activeCategory);

  return (
    <>
      <a
        href="#conteudo-principal"
        className="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-ink focus:text-gold focus:px-4 focus:py-2 focus:text-xs focus:tracking-widest focus:uppercase"
      >
        Pular para o conteúdo
      </a>

      {/* NAVBAR */}
      <header>
        <nav
          aria-label="Navegação principal"
          className={`fixed top-0 left-0 right-0 z-50 px-6 md:px-14 transition-all duration-400 ${
            scrolled
              ? "navbar-scrolled bg-cream/95 backdrop-blur-md border-b border-line shadow-sm py-3"
              : "py-5"
          }`}
        >
          <div className="max-w-7xl mx-auto flex items-center justify-between gap-6">
            <a
              href="#hero"
              className="flex items-center shrink-0"
              aria-label="Espaço Mariana Ribas — Início"
            >
              <img
                src="/images/opt/logo.webp"
                alt="Mariana Ribas Saúde Corporal"
                width={360}
                height={231}
                decoding="async"
                className="nav-logo-img h-11 md:h-12 w-auto"
              />
            </a>

            <ul className="hidden lg:flex items-center gap-8">
              {NAV_LINKS.map((link) => (
                <li key={link.href}>
                  <a
                    href={link.href}
                    className={`font-sans text-[0.62rem] tracking-[0.26em] uppercase transition-colors ${
                      scrolled
                        ? "text-ink-soft hover:text-gold"
                        : "text-white/85 hover:text-gold-light"
                    }`}
                  >
                    {link.label}
                  </a>
                </li>
              ))}
            </ul>

            <a
              href="#agendamento"
              className={`hidden lg:inline-block border font-sans text-[0.6rem] tracking-[0.32em] uppercase px-6 py-3 transition-all duration-300 ${
                scrolled
                  ? "border-olive text-olive hover:bg-olive hover:text-white"
                  : "border-white/45 text-white/90 hover:border-gold-light hover:bg-gold-light hover:text-ink"
              }`}
            >
              Agendar
            </a>

            <button
              type="button"
              onClick={() => setMenuOpen((prev) => !prev)}
              aria-expanded={menuOpen}
              aria-controls="mobile-menu"
              aria-label={menuOpen ? "Fechar menu" : "Abrir menu"}
              className={`lg:hidden p-2 -mr-2 cursor-pointer ${
                scrolled ? "text-ink" : "text-white"
              }`}
            >
              {menuOpen ? <X size={24} /> : <Menu size={24} />}
            </button>
          </div>
        </nav>

        {/* MOBILE MENU */}
        <div
          id="mobile-menu"
          className={`fixed top-0 left-0 right-0 z-40 pt-20 lg:hidden overflow-hidden transition-all duration-400 ${
            menuOpen ? "max-h-[480px] opacity-100" : "max-h-0 opacity-0 pointer-events-none"
          }`}
        >
          <div className="bg-cream border-b border-line px-8 py-8 flex flex-col gap-5 shadow-xl">
            {NAV_LINKS.map((link) => (
              <a
                key={link.href}
                href={link.href}
                onClick={() => setMenuOpen(false)}
                className="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1"
              >
                {link.label}
              </a>
            ))}
            <a
              href="#agendamento"
              onClick={() => setMenuOpen(false)}
              className="btn-gold text-center mt-2"
            >
              Agendar Experiência
            </a>
          </div>
        </div>
      </header>

      <main id="conteudo-principal">
        {/* HERO */}
        <section
          id="hero"
          ref={heroRef}
          className="relative min-h-[100svh] h-screen overflow-hidden bg-ink"
        >
          <picture className="absolute inset-0 block w-full h-full">
            <source
              media="(min-width: 768px)"
              srcSet="/images/opt/hero-desktop.webp"
              type="image/webp"
            />
            <img
              src="/images/opt/hero-mobile.webp"
              alt="Atendimento terapêutico no Espaço Mariana Ribas em Araguari - MG"
              width={1440}
              height={900}
              fetchPriority="high"
              decoding="async"
              className="hero-bg-img w-full h-full object-cover object-center"
            />
          </picture>
          <div className="absolute inset-0 bg-gradient-to-b from-black/65 via-black/45 to-ink/90 pointer-events-none" />
          <div className="absolute inset-0 bg-gradient-to-r from-olive/40 via-transparent to-black/35 pointer-events-none" />

          <div
            className="absolute top-28 left-8 hidden md:block pointer-events-none"
            aria-hidden="true"
          >
            <div className="w-10 h-px bg-white/25" />
            <div className="w-px h-10 bg-white/25" />
          </div>
          <div
            className="absolute top-28 right-8 hidden md:block pointer-events-none"
            aria-hidden="true"
          >
            <div className="w-10 h-px bg-white/25 ml-auto" />
            <div className="w-px h-10 bg-white/25 ml-auto" />
          </div>

          <div className="relative z-10 h-full flex flex-col items-center justify-center text-white text-center px-6 pt-16">
            <p className="hero-el font-sans text-[0.58rem] sm:text-[0.62rem] tracking-[0.45em] uppercase text-gold-light mb-6">
              ✦ &nbsp; Espaço Mariana Ribas · Araguari — MG &nbsp; ✦
            </p>
            <h1 className="hero-el font-serif font-light leading-[0.96] mb-6 text-5xl sm:text-6xl md:text-7xl lg:text-[5.25rem] max-w-4xl">
              Seu Refúgio de
              <br />
              <em className="italic text-gold-light">Equilíbrio</em> e Bem-Estar.
            </h1>
            <div
              className="hero-el flex items-center gap-4 mb-7"
              aria-hidden="true"
            >
              <div className="w-10 h-px bg-gold/60" />
              <div className="w-1.5 h-1.5 rotate-45 bg-gold/70 shrink-0" />
              <div className="w-10 h-px bg-gold/60" />
            </div>
            <p className="hero-el font-sans font-light text-white/80 text-sm sm:text-[0.92rem] max-w-xl mb-10 leading-[1.85]">
              No Espaço Mariana Ribas, unimos técnicas manuais e tecnologias
              terapêuticas para renovar sua energia, aliviar dores e promover o
              relaxamento profundo que seu corpo merece.
            </p>
            <div className="hero-el flex flex-col sm:flex-row items-center gap-4">
              <a href="#servicos" className="btn-gold-solid">
                Ver Serviços &amp; Preços
              </a>
              <a href="#agendamento" className="btn-outline-light">
                Agendar Horário
              </a>
            </div>
          </div>

          <div
            className="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2.5 pointer-events-none"
            aria-hidden="true"
          >
            <div className="scroll-line" />
            <span className="font-sans text-[0.5rem] tracking-[0.45em] uppercase text-white/45">
              Rolar
            </span>
          </div>
        </section>

        {/* BRAND STRIP */}
        <div className="bg-olive py-5 border-y border-gold/15">
          <div className="max-w-7xl mx-auto flex items-center justify-center flex-wrap gap-x-7 gap-y-2 px-6">
            {BRAND_TAGS.map((tag, idx) => (
              <span key={tag} className="inline-flex items-center gap-7">
                {idx > 0 && (
                  <span
                    className="text-gold/45 text-[0.55rem] shrink-0"
                    aria-hidden="true"
                  >
                    ✦
                  </span>
                )}
                <span className="font-sans text-[0.56rem] tracking-[0.38em] uppercase text-white/75">
                  {tag}
                </span>
              </span>
            ))}
          </div>
        </div>

        {/* NOSSO COMPROMISSO / O ESPAÇO */}
        <section id="espaco" className="py-24 md:py-32 bg-cream overflow-hidden">
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="max-w-3xl mx-auto text-center mb-16 md:mb-20">
              <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">
                — Nosso Compromisso com o Bem-Estar —
              </p>
              <div className="gold-line w-14 mb-7 mx-auto" />
              <h2 className="font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                Um Oásis de <em className="italic">Tranquilidade</em> e Cuidado
                Pessoal.
              </h2>
              <p className="font-sans text-sm md:text-[0.92rem] text-ink-light font-light leading-[1.9]">
                Nosso espaço foi cuidadosamente projetado para proporcionar uma
                experiência de spa holística, onde cada detalhe é pensado para o
                seu conforto e revitalização. Deixe-se envolver pela atmosfera
                de paz e renovação.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {PILLARS.map((p) => (
                <article
                  key={p.num}
                  className="pillar-card p-8 md:p-9 bg-white"
                >
                  <span className="font-serif text-3xl font-light text-gold/80 block mb-4">
                    {p.num}
                  </span>
                  <h3 className="font-serif text-2xl font-normal text-ink mb-3">
                    {p.title}
                  </h3>
                  <p className="font-sans text-[0.84rem] text-ink-light font-light leading-[1.85]">
                    {p.desc}
                  </p>
                </article>
              ))}
            </div>
          </div>
        </section>

        {/* HEAD SPA DESTAQUE */}
        <section id="headspa" className="py-24 md:py-36 bg-white overflow-hidden">
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-24 items-center">
              <div className="relative">
                <div
                  className="absolute -top-6 -right-2 md:-right-6 font-serif text-[7rem] md:text-[9rem] font-light text-sand select-none leading-none z-0 pointer-events-none"
                  aria-hidden="true"
                >
                  01
                </div>
                <div className="img-zoom relative z-10">
                  <img
                    src="/images/opt/headspa-halo.webp"
                    alt="Head Spa com arco de água termal dourado no Espaço Mariana Ribas"
                    width={720}
                    height={1280}
                    loading="lazy"
                    decoding="async"
                    className="w-full h-72 sm:h-80 md:h-[400px] object-cover object-top"
                  />
                </div>
                <div className="img-zoom relative -mt-24 ml-10 md:ml-20 border-[5px] border-white shadow-2xl z-20">
                  <img
                    src="/images/opt/headspa-client.webp"
                    alt="Cliente relaxando durante sessão de Head Spa"
                    width={900}
                    height={1600}
                    loading="lazy"
                    decoding="async"
                    className="w-4/5 h-52 md:h-60 object-cover object-top"
                  />
                </div>
                <div
                  className="absolute -bottom-5 -left-5 w-20 h-20 border border-gold/25 z-0 pointer-events-none"
                  aria-hidden="true"
                />
              </div>

              <div>
                <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">
                  — Ritual Exclusivo · Head Spa —
                </p>
                <div className="gold-line w-14 mb-7" />
                <h2 className="font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                  Saúde Capilar, <em className="italic">Relaxamento</em> &amp;
                  Experiência Sensorial.
                </h2>
                <p className="font-sans text-[0.88rem] text-ink-light font-light leading-[1.85] mb-8">
                  O Head Spa é um ritual de cuidado e relaxamento que une saúde
                  capilar, bem-estar e experiência sensorial. Através de
                  técnicas terapêuticas, massagens e tratamentos específicos,
                  proporciona alívio do estresse, renovação da autoestima,
                  equilíbrio do couro cabeludo e conexão consigo mesma.
                </p>

                <div className="space-y-4">
                  <div className="border border-line bg-cream/60 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-gold transition-colors">
                    <div>
                      <h3 className="font-serif text-xl text-ink mb-1">
                        Head Spa Expresso Nutre
                      </h3>
                      <p className="font-sans text-[0.78rem] text-ink-light font-light leading-relaxed">
                        Relaxamento e nutrição capilar que alivia tensões e
                        revitaliza os fios da raiz às pontas.
                      </p>
                    </div>
                    <div className="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                      <span className="font-serif text-2xl text-olive font-medium">
                        R$ 150,00
                      </span>
                      <button
                        type="button"
                        onClick={() =>
                          handleQuickSelect("Head Spa Expresso Nutre — R$ 150,00")
                        }
                        className="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold hover:text-ink transition-colors cursor-pointer"
                      >
                        Reservar →
                      </button>
                    </div>
                  </div>

                  <div className="border border-line bg-cream/60 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-gold transition-colors">
                    <div>
                      <h3 className="font-serif text-xl text-ink mb-1">
                        Head Spa Essência
                      </h3>
                      <p className="font-sans text-[0.78rem] text-ink-light font-light leading-relaxed">
                        Escalda pés relaxante, massagem terapêutica e hidratação
                        capilar profunda para renovar corpo e mente.
                      </p>
                    </div>
                    <div className="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                      <span className="font-serif text-2xl text-olive font-medium">
                        R$ 200,00
                      </span>
                      <button
                        type="button"
                        onClick={() =>
                          handleQuickSelect("Head Spa Essência — R$ 200,00")
                        }
                        className="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold hover:text-ink transition-colors cursor-pointer"
                      >
                        Reservar →
                      </button>
                    </div>
                  </div>

                  <div className="border border-gold/60 bg-olive p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                    <div>
                      <div className="flex items-center gap-2.5 mb-1">
                        <h3 className="font-serif text-xl text-white">
                          Head Spa Oásis
                        </h3>
                        <span className="font-sans text-[0.52rem] tracking-[0.25em] uppercase bg-gold/20 text-gold-light px-2.5 py-0.5">
                          Completo
                        </span>
                      </div>
                      <p className="font-sans text-[0.78rem] text-white/75 font-light leading-relaxed">
                        Escalda pés, massagem relaxante, spa facial e hidratação
                        capilar em um ritual sofisticado do início ao fim.
                      </p>
                    </div>
                    <div className="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                      <span className="font-serif text-2xl text-gold-light font-medium">
                        R$ 250,00
                      </span>
                      <button
                        type="button"
                        onClick={() =>
                          handleQuickSelect("Head Spa Oásis — R$ 250,00")
                        }
                        className="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold-light hover:text-white transition-colors cursor-pointer"
                      >
                        Reservar →
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* MENU COMPLETO DE SERVIÇOS, PACOTES & COMBOS */}
        <section id="servicos" className="py-24 md:py-36 bg-cream">
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="text-center max-w-2xl mx-auto mb-12">
              <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">
                — Portfólio Oficial &amp; Valores —
              </p>
              <div className="gold-line w-14 mb-7 mx-auto" />
              <h2 className="font-serif font-light leading-[1.06] mb-5 text-4xl md:text-5xl text-ink">
                Relaxe e Curta <em className="italic">seu Momento.</em>
              </h2>
              <p className="font-sans text-[0.88rem] text-ink-light font-light leading-[1.85]">
                Escolha entre serviços avulsos, pacotes econômicos, protocolos
                de Head Spa, Photon Dome, combos potencializadores ou
                experiências personalizadas.
              </p>
            </div>

            {/* Filter Tabs */}
            <div
              className="flex flex-wrap items-center justify-center gap-2.5 mb-12"
              role="tablist"
              aria-label="Filtrar serviços por categoria"
            >
              {FILTER_TABS.map((tab) => {
                const isActive = activeCategory === tab.key;
                return (
                  <button
                    key={tab.key}
                    type="button"
                    role="tab"
                    aria-selected={isActive}
                    onClick={() => setActiveCategory(tab.key)}
                    className={`filter-tab ${isActive ? "active" : ""}`}
                  >
                    {tab.label}
                  </button>
                );
              })}
            </div>

            {/* Services Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
              {filteredCatalog.map((item) => {
                const selectVal = `${item.name} — ${item.price}`;
                return (
                  <article
                    key={item.name}
                    className={`service-card flex flex-col justify-between p-7 md:p-8 ${
                      item.dark
                        ? "bg-olive text-white border-olive"
                        : item.featured
                        ? "bg-white border-gold/60"
                        : "bg-white"
                    }`}
                  >
                    <div>
                      <div className="flex items-center justify-between gap-2 mb-5">
                        <span
                          className={`font-sans text-[0.55rem] tracking-[0.32em] uppercase ${
                            item.dark ? "text-gold-light" : "text-gold"
                          }`}
                        >
                          {item.catLabel}
                        </span>
                        <span
                          className={`font-sans text-[0.56rem] tracking-[0.14em] uppercase px-2.5 py-1 ${
                            item.dark
                              ? "bg-white/10 text-white/80"
                              : "bg-sand text-ink-light"
                          }`}
                        >
                          {item.badge}
                        </span>
                      </div>
                      <h3
                        className={`font-serif text-[1.55rem] font-normal leading-snug mb-3 ${
                          item.dark ? "text-white" : "text-ink"
                        }`}
                      >
                        {item.name}
                      </h3>
                      <p
                        className={`font-sans text-[0.8rem] font-light leading-[1.8] mb-7 ${
                          item.dark ? "text-white/75" : "text-ink-light"
                        }`}
                      >
                        {item.desc}
                      </p>
                    </div>
                    <div
                      className={`flex items-end justify-between gap-4 pt-5 border-t ${
                        item.dark ? "border-white/15" : "border-line"
                      }`}
                    >
                      <div>
                        <span
                          className={`font-serif text-2xl font-medium block leading-none ${
                            item.dark ? "text-gold-light" : "text-olive"
                          }`}
                        >
                          {item.price}
                        </span>
                        <span
                          className={`font-sans text-[0.65rem] mt-1 block ${
                            item.dark ? "text-white/55" : "text-ink-light/80"
                          }`}
                        >
                          {item.unit}
                        </span>
                      </div>
                      <button
                        type="button"
                        onClick={() => handleQuickSelect(selectVal)}
                        className={`font-sans text-[0.6rem] tracking-[0.28em] uppercase transition-colors cursor-pointer pb-0.5 ${
                          item.dark
                            ? "text-gold-light hover:text-white"
                            : "text-ink-soft hover:text-gold"
                        }`}
                      >
                        Reservar →
                      </button>
                    </div>
                  </article>
                );
              })}
            </div>
          </div>
        </section>

        {/* PHOTON DOME & COMBOS */}
        <section
          id="photon-dome"
          className="relative py-24 md:py-36 bg-olive text-white overflow-hidden"
        >
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
              <div className="lg:col-span-7">
                <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold-light mb-4">
                  — Tecnologia Terapêutica · Infravermelho Longo —
                </p>
                <div className="h-px bg-gold/40 w-14 mb-7" />
                <h2 className="font-serif font-light text-white leading-[1.06] mb-6 text-4xl md:text-5xl">
                  Photon Dome:{" "}
                  <em className="italic text-gold-light">Detox,</em> Metabolismo
                  &amp; Alívio Profundo.
                </h2>
                <p className="font-sans text-[0.88rem] text-white/75 font-light leading-[1.9] mb-8">
                  Descubra os benefícios da tecnologia{" "}
                  <strong className="text-white font-normal">
                    Photon Dome
                  </strong>{" "}
                  para desintoxicação corporal, aceleração do metabolismo e
                  relaxamento profundo — potencializada quando combinada a
                  massagem manual ou roller modelador.
                </p>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-9">
                  {PHOTON_BENEFITS.map((benefit) => (
                    <div key={benefit} className="flex items-start gap-3">
                      <span
                        className="text-gold-light text-[0.65rem] mt-1 shrink-0"
                        aria-hidden="true"
                      >
                        ✦
                      </span>
                      <span className="font-sans text-[0.82rem] text-white/85 font-light">
                        {benefit}
                      </span>
                    </div>
                  ))}
                </div>

                <div className="flex flex-wrap gap-3">
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect(
                        "Photon Dome · Sessão Avulsa — R$ 80,00"
                      )
                    }
                    className="btn-gold-solid cursor-pointer"
                  >
                    Avulsa · R$ 80
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect(
                        "Photon Dome · Pacote 4 Sessões — R$ 280,00"
                      )
                    }
                    className="btn-outline-light cursor-pointer"
                  >
                    4 Sessões · R$ 280
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect(
                        "Photon Dome · Pacote 8 Sessões — R$ 480,00"
                      )
                    }
                    className="btn-outline-light cursor-pointer"
                  >
                    8 Sessões · R$ 480
                  </button>
                </div>
              </div>

              <div className="lg:col-span-5 space-y-5">
                <div className="ancestor-card p-6 md:p-7">
                  <div className="flex items-center justify-between mb-2">
                    <h3 className="font-serif text-xl text-white">
                      Photon Dome + Roller
                    </h3>
                    <span className="font-serif text-xl text-gold-light">
                      R$ 380,00
                    </span>
                  </div>
                  <p className="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">
                    Combo 04 sessões
                  </p>
                  <p className="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                    Ação modeladora para contornos definidos, gordura localizada
                    e melhora da aparência da pele e celulite.
                  </p>
                </div>

                <div className="ancestor-card p-6 md:p-7">
                  <div className="flex items-center justify-between mb-2">
                    <h3 className="font-serif text-xl text-white">
                      Photon Dome + Massagem Manual
                    </h3>
                    <span className="font-serif text-xl text-gold-light">
                      R$ 500,00
                    </span>
                  </div>
                  <p className="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">
                    Combo 04 sessões
                  </p>
                  <p className="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                    Combinação perfeita para relaxamento profundo e eliminação
                    de toxinas.
                  </p>
                </div>

                <div className="ancestor-card p-6 md:p-7">
                  <div className="flex items-center justify-between mb-2">
                    <h3 className="font-serif text-xl text-white">
                      Drenagem Corporal + Facial
                    </h3>
                    <span className="font-serif text-xl text-gold-light">
                      R$ 400,00
                    </span>
                  </div>
                  <p className="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">
                    Combo 04 sessões
                  </p>
                  <p className="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                    Redução de inchaço, retenção de líquidos, linhas de
                    expressão e hidratação profunda em uma única sessão.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* EXPERIÊNCIAS SENSORIAIS */}
        <section className="py-24 md:py-32 bg-sand overflow-hidden">
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-7">
              <article className="bg-white border border-line overflow-hidden flex flex-col">
                <div className="img-zoom h-64">
                  <img
                    src="/images/opt/escalda-pes.webp"
                    alt="Escalda Pés com ervas e flores no Espaço Mariana Ribas"
                    width={960}
                    height={1664}
                    loading="lazy"
                    decoding="async"
                    className="w-full h-full object-cover object-center"
                  />
                </div>
                <div className="p-7 flex-1 flex flex-col justify-between">
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">
                      A partir de R$ 40,00
                    </p>
                    <h3 className="font-serif text-2xl text-ink mb-3">
                      Escalda Pés
                    </h3>
                    <p className="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                      Um momento de puro carinho para seus pés — a porta de
                      entrada para um relaxamento completo. Disponível na versão
                      Simples (R$ 40) ou com Massagem de Velas Quentes (R$ 50).
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect("Escalda Pés com Velas — R$ 50,00")
                    }
                    className="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer"
                  >
                    Agendar Escalda Pés →
                  </button>
                </div>
              </article>

              <article className="bg-white border border-line overflow-hidden flex flex-col">
                <div className="img-zoom h-64">
                  <img
                    src="/images/opt/massagem.webp"
                    alt="Massagem terapêutica relaxante e liberação miofascial"
                    width={900}
                    height={1600}
                    loading="lazy"
                    decoding="async"
                    className="w-full h-full object-cover object-center"
                  />
                </div>
                <div className="p-7 flex-1 flex flex-col justify-between">
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">
                      Alívio &amp; Bem-Estar
                    </p>
                    <h3 className="font-serif text-2xl text-ink mb-3">
                      Massagens &amp; Liberação
                    </h3>
                    <p className="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                      Da Quick Massage (R$ 50) à Massagem Relaxante (R$ 100),
                      Velas Quentes (R$ 120) e Liberação Miofascial com ventosa
                      (R$ 120), cada protocolo dissolve tensões e renova sua
                      energia.
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect("Massagem Relaxante — R$ 100,00")
                    }
                    className="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer"
                  >
                    Agendar Massagem →
                  </button>
                </div>
              </article>

              <article className="bg-white border border-line overflow-hidden flex flex-col">
                <div className="img-zoom h-64">
                  <img
                    src="/images/opt/aromaterapia.webp"
                    alt="Óleos essenciais puros utilizados nas sessões do Espaço Mariana Ribas"
                    width={720}
                    height={1280}
                    loading="lazy"
                    decoding="async"
                    className="w-full h-full object-cover object-center"
                  />
                </div>
                <div className="p-7 flex-1 flex flex-col justify-between">
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">
                      Sob Medida
                    </p>
                    <h3 className="font-serif text-2xl text-ink mb-3">
                      Spa Noiva &amp; Vale-Presente
                    </h3>
                    <p className="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                      Seu momento de relaxamento antes do SIM ou um presente
                      inesquecível para quem você ama. Personalize combinações
                      exclusivas com aromaterapia e protocolos sob medida.
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() =>
                      handleQuickSelect("Spa Noiva — Sob Orçamento")
                    }
                    className="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer"
                  >
                    Solicitar Orçamento →
                  </button>
                </div>
              </article>
            </div>
          </div>
        </section>

        {/* GALERIA */}
        <section id="galeria" className="py-24 md:py-32 bg-white overflow-hidden">
          <div className="max-w-7xl mx-auto px-6 md:px-14 mb-10">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
              <div>
                <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">
                  — Nosso Espaço —
                </p>
                <div className="gold-line w-14 mb-5" />
                <h2 className="font-serif font-light leading-[1.06] text-4xl md:text-5xl text-ink">
                  Cuidado em <em className="italic">Cada Detalhe.</em>
                </h2>
              </div>
              <div className="flex items-center gap-3 shrink-0">
                <button
                  type="button"
                  onClick={() =>
                    setSlide((prev) => (prev - 1 + totalSlides) % totalSlides)
                  }
                  aria-label="Slide anterior"
                  className="w-11 h-11 border border-line flex items-center justify-center text-ink-light hover:border-gold hover:text-gold transition-all duration-300 cursor-pointer"
                >
                  <ChevronLeft size={18} />
                </button>
                <button
                  type="button"
                  onClick={() => setSlide((prev) => (prev + 1) % totalSlides)}
                  aria-label="Próximo slide"
                  className="w-11 h-11 border border-line flex items-center justify-center text-ink-light hover:border-gold hover:text-gold transition-all duration-300 cursor-pointer"
                >
                  <ChevronRight size={18} />
                </button>
              </div>
            </div>
          </div>

          <div className="overflow-hidden">
            <div
              className="gallery-track"
              style={{ transform: `translate3d(-${slide * 100}%, 0, 0)` }}
              onTouchStart={(e) => {
                touchStartX.current = e.touches[0].clientX;
              }}
              onTouchEnd={(e) => {
                const diff = touchStartX.current - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) {
                  setSlide((prev) =>
                    diff > 0
                      ? (prev + 1) % totalSlides
                      : (prev - 1 + totalSlides) % totalSlides
                  );
                }
              }}
            >
              <div className="gallery-slide px-6 md:px-14">
                <div className="grid grid-cols-2 md:grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                  <div className="img-zoom col-span-1 md:col-span-2">
                    <img
                      src="/images/opt/hero-spa.webp"
                      alt="Mariana Ribas realizando atendimento de Head Spa"
                      width={720}
                      height={1280}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover object-center"
                    />
                  </div>
                  <div className="img-zoom">
                    <img
                      src="/images/opt/headspa-dark.webp"
                      alt="Massagem craniana relaxante no Head Spa"
                      width={900}
                      height={1655}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover object-center"
                    />
                  </div>
                </div>
              </div>

              <div className="gallery-slide px-6 md:px-14">
                <div className="grid grid-cols-2 md:grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                  <div className="img-zoom">
                    <img
                      src="/images/opt/headspa-halo.webp"
                      alt="Arco de água termal dourado do Head Spa"
                      width={720}
                      height={1280}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover object-top"
                    />
                  </div>
                  <div className="img-zoom col-span-1 md:col-span-2">
                    <img
                      src="/images/opt/headspa-client.webp"
                      alt="Experiência sensorial de Head Spa"
                      width={900}
                      height={1600}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover object-top"
                    />
                  </div>
                </div>
              </div>

              <div className="gallery-slide px-6 md:px-14">
                <div className="grid grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                  <div className="img-zoom">
                    <img
                      src="/images/opt/aromaterapia.webp"
                      alt="Óleos essenciais terapêuticos"
                      width={720}
                      height={1280}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="img-zoom">
                    <img
                      src="/images/opt/massagem.webp"
                      alt="Massagem terapêutica cervical"
                      width={900}
                      height={1600}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover object-center"
                    />
                  </div>
                  <div className="img-zoom">
                    <img
                      src="/images/opt/escalda-pes.webp"
                      alt="Escalda pés com ervas e flores medicinais"
                      width={960}
                      height={1664}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-cover"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div className="flex justify-center gap-2.5 mt-8">
            {[0, 1, 2].map((i) => (
              <button
                key={i}
                type="button"
                onClick={() => setSlide(i)}
                aria-label={`Ir para slide ${i + 1}`}
                className={`gallery-dot ${slide === i ? "active" : ""}`}
              />
            ))}
          </div>
        </section>

        {/* MANUAL DE ATENDIMENTO & POLÍTICA */}
        <section id="politica" className="py-24 md:py-32 bg-cream border-t border-line">
          <div className="max-w-7xl mx-auto px-6 md:px-14">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
              <div className="lg:col-span-5">
                <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">
                  — Manual de Atendimento —
                </p>
                <div className="gold-line w-14 mb-7" />
                <h2 className="font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                  Termos de <em className="italic">Agendamento</em> &amp;
                  Pagamento.
                </h2>
                <p className="font-sans text-[0.86rem] text-ink-light font-light leading-[1.85] mb-8">
                  Para garantir a exclusividade do espaço, a preparação
                  personalizada e o respeito ao horário de cada cliente,
                  trabalhamos com políticas transparentes e simples.
                </p>

                <div className="bg-white border border-line p-6 mb-5">
                  <p className="font-sans text-[0.6rem] tracking-[0.35em] uppercase text-gold mb-4">
                    Formas de Pagamento
                  </p>
                  <div className="flex flex-wrap gap-2.5">
                    {[
                      "PIX",
                      "Dinheiro",
                      "Cartão de Débito",
                      "Cartão de Crédito",
                    ].map((pay) => (
                      <span
                        key={pay}
                        className="font-sans text-xs text-ink-soft bg-sand px-3.5 py-2 border border-line"
                      >
                        {pay}
                      </span>
                    ))}
                  </div>
                </div>

                <div className="grid grid-cols-2 gap-4">
                  <div className="bg-white border border-line p-5">
                    <p className="font-serif text-3xl text-olive font-light leading-none mb-2">
                      30 dias
                    </p>
                    <p className="font-sans text-[0.68rem] uppercase tracking-[0.18em] text-ink-light">
                      Validade de Vouchers
                    </p>
                  </div>
                  <div className="bg-white border border-line p-5">
                    <p className="font-serif text-3xl text-olive font-light leading-none mb-2">
                      40 dias
                    </p>
                    <p className="font-sans text-[0.68rem] uppercase tracking-[0.18em] text-ink-light">
                      Prazo de Pacotes
                    </p>
                  </div>
                </div>
              </div>

              <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                {POLICIES.map((pol) => (
                  <div key={pol.step} className="bg-white border border-line p-6">
                    <p className="font-sans text-[0.6rem] tracking-[0.32em] uppercase text-gold mb-2">
                      {pol.step}
                    </p>
                    <h3 className="font-serif text-xl text-ink mb-2">
                      {pol.title}
                    </h3>
                    <p className="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                      {pol.desc}
                    </p>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </section>
      </main>

      {/* FOOTER / AGENDAMENTO */}
      <footer id="agendamento" className="bg-ink py-24 md:py-32 text-white">
        <div className="max-w-7xl mx-auto px-6 md:px-14">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
            <div>
              <p className="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold-light mb-4">
                — Agendamento &amp; Contato —
              </p>
              <div className="h-px bg-gold/30 w-14 mb-7" />
              <h2 className="font-serif font-light text-white leading-[1.06] mb-6 text-4xl md:text-5xl">
                Reserve{" "}
                <em className="italic text-gold-light">Sua Experiência.</em>
              </h2>
              <p className="font-sans text-[0.88rem] text-white/65 font-light leading-[1.9] mb-10">
                Preencha o formulário ao lado para iniciar seu atendimento
                direto no WhatsApp com todos os detalhes escolhidos, ou fale
                conosco pelos canais abaixo.
              </p>

              <div className="space-y-6">
                <div className="flex items-start gap-4">
                  <span
                    className="text-gold-light text-[0.65rem] mt-1 shrink-0"
                    aria-hidden="true"
                  >
                    ◆
                  </span>
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">
                      WhatsApp
                    </p>
                    <a
                      href={WHATSAPP_DEFAULT_URL}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="font-sans text-[0.95rem] text-white/90 hover:text-gold-light transition-colors"
                    >
                      {WHATSAPP_DISPLAY}
                    </a>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <span
                    className="text-gold-light text-[0.65rem] mt-1 shrink-0"
                    aria-hidden="true"
                  >
                    ◆
                  </span>
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">
                      Instagram
                    </p>
                    <a
                      href={INSTAGRAM_URL}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="font-sans text-[0.95rem] text-white/90 hover:text-gold-light transition-colors"
                    >
                      {INSTAGRAM_HANDLE}
                    </a>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <span
                    className="text-gold-light text-[0.65rem] mt-1 shrink-0"
                    aria-hidden="true"
                  >
                    ◆
                  </span>
                  <div>
                    <p className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">
                      Endereço
                    </p>
                    <a
                      href={MAPS_URL}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="font-sans text-[0.92rem] text-white/85 hover:text-gold-light transition-colors leading-relaxed block"
                    >
                      Rua Padre Lafaiete, 646 — Centro
                      <br />
                      Araguari - MG · CEP 38440-220
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <form onSubmit={handleSubmit} className="space-y-7" noValidate>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-7">
                  <div>
                    <label
                      htmlFor="f-name"
                      className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                    >
                      Seu nome *
                    </label>
                    <input
                      ref={nameInputRef}
                      id="f-name"
                      type="text"
                      required
                      autoComplete="name"
                      value={name}
                      onChange={(e) => setName(e.target.value)}
                      placeholder="Digite seu nome completo"
                      className="form-input"
                    />
                  </div>
                  <div>
                    <label
                      htmlFor="f-phone"
                      className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                    >
                      Seu WhatsApp
                    </label>
                    <input
                      id="f-phone"
                      type="tel"
                      autoComplete="tel"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="(34) 99999-9999"
                      className="form-input"
                    />
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="f-service"
                    className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                  >
                    Serviço, pacote ou combo *
                  </label>
                  <select
                    id="f-service"
                    required
                    value={service}
                    onChange={(e) => setService(e.target.value)}
                    className="form-input"
                  >
                    <option value="" disabled>
                      Selecione uma opção
                    </option>
                    {SERVICE_OPTION_GROUPS.map((grp) => (
                      <optgroup key={grp.label} label={grp.label}>
                        {grp.options.map((opt) => (
                          <option key={opt} value={opt}>
                            {opt}
                          </option>
                        ))}
                      </optgroup>
                    ))}
                  </select>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-7">
                  <div>
                    <label
                      htmlFor="f-date"
                      className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                    >
                      Data preferida
                    </label>
                    <input
                      id="f-date"
                      type="date"
                      min={minDate}
                      value={date}
                      onChange={(e) => setDate(e.target.value)}
                      className="form-input"
                    />
                  </div>
                  <div>
                    <label
                      htmlFor="f-period"
                      className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                    >
                      Período preferido
                    </label>
                    <select
                      id="f-period"
                      value={period}
                      onChange={(e) => setPeriod(e.target.value)}
                      className="form-input"
                    >
                      <option value="">Qualquer período</option>
                      <option value="Manhã">Manhã</option>
                      <option value="Tarde">Tarde</option>
                      <option value="Final da tarde / Noite">
                        Final da tarde / Noite
                      </option>
                    </select>
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="f-notes"
                    className="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2"
                  >
                    Observações (opcional)
                  </label>
                  <input
                    id="f-notes"
                    type="text"
                    value={notes}
                    onChange={(e) => setNotes(e.target.value)}
                    placeholder="Ex.: Vale-presente, combo personalizado ou dúvidas"
                    className="form-input"
                  />
                </div>

                {feedback && (
                  <p
                    className="font-sans text-xs text-gold-light"
                    role="status"
                    aria-live="polite"
                  >
                    {feedback}
                  </p>
                )}

                <button
                  type="submit"
                  className="btn-gold-solid w-full text-center py-4 cursor-pointer"
                >
                  Enviar pelo WhatsApp →
                </button>
              </form>
            </div>
          </div>

          <div className="mt-20 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div className="text-center md:text-left">
              <p className="font-serif text-base text-white/80 tracking-[0.28em] uppercase font-light">
                Espaço Mariana Ribas
              </p>
              <p className="font-sans text-[0.52rem] tracking-[0.45em] uppercase text-gold-light/70 mt-1">
                Saúde Corporal · Araguari — MG
              </p>
            </div>
            <p className="font-sans text-[0.65rem] text-white/40 tracking-wider text-center md:text-right">
              © 2026 Espaço Mariana Ribas Saúde Corporal. Todos os direitos
              reservados.
            </p>
          </div>
        </div>
      </footer>

      {/* Floating WhatsApp Button */}
      <a
        href={WHATSAPP_DEFAULT_URL}
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Conversar no WhatsApp com o Espaço Mariana Ribas"
        className="fixed bottom-5 right-5 z-40 flex items-center gap-2.5 bg-olive text-white border border-gold/50 px-4 py-3 shadow-xl hover:bg-gold hover:text-ink transition-all duration-300"
      >
        <svg
          width="20"
          height="20"
          viewBox="0 0 24 24"
          fill="currentColor"
          aria-hidden="true"
        >
          <path d="M12.03 2C6.51 2 2.02 6.49 2.02 12c0 1.77.46 3.49 1.34 5.01L2 22l5.12-1.34A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.51 22 12S17.55 2 12.03 2Zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.91-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5.01-4.38-5.16-4.58-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.19 0 .44-.07.69.53.25.6.86 2.09.93 2.24.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.79 1.31 1.7 2.12 1.17 1.04 2.16 1.37 2.46 1.52.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.76.83 2.06.98.3.15.5.23.58.35.08.13.08.73-.17 1.43Z" />
        </svg>
        <span className="hidden sm:inline font-sans text-[0.62rem] tracking-[0.25em] uppercase">
          WhatsApp
        </span>
      </a>
    </>
  );
}
