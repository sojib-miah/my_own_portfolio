export function toggleTheme() {
    const root = document.documentElement;
    const next = root.dataset.theme === "light" ? "dark" : "light";

    root.dataset.theme = next;
    try {
        localStorage.setItem("theme", next);
    } catch {
        // Private browsing can block storage. The switch still works for this visit.
    }
}
