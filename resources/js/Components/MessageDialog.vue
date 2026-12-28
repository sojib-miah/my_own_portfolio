<script setup>
import { ref, watch } from "vue";
import { dateTime } from "@/lang";

/** The full text of one contact message, or closed when there is none. */
const props = defineProps({ message: Object });
const emit = defineEmits(["close", "unread"]);
const dialog = ref(null);

watch(
    () => props.message,
    (message) => (message ? dialog.value.showModal() : dialog.value.close()),
    { flush: "post" },
);
</script>

<template>
    <dialog
        ref="dialog"
        aria-labelledby="message-title"
        class="m-auto w-[min(40rem,calc(100vw-2rem))] max-h-[85vh] overflow-y-auto rounded border border-gray-300 bg-white text-gray-800 shadow-xl backdrop:bg-black/50"
        @close="emit('close')"
        @click.self="dialog.close()"
    >
        <div v-if="message" class="p-6 space-y-5">
            <div class="flex items-start justify-between gap-4">
                <h2 id="message-title" class="text-xl font-semibold wrap-anywhere">{{ message.name }}</h2>
                <button type="button" class="px-2 text-xl" :aria-label="$t('Close')" @click="dialog.close()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-2">
                <dt class="text-gray-600">{{ $t("Email") }}</dt>
                <dd class="wrap-anywhere"><a :href="`mailto:${message.email}`" class="text-indigo-600 hover:underline">{{ message.email }}</a></dd>
                <template v-if="message.phone">
                    <dt class="text-gray-600">{{ $t("Phone") }}</dt>
                    <dd><a :href="`tel:${message.phone}`" class="text-indigo-600 hover:underline">{{ message.phone }}</a></dd>
                </template>
                <dt class="text-gray-600">{{ $t("Received") }}</dt>
                <dd>{{ dateTime(message.created_at) }}</dd>
            </dl>
            <p class="border-t border-gray-300 pt-5 whitespace-pre-wrap wrap-anywhere leading-relaxed">{{ message.message }}</p>
            <div class="flex justify-end">
                <button type="button" class="px-3 py-1 border border-gray-400 rounded" @click="emit('unread', message)">{{ $t("Mark as unread") }}</button>
            </div>
        </div>
    </dialog>
</template>
