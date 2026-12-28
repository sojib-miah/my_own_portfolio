<script setup>
import { computed, onMounted, onUnmounted, ref } from "vue";
import { usePage, router } from "@inertiajs/vue3";
import { route } from "ziggy-js";
import { t } from "@/lang";

const page = usePage();
const count = computed(() => page.props.auth?.user?.unread ?? 0);
const toast = ref("");
const key = import.meta.env.VITE_PUSHER_APP_KEY;
let echo, poll, hide;

/** Fetches the new count, and the message lists on the pages that show them, without touching anything else. */
function refresh(from) {
    const before = count.value;
    router.reload({
        only: ["auth", "contacts", "notifications"],
        showProgress: false,
        onSuccess: () => {
            // On the notifications page the new one is read at once, so there the push alone decides.
            if (!from && count.value <= before) return;
            toast.value = from ? t("New message from :name", { name: from }) : t("New message");
            clearTimeout(hide);
            hide = setTimeout(() => (toast.value = ""), 8000);
        },
    });
}

// Pusher delivers messages at once. While it is not connected, look for new ones every 20 seconds.
onMounted(async () => {
    const user = page.props.auth?.user;
    if (!user) return;

    poll = setInterval(() => {
        if (echo?.connector.pusher.connection.state !== "connected" && !document.hidden) refresh();
    }, 20000);

    if (!key) return;
    const [{ default: Echo }, { default: Pusher }] = await Promise.all([import("laravel-echo"), import("pusher-js")]);
    if (!poll) return; // Left the page while loading.

    echo = new Echo({
        broadcaster: "pusher",
        client: new Pusher(key, {
            cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
            forceTLS: true,
            channelAuthorization: {
                endpoint: "/broadcasting/auth",
                headers: { "X-CSRF-TOKEN": page.props.csrf },
            },
        }),
    });
    echo.private(`App.Models.User.${user.id}`).notification(({ user_name }) => refresh(user_name));
});
onUnmounted(() => {
    clearInterval(poll);
    clearTimeout(hide);
    poll = null;
    echo?.disconnect();
});

const open = () => router.visit(route("notifications.index"));
</script>

<template>
    <button type="button" class="relative" :aria-label="$t('Notifications')" @click="open">
        <i class="fa-solid fa-bell text-2xl"></i>
        <span
            v-if="count > 0"
            class="absolute -top-2 -right-1 bg-red-500 text-white text-xs h-5 min-w-5 px-1 rounded-full flex items-center justify-center"
        >
            {{ $n(count) }}
        </span>
    </button>
    <div role="status" class="fixed top-24 right-3 sm:right-6 max-w-[calc(100vw-1.5rem)] z-999">
        <button v-if="toast" type="button" class="bg-white text-gray-800 border border-gray-300 shadow-lg rounded px-4 py-3 text-left" @click="open">
            <i class="fa-solid fa-envelope text-indigo-600 mr-2"></i>{{ toast }}
        </button>
    </div>
</template>
