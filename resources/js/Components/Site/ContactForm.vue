<script setup>
import { computed } from "vue";
import { useForm, usePage } from "@inertiajs/vue3";

const page = usePage();
const sent = computed(() => form.wasSuccessful && page.props.flash?.status);
const form = useForm({ name: "", email: "", phone: "", message: "" });

function submit() {
    form.post("/contact", {
        preserveScroll: true,
        preserveState: true,
        onSuccess: ({ props }) => {
            if (!props.flash?.error) form.reset();
        },
    });
}
</script>

<template>
    <form @submit.prevent="submit">
        <label class="field">
            <span>{{ $t("Your name") }}</span>
            <input v-model="form.name" autocomplete="name" required maxlength="255" />
            <p v-if="form.errors.name" class="problem">{{ form.errors.name }}</p>
        </label>
        <label class="field">
            <span>{{ $t("Your email") }}</span>
            <input v-model="form.email" type="email" autocomplete="email" required maxlength="255" />
            <p v-if="form.errors.email" class="problem">{{ form.errors.email }}</p>
        </label>
        <label class="field">
            <span>{{ $t("Phone number (optional)") }}</span>
            <input v-model="form.phone" type="tel" autocomplete="tel" maxlength="30" />
            <p v-if="form.errors.phone" class="problem">{{ form.errors.phone }}</p>
        </label>
        <label class="field">
            <span>{{ $t("Message") }}</span>
            <textarea v-model="form.message" required maxlength="5000" />
            <p v-if="form.errors.message" class="problem">{{ form.errors.message }}</p>
        </label>
        <button class="button" :disabled="form.processing">
            {{ $t(form.processing ? "Sending…" : "Send message") }}
        </button>
        <div role="status">
            <p v-if="sent" class="done">{{ sent }}</p>
            <p v-else-if="$page.props.flash?.error" class="problem">{{ $page.props.flash.error }}</p>
        </div>
    </form>
</template>
