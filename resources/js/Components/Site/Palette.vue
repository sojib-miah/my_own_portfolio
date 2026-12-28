<script>
let cache = [];
</script>

<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { t } from "@/lang";
import { toggleTheme } from "./theme";

const props = defineProps({ profile: Object });
const emit = defineEmits(["close"]);

const dialog = ref(null);
const query = ref("");
const selected = ref(0);

const open = (url) => () => window.open(url, "_blank", "noopener");
const visit = (url) => () => router.visit(url);

// Projects and articles are fetched the first time the menu opens.
const pages = ref(cache);
if (!cache.length) {
    fetch("/search.json")
        .then((response) => (response.ok ? response.json() : []))
        .then((items) => (pages.value = cache = items.map((item) => ({ ...item, run: visit(item.url) }))))
        .catch(() => {}); // The commands below still work without it.
}

const commands = [
    { label: t("All projects"), run: visit("/projects") },
    { label: t("About"), run: visit("/about") },
    { label: t("Contact"), run: () => document.getElementById("contact")?.scrollIntoView() },
    { label: t("Download CV"), run: () => location.assign(props.profile.resume), show: props.profile.resume },
    { label: t("Email :address", { address: props.profile.email }), run: () => location.assign(`mailto:${props.profile.email}`), show: props.profile.email },
    { label: t("Copy email address"), run: () => navigator.clipboard?.writeText(props.profile.email).catch(() => {}), show: props.profile.email },
    { label: t("Open GitHub"), run: open(props.profile.github), show: props.profile.github },
    { label: t("Open LinkedIn"), run: open(props.profile.linkedin), show: props.profile.linkedin },
    { label: t("Switch between light and dark"), run: toggleTheme },
].filter((command) => !("show" in command) || command.show);

const matches = computed(() => {
    const words = query.value.toLowerCase().split(/\s+/).filter(Boolean);
    return [...commands, ...pages.value]
        .filter(({ label, note = "" }) => words.every((word) => `${label} ${note}`.toLowerCase().includes(word)));
});
watch(query, () => (selected.value = 0));
watch(selected, (i) => document.getElementById(`command-${i}`)?.scrollIntoView({ block: "nearest" }));

function move(step) {
    const count = matches.value.length;
    if (count) selected.value = (selected.value + step + count) % count;
}
function run(command) {
    if (!command) return;
    dialog.value.close();
    command.run();
}

onMounted(() => dialog.value.showModal());
</script>

<template>
    <dialog ref="dialog" class="palette" :aria-label="$t('Command menu')" @close="emit('close')" @click.self="dialog.close()">
        <input
            v-model="query"
            autofocus
            role="combobox"
            aria-expanded="true"
            aria-controls="palette-list"
            :aria-activedescendant="matches.length ? `command-${selected}` : undefined"
            :aria-label="$t('Type a command')"
            :placeholder="$t('Search projects, tools or commands')"
            @keydown.down.prevent="move(1)"
            @keydown.up.prevent="move(-1)"
            @keydown.enter.prevent="run(matches[selected])"
        />
        <ul v-if="matches.length" id="palette-list" role="listbox">
            <li
                v-for="(command, i) in matches"
                :id="`command-${i}`"
                :key="command.url ?? command.label"
                role="option"
                :aria-selected="i === selected"
                @mousemove="selected = i"
                @click="run(command)"
            >
                <span>{{ command.label }}</span><small v-if="command.note">{{ command.note }}</small>
            </li>
        </ul>
        <p v-else>{{ $t('Nothing matches “:query”.', { query }) }}</p>
    </dialog>
</template>
