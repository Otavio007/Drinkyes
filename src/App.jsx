import React, { useState } from "react";
import { View, Text, Pressable, StyleSheet } from "react-native";
import { Header, Presentation, FAQ, Footer } from "./Home";
import { kits, reviews } from "./data";
import Quote from "./Quote";

function KitCard({ kit, onSelect }) {
  const [open, toggle] = useState(false);
  return (
    <View role="article" style={s.card}>
      <img
        loading="lazy"
        src={kit.image}
        alt={kit.title + " em caixa de presente"}
      />
      <View style={s.content}>
        <Text style={s.category}>{kit.category}</Text>
        <Text role="heading" aria-level={3} style={s.title}>
          {kit.title}
        </Text>
        <Text style={s.copy}>{kit.description}</Text>
        <Pressable
          accessibilityRole="button"
          accessibilityState={{ expanded: open }}
          onPress={() => toggle(!open)}
          style={s.action}
        >
          <Text style={s.link}>{open ? "−" : "+"} Ver composição</Text>
        </Pressable>
        {open && (
          <View style={{ gap: 8 }}>
            <Text style={s.copy}>{kit.items}</Text>
            <Text style={s.copy}>Embalagem e mensagem sob consulta</Text>
            <Text style={s.copy}>
              Pedido mínimo: 5 unidades. Prazo: 5 a 10 dias úteis.
            </Text>
          </View>
        )}
        <Pressable
          accessibilityRole="link"
          href="#orcamento"
          onPress={() => onSelect(kit.id)}
          style={s.action}
        >
          <Text style={[s.link, { textDecorationLine: "underline" }]}>
            Orçar este kit ↗
          </Text>
        </Pressable>
      </View>
    </View>
  );
}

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
        <section className="wrap" id="kits">
          <h2>Um kit para cada ocasião.</h2>
          <div className="grid">
            {kits.map((item) => (
              <KitCard key={item.id} kit={item} onSelect={setKit} />
            ))}
          </div>
          <p className="note">
            Imagens ilustrativas. Composição e disponibilidade confirmadas na
            proposta.
          </p>
        </section>
        <Reviews />
        <Quote kit={kit} setKit={setKit} />
        <FAQ />
      </main>
      <Footer />
    </>
  );
}
const s = StyleSheet.create({
  card: { backgroundColor: "#fff", borderRadius: 8, overflow: "hidden" },
  content: { padding: 22, gap: 10, flex: 1 },
  category: { color: "#71613e", fontSize: 14 },
  title: { fontFamily: "Georgia,serif", fontSize: 25, color: "#222" },
  copy: { fontSize: 16, lineHeight: 24, color: "#333" },
  action: { minHeight: 40, justifyContent: "center", alignSelf: "flex-start" },
  link: { fontWeight: "600", fontSize: 15, color: "#473d29" },
});
