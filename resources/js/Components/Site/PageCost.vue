<script setup>
// What loading this page cost, measured by the visitor's own browser.
import { onMounted, ref } from "vue";
import { t } from "@/lang";

const cost = ref("");

function measure() {
    const [page] = performance.getEntriesByType("navigation");
    if (!page) return;

    // Only what the first load needed, not later visits or prefetches.
    const files = performance
        .getEntriesByType("resource")
        .filter((file) => file.startTime <= page.loadEventStart && file.name.startsWith(location.origin));
    const bytes = [page, ...files].reduce((sum, file) => sum + (file.encodedBodySize || 0), 0);
    const queries = page.serverTiming?.find((item) => item.name === "db")?.description;

    const size = Math.round(bytes / 1024);
    cost.value = queries
        ? t("Your first page here took :size KB and :queries database queries.", { size, queries: Number(queries) })
        : t("Your first page here took :size KB.", { size });
}

onMounted(() => {
    const later = () => setTimeout(measure, 150);
    if (document.readyState === "complete") later();
    else window.addEventListener("load", later, { once: true });
});
</script>

<template>
    <span v-if="cost">{{ cost }}</span>
</template>
