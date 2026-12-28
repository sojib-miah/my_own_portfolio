<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { Link } from "@inertiajs/vue3";

const mobileOpen = ref(false);
const menuRef = ref(null);

function handleClickOutside(event) {
    if (menuRef.value && !menuRef.value.contains(event.target)) {
        mobileOpen.value = false;
    }
}

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>

<template>
    <header
        class="fixed top-0 w-full z-50 backdrop-blur bg-gradient-to-r from-black/80 via-blue-950/70 to-black/80 border-b border-white/10"
    >
        <nav
            class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between"
        >
            <Link href="/">
                <span class="font-bold text-3xl text-emerald-400">Sojib</span>
            </Link>

            <div class="hidden md:flex gap-8 text-md text-emerald-400">
                <Link
                    href="/#about"
                    class="hover:text-primary uppercase font-medium"
                    >About</Link
                >
                <Link
                    href="/#experience"
                    class="hover:text-primary uppercase font-medium"
                    >Experience</Link
                >
                <Link
                    href="/#skills"
                    class="hover:text-primary uppercase font-medium"
                    >Skills</Link
                >
                <Link
                    href="/#education"
                    class="hover:text-primary uppercase font-medium"
                    >Education</Link
                >
                <Link
                    href="/#blogs"
                    class="hover:text-primary uppercase font-medium"
                    >Blogs</Link
                >
                <Link
                    href="/#projects"
                    class="hover:text-primary uppercase font-medium"
                    >Projects</Link
                >
                <Link
                    href="/#contact"
                    class="hover:text-primary uppercase font-medium"
                    >Contact</Link
                >
            </div>

            <button
                @click.stop="mobileOpen = !mobileOpen"
                class="md:hidden text-emerald-400 focus:outline-none"
            >
                <svg
                    v-if="!mobileOpen"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>
                <svg
                    v-else
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </nav>

        <div
            v-if="mobileOpen"
            ref="menuRef"
            class="md:hidden backdrop-blur bg-gradient-to-r from-black/80 via-blue-950/70 to-black/80 border-b px-6 py-4 space-y-4 text-emerald-400"
        >
            <Link
                href="/#about"
                class="block hover:text-primary uppercase font-medium"
                >About</Link
            >
            <Link
                href="/#experience"
                class="block hover:text-primary uppercase font-medium"
                >Experience</Link
            >
            <Link
                href="/#skills"
                class="block hover:text-primary uppercase font-medium"
                >Skills</Link
            >
            <Link
                href="/#education"
                class="block hover:text-primary uppercase font-medium"
                >Education</Link
            >
            <Link
                href="/#blogs"
                class="block hover:text-primary uppercase font-medium"
                >Blogs</Link
            >
            <Link
                href="/#projects"
                class="block hover:text-primary uppercase font-medium"
                >Projects</Link
            >
            <Link
                href="/#contact"
                class="block hover:text-primary uppercase font-medium"
                >Contact</Link
            >
        </div>
    </header>
</template>
