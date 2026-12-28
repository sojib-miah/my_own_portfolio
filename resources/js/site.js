import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { lang, loadTexts } from "./lang";

const pages = import.meta.glob(["./Pages/Site/*.vue", "./Pages/Errors/*.vue"]);

await loadTexts(() => import("../lang/bn.json"));

createInertiaApp({
    resolve: async (name) => (await pages[`./Pages/${name}.vue`]()).default,
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(lang)
            .mount(el);
    },
    progress: { color: "#ff5b3d", delay: 200 },
});
