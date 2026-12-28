// Texts are written in English in the code. resources/lang holds the Bangla for each, and Laravel's __() reads the same files.
export const locale = document.documentElement.lang === "bn" ? "bn" : "en";
const messages = {};

/** Loads the given translation files before the page is drawn. English needs none. */
export async function loadTexts(...files) {
    if (locale === "en") return;
    for (const file of await Promise.all(files.map((load) => load()))) Object.assign(messages, file.default);
}

/** A number, or text with numbers in it, in the digits of the page's language. */
export const n = (value) => (locale === "bn" ? String(value).replace(/\d/g, (digit) => "০১২৩৪৫৬৭৮৯"[digit]) : String(value));

/** t("All :count projects", { count: 53 }) */
export const t = (text, values = {}) =>
    Object.keys(values)
        .sort((a, b) => b.length - a.length) // :total before :to
        .reduce(
            (out, name) => out.replaceAll(`:${name}`, () => (typeof values[name] === "number" ? n(values[name]) : values[name])),
            messages[text] ?? text ?? "",
        );

/** A date with its time, from the server's ISO text. */
export const dateTime = (date) => new Date(date).toLocaleString(locale === "bn" ? "bn-BD" : "en-GB", { dateStyle: "medium", timeStyle: "short" });

/** $t and $n in every template. */
export const lang = {
    install(app) {
        app.config.globalProperties.$t = t;
        app.config.globalProperties.$n = n;
    },
};
