<script setup>
import { computed, defineAsyncComponent, onMounted, onUnmounted, ref } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { locale } from "@/lang";
import { toggleTheme } from "./theme";
import PageCost from "./PageCost.vue";
import ContactSection from "./ContactSection.vue";

const Palette = defineAsyncComponent(() => import("./Palette.vue"));

const page = usePage();
const profile = computed(() => page.props.profile);
const showPalette = ref(false);
const other = locale === "bn" ? { code: "en", name: "English" } : { code: "bn", name: "বাংলা" };
const path = computed(() => page.url.split(/[?#]/)[0]);
const current = (...starts) => (starts.some((start) => path.value.startsWith(start)) ? "page" : undefined);

function onKeydown(event) {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
        event.preventDefault();
        showPalette.value = !showPalette.value;
    }
}
onMounted(() => window.addEventListener("keydown", onKeydown));
onUnmounted(() => window.removeEventListener("keydown", onKeydown));
</script>

<template>
    <a class="skip" href="#main">{{ $t("Skip to content") }}</a>

    <header class="top">
        <div class="bar wrap">
            <Link class="brand" href="/">{{ profile?.name ?? $t("Home") }}</Link>
            <nav class="bar-links" :aria-label="$t('Main')">
                <Link href="/projects" prefetch :aria-current="current('/projects', '/work')">{{ $t("Projects") }}</Link>
                <Link href="/about" prefetch :aria-current="current('/about')">{{ $t("About") }}</Link>
                <Link v-if="page.props.hasPosts" href="/blog" prefetch :aria-current="current('/blog')">{{ $t("Writing") }}</Link>
                <a href="#contact">{{ $t("Contact") }}</a>
            </nav>
            <div class="bar-tools">
                <a class="tool language" :href="`/lang/${other.code}`" :lang="other.code" rel="nofollow">{{ other.name }}</a>
                <button class="tool" type="button" :aria-label="$t('Search projects and commands')" @click="showPalette = true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                    <kbd>Ctrl K</kbd>
                </button>
                <button class="tool" type="button" :aria-label="$t('Switch between light and dark')" @click="toggleTheme">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="8" /><path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor" /></svg>
                </button>
            </div>
        </div>
    </header>

    <main id="main"><slot /></main>

    <ContactSection v-if="profile" :profile="profile" />

    <footer class="foot">
        <div class="wrap">
            <span>© {{ $n(new Date().getFullYear()) }} {{ profile?.name }}. <PageCost /></span>
            <nav v-if="profile" :aria-label="$t('Elsewhere')">
                <a v-if="profile.github" :href="profile.github" rel="me noopener">GitHub</a>
                <a v-if="profile.linkedin" :href="profile.linkedin" rel="me noopener">LinkedIn</a>
                <a v-if="profile.facebook" :href="profile.facebook" rel="me noopener">Facebook</a>
                <a :href="profile.resume" download>CV</a>
            </nav>
        </div>
    </footer>

    <Palette v-if="showPalette && profile" :profile="profile" @close="showPalette = false" />
</template>
