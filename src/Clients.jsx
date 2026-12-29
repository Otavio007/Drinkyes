import React, { useState } from "react";
import "./clients.css";

const clients = [
  ["dayana.webp", "Dayana Barreto Ateliê Dental"],
  ["foxbit.webp", "Foxbit Group", "dark-logo"],
  ["luminacril.webp", "Luminacril Itaim"],
  ["eco.webp", "ECO Broker", "eco-logo"],
  ["musile.png", "Musile Records"],
];

export default function Clients() {
  const [paused, setPaused] = useState(false);
  return (
    <section
      id="clientes"
      className="wrap clients"
      aria-labelledby="clients-title"
    >
      {/* Remove os fundos incorporados às imagens antes de aplicar a sombra. */}
      <svg width="0" height="0" aria-hidden="true" style={{ position: "absolute" }}>
        <defs>
          <filter id="client-paper" colorInterpolationFilters="sRGB">
            <feColorMatrix values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 -6 0 5.65" />
          </filter>
          <filter id="client-ink" colorInterpolationFilters="sRGB">
            <feColorMatrix values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 1.6 0 0 -0.12" />
          </filter>
        </defs>
      </svg>
      <div className="clients-heading">
        <h2 id="clients-title">Nossos principais clientes</h2>
        <button
          type="button"
          onClick={() => setPaused(!paused)}
          aria-label={
            paused ? "Retomar rotação das logos" : "Pausar rotação das logos"
          }
        >
          {paused ? "▶" : "Ⅱ"}
        </button>
      </div>
      <div className="clients-window">
        <div
          className="clients-track"
          style={{ animationPlayState: paused ? "paused" : "running" }}
        >
          {clients.concat(clients.slice(0, 4)).map(([file, name, tone], i) => (
            <div
              className="client"
              key={i}
              aria-hidden={i >= clients.length || undefined}
            >
              <div className={tone || "light-logo"}>
                <img src={"/clientes/" + file} alt={name} draggable={false} />
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
