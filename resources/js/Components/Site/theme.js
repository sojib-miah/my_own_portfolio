export function toggleTheme() {
    const root = document.documentElement;
    const current =
        root.dataset.theme || (matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
    const next = current === "dark" ? "light" : "dark";

    root.dataset.theme = next;
    try {
        localStorage.setItem("theme", next);
    } catch {
        // Private browsing can block storage. The switch still works for this visit.
    }
}
