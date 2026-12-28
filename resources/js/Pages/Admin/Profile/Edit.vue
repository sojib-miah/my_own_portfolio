<script setup>
import { Head, router, useForm, usePage } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import TextInput from "@/Shared/TextInput.vue";
import FileInput from "@/Shared/FileInput.vue";
import { route } from "ziggy-js";
defineProps(["modelValue", "label", "error", "type", "placeholder", "id"]);

const user = usePage().props.user;

const form = useForm({
    name: user.name,
    image: null,
    old_password: "",
    new_password: "",
    new_password_confirmation: "",
});

function submit() {
    form.post(route("admin.profile.update"), {
        preserveScroll: true,
        onSuccess: () => {
            router.reload({ only: ['auth'] })
        },
    });
}
</script>

<template>
    <Layout>
        <Head :title="$t('Edit Profile')" />
        <FlashMessage
            v-if="$page.props.flash?.status"
            :message="$page.props.flash.status"
            type="success"
        />
        <div
            class="max-w-xl mx-auto bg-white p-6 rounded shadow border border-gray-300"
        >
            <h2 class="text-xl font-bold mb-4">{{ $t("My Profile") }}</h2>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="mb-4">
                    <TextInput
                        id="name"
                        :label="$t('Name')"
                        v-model="form.name"
                        :error="form.errors.name"
                        :placeholder="$t('Name...')"
                    />
                </div>

                <div class="mb-4">
                    <TextInput
                        id="old_password"
                        :label="$t('Old Password')"
                        type="password"
                        v-model="form.old_password"
                        :error="form.errors.old_password"
                        :placeholder="$t('Old Password...')"
                    />
                </div>

                <div class="mb-4">
                    <TextInput
                        id="new_password"
                        :label="$t('New Password')"
                        type="password"
                        v-model="form.new_password"
                        :error="form.errors.new_password"
                        :placeholder="$t('New Password...')"
                    />
                </div>

                <div class="mb-4">
                    <TextInput
                        id="new_password_confirmation"
                        :label="$t('Confirm Password')"
                        type="password"
                        v-model="form.new_password_confirmation"
                        :error="form.errors.new_password_confirmation"
                        :placeholder="$t('Confirm Password...')"
                    />
                </div>

                <div>
                    <FileInput
                        v-model="form.image"
                        :label="$t('Profile Picture')"
                        accept="image/*"
                        :multiple="false"
                        :error="form.errors.image"
                    />
                    <img
                        v-if="user.image"
                        :src="`/storage/${user.image}`"
                        class="mt-2 w-20 h-20 rounded-full object-cover"
                    />
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="btn rounded-sm fw-normal flex justify-center items-center gap-4"
                        :class="{ 'btn-spinner': form.processing }"
                        :disabled="form.processing"
                    >
                        <span>{{ $t(form.processing
                                ? "Update Profile..."
                                : "Update Profile") }}</span>
                        <span v-if="form.processing" class="spinner"></span>
                    </button>
                </div>
            </form>
        </div>
    </Layout>
</template>
