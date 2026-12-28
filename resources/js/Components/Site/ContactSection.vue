<script setup>
import { ref } from "vue";
import ContactForm from "./ContactForm.vue";

const props = defineProps({ profile: Object });
const copied = ref("");

async function copyEmail() {
    // The clipboard is missing without HTTPS, and the browser may refuse it.
    try {
        await navigator.clipboard.writeText(props.profile.email);
        copied.value = "Copied";
    } catch {
        copied.value = "Copying is blocked, select the address above";
    }
    setTimeout(() => (copied.value = ""), 3000);
}
</script>

<template>
    <section id="contact" class="room section">
        <div class="wrap contact">
            <div>
                <h2>{{ $t("Have something to build?") }}</h2>
                <dl class="ways">
                    <div>
                        <dt>{{ $t("Email") }}</dt>
                        <dd>
                            <a :href="`mailto:${profile.email}`">{{ profile.email }}</a><br />
                            <button class="link-button" type="button" @click="copyEmail">{{ $t(copied || "Copy address") }}</button>
                        </dd>
                    </div>
                    <div v-if="profile.phone">
                        <dt>{{ $t("Phone") }}</dt>
                        <dd><a :href="`tel:${profile.phone}`">{{ profile.phone }}</a></dd>
                    </div>
                    <div v-if="profile.location">
                        <dt>{{ $t("Location") }}</dt>
                        <dd>{{ profile.location }}</dd>
                    </div>
                </dl>
            </div>
            <ContactForm />
        </div>
    </section>
</template>
