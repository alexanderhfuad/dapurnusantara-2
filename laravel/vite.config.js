import { defineConfig } from 'vite';
import path from 'node:path';

export default defineConfig({
    build: {
        emptyOutDir: true,
        manifest: true,
        outDir: path.resolve(__dirname, '../public_html/build'),
        rollupOptions: {
            input: {
                site: path.resolve(__dirname, 'public/js/main.js'),
                style: path.resolve(__dirname, 'public/css/style.css')
            }
        }
    }
});
