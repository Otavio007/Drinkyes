import { defineConfig } from "vite";
export default defineConfig({
  publicDir: "static",
  resolve: { alias: { "react-native": "react-native-web" } },
  ssr: {
    noExternal: true,
    external: ["react", "react-dom", "react-dom/server", "react/jsx-runtime"],
  },
});
