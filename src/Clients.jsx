import React from "react";
import "./clients.css";

const clients = [
  ["dayana-transparente.webp", "Dayana Barreto Ateliê Dental"],
  ["foxbit-transparente.webp", "Foxbit Group"],
  ["unimed-transparente.webp", "Unimed Alto Jacuí/RS"],
  ["luminacril-transparente.webp", "Luminacril Itaim"],
  ["eco-transparente.webp", "ECO Broker"],
  ["musile-transparente.webp", "Musile Records"],
];

export default function Clients() {
  return (
    <section
      id="clientes"
      className="wrap clients"
      aria-labelledby="clients-title"
    >
      <h2 id="clients-title">Quem já escolheu a Drinkyes</h2>
      <div className="clients-window">
        <div className="clients-track">
          {clients.concat(clients.slice(0, 4)).map(([file, name], i) => (
            <div
              className="client"
              key={i}
              aria-hidden={i >= clients.length || undefined}
            >
              <div>
                <img src={"/clientes/" + file} alt={name} draggable={false} />
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
