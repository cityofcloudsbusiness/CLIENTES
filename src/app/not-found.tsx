import Link from "next/link";

export default function NotFound() {
  return (
    <main className="min-h-screen bg-ink text-white flex flex-col items-center justify-center text-center px-6">
      <p className="font-sans text-[0.62rem] tracking-[0.45em] uppercase text-gold-light mb-4">
        Espaço Mariana Ribas
      </p>
      <h1 className="font-serif text-5xl md:text-6xl font-light mb-4">
        Página não encontrada
      </h1>
      <p className="font-sans text-sm text-white/65 max-w-md mb-8 leading-relaxed">
        O endereço acessado não existe ou foi movido. Volte para a página
        inicial para conhecer nossos serviços e agendar seu horário.
      </p>
      <Link href="/" className="btn-gold-solid">
        Voltar ao Início
      </Link>
    </main>
  );
}
