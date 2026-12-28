import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            // Two separate bundles: the public site never downloads admin code.
            input: [
                "resources/css/site.css",
                "resources/js/site.js",
                "resources/css/app.css",
                "resources/js/app.js",
            ],
            refresh: true,
        }),
        vue(),
        tailwindcss(),
    ],
    resolve: { alias: { "@": "/resources/js" } },
});
