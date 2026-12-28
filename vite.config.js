import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import tailwindcss from "@tailwindcss/vite";
import { fas } from "@fortawesome/free-solid-svg-icons";

// The icon picker needs only the names; the drawings come from the icon font.
const iconNames = {
    name: "icon-names",
    resolveId: (id) => (id === "virtual:icon-names" ? `\0${id}` : undefined),
    load: (id) =>
        id === "\0virtual:icon-names"
            ? `export default ${JSON.stringify([...new Set(Object.values(fas).map((icon) => icon.iconName).filter(Boolean))])}`
            : undefined,
};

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
        iconNames,
        vue(),
        tailwindcss(),
    ],
    resolve: { alias: { "@": "/resources/js" } },
});
