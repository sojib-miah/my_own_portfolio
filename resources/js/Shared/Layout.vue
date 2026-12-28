<script setup>
import { usePage, Link } from "@inertiajs/vue3";
import RecursiveMenu from "@/Shared/RecursiveMenu.vue";
import { route } from "ziggy-js";
import { computed, onMounted, onUnmounted, ref } from "vue";
import Header from "../Components/Header.vue";
import Language from "../Components/Language.vue";
import Notification from "../Components/Notification.vue";
import AccessibilityPanel from "../Components/AccessibilityPanel.vue";
import FontSizeBar from "../Components/FontSizeBar.vue";
import DarkModeToggle from "../Components/DarkModeToggle.vue";
import { t } from "@/lang";

const page = usePage();
const props = defineProps({
    menus: Object,
    auth: Object,
});

const menus = props.menus || page.props.menus || {};
const currentYear = new Date().getFullYear();
const collapsed = ref(false);
const menuOpen = ref(false); // phones and tablets only; the sidebar is always there on wider screens
const searchTerm = ref("");
const animatedPlaceholder = ref("");

function filterRecursive(menusArray, term) {
    return menusArray
        .map((menu) => {
            const children = menu.children
                ? filterRecursive(menu.children, term)
                : [];

            const matches = `${menu.title} ${t(menu.title)}`
                .toLowerCase()
                .includes(term.toLowerCase());

            if (matches || children.length) {
                return { ...menu, children };
            }
            return null;
        })
        .filter(Boolean);
}

const filteredMenus = computed(() => {
    if (!searchTerm.value) {
        return menus.left;
    }
    return filterRecursive(menus.left, searchTerm.value);
});

const placeholderText = t("Search Menu...");
let intervalId;
onMounted(() => {
    let i = 0;
    let typingForward = true;

    intervalId = setInterval(() => {
        if (typingForward) {
            animatedPlaceholder.value = placeholderText.slice(0, i + 1);
            i++;
            if (i === placeholderText.length) {
                typingForward = false;
            }
        } else {
            animatedPlaceholder.value = placeholderText.slice(0, i);
            i--;
            if (i === 0) {
                typingForward = true;
            }
        }
    }, 200);
});

onUnmounted(() => {
    clearInterval(intervalId);
});

const public_url = "https://comitsbd.com/";
function newTab(e) {
    e.preventDefault();
    window.open(public_url, "_blank");
}
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <!-- Top Menu -->
        <header
            class="bg-white border-b px-3 py-3 sm:px-6 lg:py-6 flex justify-between items-center gap-3"
        >
            <button
                type="button"
                class="lg:hidden h-11 w-11 shrink-0 border rounded"
                :aria-label="$t('Menu')"
                :aria-expanded="menuOpen"
                @click="menuOpen = true"
            >
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="mr-auto min-w-0 leading-tight font-robo text-base sm:text-2xl font-bold text-black">
                <Link :href="route('admin.dashboard')">
                    <img
                        v-if="$page.props.site?.logo"
                        :src="`/storage/${$page.props.site.logo}`"
                        class="h-12"
                        :alt="$t('Dashboard')"
                    />
                    <template v-else>{{ $t("Portfolio admin") }}</template>
                </Link>
            </h1>

            <RecursiveMenu
                v-for="menu in menus.top"
                :key="menu.id"
                :menu="menu"
                direction="horizontal"
            />

            <div class="flex gap-2 sm:gap-5 items-center">
                <Language />
                <DarkModeToggle />
                <Header />
                <Notification />
            </div>
        </header>

        <div class="flex flex-1">
            <div v-if="menuOpen" class="fixed inset-0 z-40 bg-black/40 lg:hidden" @click="menuOpen = false"></div>
            <!-- Left Sidebar: a drawer below the lg width -->
            <aside
                :class="[
                    'text-white p-4 transition-all duration-300 border-r shrink-0',
                    'max-lg:fixed max-lg:inset-y-0 max-lg:left-0 max-lg:z-50 max-lg:w-72 max-lg:max-w-[85vw] max-lg:overflow-y-auto',
                    menuOpen ? '' : 'max-lg:invisible max-lg:-translate-x-full',
                    collapsed ? 'lg:w-30' : 'lg:w-56',
                ]"
                @keydown.esc="menuOpen = false"
            >
                <div class="relative w-full max-w-md mb-2">
                    <div
                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
                    >
                        <i
                            class="fa-solid fa-magnifying-glass text-gray-400"
                        ></i>
                    </div>
                    <input
                        type="search"
                        v-model="searchTerm"
                        :placeholder="animatedPlaceholder"
                        class="search_css"
                    />
                </div>

                <span
                    class="max-lg:hidden rounded mb-2 flex justify-end items-end w-full cursor-w-resize"
                    @click="collapsed = !collapsed"
                >
                    <i
                        class="fa-solid fa-arrow-right-arrow-left bg-slate-400 px-4 py-1 rounded"
                        style="display: flex; justify-content: center"
                    ></i>
                </span>
                <RecursiveMenu
                    v-for="menu in filteredMenus"
                    :key="menu.id"
                    :menu="menu"
                    direction="vertical"
                    :collapsed="collapsed && !menuOpen"
                />
            </aside>

            <!-- Main Content -->
            <main class="flex-1 min-w-0 p-3 sm:p-6">
                <slot />
            </main>
        </div>

        <!-- Footer -->
        <footer
            class="bg-white border-t px-6 py-4 flex flex-wrap justify-center items-center gap-x-10 gap-y-2"
        >
            <RecursiveMenu
                v-for="menu in menus.footer"
                :key="menu.id"
                :menu="menu"
                direction="horizontal"
            />
            <p>
                {{ $t("All Rights Reserved") }}
                <button
                    type="button"
                    @click="newTab"
                    class="text-indigo-600 hover:underline"
                >
                    ComitsBD
                </button>
                | {{ $n(currentYear) }}
            </p>
        </footer>
        <AccessibilityPanel />
        <FontSizeBar />
    </div>
</template>
