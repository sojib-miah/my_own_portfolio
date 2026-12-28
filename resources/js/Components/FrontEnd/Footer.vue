<template>
    <footer
        class="py-10 text-center text-sm bg-gradient-to-t from-[#050510] to-slate-500"
    >
        <span
            class="bg-gradient-to-r from-purple-400 via-indigo-400 to-cyan-400 bg-clip-text text-transparent font-medium"
        >
            © {{ year }} Md. Sojib Portfolio.
        </span>
    </footer>
</template>

<script setup>
const year = new Date().getFullYear();
</script>
