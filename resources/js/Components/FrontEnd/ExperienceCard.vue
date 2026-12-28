<template>
    <div
        class="relative p-6 rounded-xl bg-gradient-to-br from-[#151640] to-[#0a0b25] border border-white/10 shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_20px_60px_rgba(139,92,246,0.25)]"
    >
        <p class="text-emerald-400 text-sm font-medium">({{ date }})</p>

        <h3 class="text-white text-xl font-semibold mt-2">
            {{ title }}
        </h3>

        <p class="text-slate-300 mt-1">
            {{ company }}
        </p>
    </div>
</template>

<script setup>
defineProps({
    date: String,
    title: String,
    company: String,
});
</script>
