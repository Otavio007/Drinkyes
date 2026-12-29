import React from "react";
import { renderToString } from "react-dom/server";
import { StyleSheet } from "react-native";
import fs from "node:fs";
import App from "./App";
const markup = renderToString(<App />);
const { id, textContent } = StyleSheet.getSheet();
const file = "dist/index.html";
const html = fs
  .readFileSync(file, "utf8")
  .replace(
    "</head>",
    '<style id="' + id + '">' + textContent + "</style></head>",
  )
  .replace(
    '<div id="root"></div>',
    () => '<div id="root">' + markup + "</div>",
  );
if (!html.includes("Quem já escolheu a Drinkyes") || !html.includes("Quem somos"))
  throw Error("Pré-renderização incompleta");
fs.writeFileSync(file, html);
