import React, { useState } from "react";
import Clients from "./Clients";
import { Header, Presentation, FAQ, Footer } from "./Home";
import { reviews } from "./data";
import Quote from "./Quote";

function Reviews() {
  if (!reviews.length) return null;
  return (
    <section className="wrap reviews" id="avaliacoes">
      <h2>O que dizem nossos clientes</h2>
      <div className="reviews-grid">
        {reviews.map(({ name, rating, comment }) => (
          <figure key={name + comment}>
            <span aria-label={rating + " de 5 estrelas"}>
              {"★".repeat(rating)}
              {"☆".repeat(5 - rating)}
            </span>
            <blockquote>“{comment}”</blockquote>
            <figcaption>{name}</figcaption>
          </figure>
        ))}
      </div>
    </section>
  );
}

export default function App() {
  const [kit, setKit] = useState("");
  return (
    <>
      <Header />
      <main id="inicio">
        <Presentation />
        <Clients />
        <Reviews />
        <Quote kit={kit} setKit={setKit} />
        <FAQ />
      </main>
      <Footer />
    </>
  );
}
