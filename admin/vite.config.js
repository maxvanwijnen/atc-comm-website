import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  define: {
    'process.env.NODE_ENV': JSON.stringify('production')
  },
  build: {
    outDir: 'js',
    emptyOutDir: false,
    lib: {
      entry: 'src/main.jsx',
      name: 'CalendarTimelineApp',
      fileName: 'calendarTimelineApp',
      formats: ['iife']
    },
    rollupOptions: {
      output: {
        entryFileNames: 'calendarTimelineApp.js',
        chunkFileNames: 'calendarTimelineApp.js',
        assetFileNames: 'calendarTimelineApp.js'
      }
    }
  }
});
