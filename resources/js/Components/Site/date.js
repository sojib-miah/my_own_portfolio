import { locale } from "@/lang";

export const formatDate = (date) =>
    date
        ? new Date(`${date}T00:00:00`).toLocaleDateString(locale === "bn" ? "bn-BD" : "en-GB", { day: "numeric", month: "short", year: "numeric" })
        : "";
