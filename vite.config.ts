import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src/', import.meta.url)), // Tambahkan trailing slash
    },
  },
  server: {
    proxy: {
      // arahkan semua request ke /api ke backend Laravel
      '/api': {
        target: 'http://127.0.0.1:8000', // atau http://localhost:8000
        changeOrigin: true,
        secure: false,
      },
    },
  },
})

