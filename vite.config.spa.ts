import { defineConfig } from "vite";
import react from "@vitejs/plugin-react-swc";
import laravel from "laravel-vite-plugin";
import path from "path";

// https://vitejs.dev/config/
export default defineConfig(({ mode }) => ({
  plugins: [
    laravel({
      input: ['resources/js/src/main.tsx'],
      refresh: true,
    }),
    react(),
  ],
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "./resources/js/src"),
    },
  },
  server: {
    host: "::",
    port: 5173,
    hmr: {
      host: 'localhost',
    },
  },
}));
