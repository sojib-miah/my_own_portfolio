import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { lang, loadTexts, t } from "./lang";
import { ZiggyVue } from "ziggy-js";

const pages = import.meta.glob(["./Pages/Admin/**/*.vue", "./Pages/Errors/*.vue"]);

await loadTexts(() => import("../lang/bn.json"), () => import("../lang/admin/bn.json"));

createInertiaApp({
    resolve: async (name) => (await pages[`./Pages/${name}.vue`]()).default,
    title: (title) => [title, t("Portfolio admin")].filter(Boolean).join(" | "),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(lang)
            .use(ZiggyVue, Ziggy)
            .mount(el);
    },
    progress: { color: "#4f46e5" },
});
