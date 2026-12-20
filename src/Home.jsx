import React from "react";
import { whatsapp } from "./data";
export function Header() {
  return (
    <>
      {" "}
      <header>
        <a className="brand" href="#inicio">
          <img src="/assets/black.webp" alt="Drinkyes" />
        </a>
        <nav aria-label="Principal">
          <a href="#quem-somos">Quem somos</a>
          <a href="#ofertas">O que oferecemos</a>
          <a href="#processo">Como funciona</a>
          <a href="#duvidas">Dúvidas</a>
          <a href="#kits">Kits</a>
        </nav>
        <a className="button" href="#orcamento">
          Solicitar orçamento ↗
        </a>
      </header>
    </>
  );
}
export function Presentation() {
  return (
    <>
      <section className="hero">
        <div>
          <p className="eyebrow">Drinkyes · Presentes corporativos</p>
          <h1>
            Presentes que levam a sua <em>marca mais longe.</em>
          </h1>
          <p>
            Kits de bebidas personalizados para empresas. De Americana, São
            Paulo, para clientes, equipes e parceiros em todo o Brasil.
          </p>
          <a className="button" href="#orcamento">
            Solicitar orçamento ↗
          </a>{" "}
          <a className="under" href="#kits">
            Explorar os kits ↓
          </a>
        </div>
        <img
          src="/assets/wine.webp"
          alt="Kit corporativo Drinkyes em embalagem de presente"
          fetchPriority="high"
        />
      </section>
      <section className="wrap introduction" id="quem-somos">
        <div className="intro-copy">
          <h2>Quem somos</h2>
          <p>
            A Drinkyes é especializada em bebidas, de vinhos e drinks a cafés,
            chás e sucos. Importamos peças exclusivas e mantemos estoque próprio
            em Americana, SP. Na hora de montar cada presente, escolhemos
            acessórios que combinam com a bebida e com a ocasião.
          </p>
        </div>
        <dl className="figures">
          <div>
            <dt>Kits de presente entregues</dt>
            <dd>+500</dd>
          </div>
          <div>
            <dt>Pedido mínimo personalizado</dt>
            <dd>5 un.</dd>
          </div>
          <div>
            <dt>Dias úteis de prazo</dt>
            <dd>5 a 10</dd>
          </div>
          <div>
            <dt>Entregas em todo o país</dt>
            <dd>Brasil</dd>
          </div>
          <div>
            <dt>Bebidas com ou sem álcool</dt>
            <dd>Todas</dd>
          </div>
        </dl>
      </section>
      <section className="wrap information offers" id="ofertas">
        <div>
          <h2>O que oferecemos</h2>
          <p>Do kit pronto ao projeto sob medida.</p>
        </div>
        <dl className="service-list">
          <div>
            <dt>
              <svg
                aria-hidden="true"
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.4"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M3 8h18v4H3z M5 12v9h14v-9 M12 8v13 M12 8C3 8 5 1 8 3c2 1 3 3 4 5C21 8 19 1 16 3c-2 1-3 3-4 5Z" />
              </svg>
              Kits prontos personalizados{" "}
            </dt>
            <dd>
              Escolha um kit do catálogo e nós aplicamos a marca da sua empresa.
            </dd>
          </div>
          <div>
            <dt>
              <svg
                aria-hidden="true"
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.4"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M3 6h5m4 0h9M3 12h11m4 0h3M3 18h3m4 0h11 M8 6a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M14 12a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M6 18a2 2 0 1 0 4 0 2 2 0 1 0-4 0" />
              </svg>
              Kits sob medida{" "}
            </dt>
            <dd>
              Você define o tema, as peças e o orçamento. Nós montamos o kit.
            </dd>
          </div>
          <div>
            <dt>
              <svg
                aria-hidden="true"
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.4"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M5 3h11l1 6a6.5 6.5 0 0 1-13 0L5 3Z M10.5 15.5V21 M6 21h9 M4 9q3-2 6 0t7 0 M20 2v4m-2-2h4" />
              </svg>
              Peças com a sua marca{" "}
            </dt>
            <dd>Personalizamos taças, copos, xícaras e utensílios.</dd>
          </div>
          <div>
            <dt>
              <svg
                aria-hidden="true"
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.4"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M3 7l9-5 9 5v10l-9 5-9-5Z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5v4" />
              </svg>
              Itens exclusivos e estoque próprio{" "}
            </dt>
            <dd>
              Importamos e mantemos em estoque uma seleção de produtos
              exclusivos.
            </dd>
          </div>
          <div>
            <dt>
              <svg
                aria-hidden="true"
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.4"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M5 7h14l2 14H3L5 7Z M8 9V6a4 4 0 0 1 8 0v3 M12 12l1 2 2 1-2 1-1 2-1-2-2-1 2-1Z" />
              </svg>
              Embalagem para presente{" "}
            </dt>
            <dd>Cada kit chega embalado e pronto para entregar.</dd>
          </div>
        </dl>
      </section>
      <section className="dark" id="processo">
        <h2>Como funciona</h2>
        <ol className="timeline" role="list">
          <li>
            <span className="step-dot" aria-hidden="true">
              01
            </span>
            <div>
              <h3>Você conta o que precisa</h3>
              <p>Informe a ocasião, a quantidade e o orçamento disponível.</p>
            </div>
          </li>
          <li>
            <span className="step-dot" aria-hidden="true">
              02
            </span>
            <div>
              <h3>Enviamos a proposta</h3>
              <p>
                Você recebe sugestões de kits e uma prévia da personalização.
              </p>
            </div>
          </li>
          <li>
            <span className="step-dot" aria-hidden="true">
              03
            </span>
            <div>
              <h3>Você aprova</h3>
              <p>
                Fazemos os ajustes que você pedir antes de iniciar a produção.
              </p>
            </div>
          </li>
          <li>
            <span className="step-dot" aria-hidden="true">
              04
            </span>
            <div>
              <h3>Produzimos e entregamos</h3>
              <p>Montamos os kits e enviamos para o endereço combinado.</p>
            </div>
          </li>
        </ol>
      </section>
      <section className="wrap information questions" id="duvidas">
        <h2>Perguntas frequentes</h2>
        <div>
          <details>
            <summary>Qual o pedido mínimo?</summary>
            <p>Para kits personalizados, o pedido mínimo é de 5 unidades.</p>
          </details>
          <details>
            <summary>Como funciona a personalização?</summary>
            <p>
              Envie sua marca e indique as peças que deseja personalizar. Você
              recebe uma prévia para aprovar antes da produção.
            </p>
          </details>
          <details>
            <summary>Qual o prazo de entrega?</summary>
            <p>
              O prazo estimado é de 5 a 10 dias úteis. Confirmamos a data na
              proposta conforme a quantidade, a personalização e o destino.
            </p>
          </details>
          <details>
            <summary>Entregam para todo o Brasil?</summary>
            <p>Sim. Enviamos de Americana, em São Paulo, para todo o Brasil.</p>
          </details>
          <details>
            <summary>Os produtos são exclusivos?</summary>
            <p>
              Parte da seleção é exclusiva da Drinkyes. Também podemos montar
              uma combinação sob medida para a sua empresa.
            </p>
          </details>
          <details>
            <summary>Emitem nota fiscal?</summary>
            <p>
              Informe o CNPJ da sua empresa ao solicitar o orçamento para
              confirmar os dados de faturamento e a emissão da nota fiscal.
            </p>
          </details>
        </div>
      </section>
    </>
  );
}
export function Footer() {
  return (
    <>
      <svg
        className="icon-defs"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
      >
        <defs>
          <symbol id="i-instagram" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" strokeWidth="1.8">
              <rect x="3" y="3" width="18" height="18" rx="5" />
              <circle cx="12" cy="12" r="4.2" />
            </g>
            <circle cx="17.5" cy="6.6" r="1.2" fill="currentColor" />
          </symbol>
          <symbol id="i-whatsapp" viewBox="0 0 24 24">
            <path
              d="M3 21l1.4-5a9.3 9.3 0 1 1 3.8 3.8L3 21z"
              fill="none"
              stroke="currentColor"
              strokeWidth="1.7"
            />
            <path
              fill="currentColor"
              d="M8.5 6.8c-.5 0-1.5.6-1.5 2.1 0 2.7 4.5 7.6 7.8 7.6 1.3 0 2.2-.8 2.3-1.8.1-.4-.1-.6-.4-.8l-1.9-.9c-.3-.1-.5-.1-.7.2l-.8 1c-1.8-.7-3.1-2-3.9-3.6l.8-1c.2-.2.2-.4.1-.7l-.9-2c-.1-.2-.4-.2-.9-.1z"
            />
          </symbol>
        </defs>
      </svg>
      <footer className="site-footer">
        <img className="footer-logo" src="/assets/gold.webp" alt="Drinkyes" />
        <div>
          Americana, SP
          <br />
          <small>Entrega para todo o Brasil</small>
        </div>
        <div className="footer-contacts">
          <span
            className="social-icon unavailable"
            role="img"
            title="Instagram (em breve)"
            aria-label="Instagram (em breve)"
          >
            {" "}
            <svg aria-hidden="true">
              <use href="#i-instagram" />
            </svg>
          </span>{" "}
          <a className="social-icon" aria-label="WhatsApp" href={whatsapp}>
            {" "}
            <svg aria-hidden="true">
              <use href="#i-whatsapp" />
            </svg>
          </a>{" "}
        </div>
        <a
          className="footer-credit"
          href="https://linktr.ee/otavioribeiro07"
          target="_blank"
          rel="noopener noreferrer"
        >
          Development by Otávio Ribeiro
        </a>
      </footer>
      <a
        className="whatsapp-float"
        href={whatsapp}
        aria-label="WhatsApp"
        title="WhatsApp"
      >
        <svg aria-hidden="true">
          <use href="#i-whatsapp" />
        </svg>
      </a>
    </>
  );
}
