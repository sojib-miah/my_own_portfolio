<script setup>
import { computed } from "vue";
import { Head } from "@inertiajs/vue3";

const props = defineProps({ status: { type: Number, required: true } });

const message = computed(
    () =>
        ({
            401: ["Please sign in", "You need to be signed in to see this page."],
            403: ["No access", "Your account does not have permission to see this page."],
            404: ["Page not found", "The address may be mistyped, or the page has moved."],
            429: ["Too many requests", "Please wait a minute and try again."],
            503: ["Down for maintenance", "The site will be back shortly."],
        })[props.status] ?? ["Something went wrong", "The problem is on our side. Please try again in a moment."],
);
</script>

<template>
    <Head :title="$t(message[0])" />
    <!-- Styled on its own because both the site and the admin panel show it. -->
    <main class="error">
        <p class="error-code">{{ $n(status) }}</p>
        <h1>{{ $t(message[0]) }}</h1>
        <p>{{ $t(message[1]) }}</p>
        <a href="/">{{ $t("Go to the home page") }}</a>
    </main>
</template>

<style scoped>
.error {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 1rem;
    padding: 2rem clamp(1.25rem, 8vw, 8rem);
    line-height: 1.5;
}
.error h1 {
    font-size: clamp(2.5rem, 7vw, 5rem);
    font-weight: 700;
    line-height: 1;
}
.error-code {
    font-size: 1.25rem;
    font-weight: 700;
    color: light-dark(#bd2f26, #ff9d92);
}
.error a {
    text-decoration: underline;
}
</style>
