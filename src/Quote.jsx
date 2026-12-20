import React, { useState } from "react";
import { TextInput, StyleSheet } from "react-native";
import { kits, whatsapp } from "./data";

export default function Quote({ kit, setKit }) {
  const [fields, update] = useState({ nome: "", empresa: "", cidade: "" });
  const [error, setError] = useState("");
  function field(key, label) {
    return (
      <label>
        {label}
        <TextInput
          accessibilityLabel={label}
          style={styles.input}
          value={fields[key]}
          onChangeText={(v) => update((prev) => ({ ...prev, [key]: v }))}
        />
      </label>
    );
  }
  function submit(e) {
    e.preventDefault();
    if (Object.values(fields).some((v) => !v.trim())) {
      setError("Preencha seu nome, empresa e cidade de entrega.");
      return;
    }
    setError("");
    const { quantidade, data } = e.currentTarget.elements;
    const title = kits.find((k) => k.id === kit)?.title || "Quero uma sugestão";
    const lines = [
      "Olá, Drinkyes! Gostaria de um orçamento corporativo.",
      "Nome: " + fields.nome.trim(),
      "Empresa: " + fields.empresa.trim(),
      "Kit: " + title,
      "Quantidade: " + quantidade.value,
      "Cidade: " + fields.cidade.trim(),
    ];
    if (data.value)
      lines.push("Data desejada: " + data.value.split("-").reverse().join("/"));
    window.open(
      whatsapp + "?text=" + encodeURIComponent(lines.join("\n")),
      "_blank",
      "noopener",
    );
  }
  return (
    <section id="orcamento" className="quote">
      <div>
        <h2>Vamos criar o próximo presente da sua empresa?</h2>
        <p>Compartilhe os detalhes para receber sua proposta pelo WhatsApp.</p>
      </div>
      <form id="quote" onSubmit={submit}>
        {field("nome", "Seu nome")}
        {field("empresa", "Empresa")}
        <label>
          Kit de interesse
          <select
            name="kit"
            value={kit}
            onChange={(e) => setKit(e.target.value)}
          >
            <option value="">Quero uma sugestão</option>
            {kits.map((k) => (
              <option key={k.id} value={k.id}>
                {k.title}
              </option>
            ))}
          </select>
        </label>
        <label>
          Quantidade estimada
          <input name="quantidade" type="number" min="1" required />
        </label>
        {field("cidade", "Cidade de entrega")}
        <label>
          Data desejada (opcional)
          <input name="data" type="date" />
        </label>
        {error && <small role="alert">{error}</small>}
        <button type="submit" className="button">
          Continuar no WhatsApp ↗
        </button>
      </form>
    </section>
  );
}
const styles = StyleSheet.create({
  input: {
    width: "100%",
    padding: 11,
    borderRadius: 4,
    borderWidth: 1,
    borderColor: "#bbb4a6",
    backgroundColor: "white",
    color: "#222",
    fontSize: 16,
    minHeight: 46,
  },
});
