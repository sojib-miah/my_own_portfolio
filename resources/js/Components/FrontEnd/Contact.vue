<script setup>
import FlashMessage from "@/Shared/FlashMessage.vue";
import { useForm } from "@inertiajs/vue3";

const form = useForm({
    name: "",
    email: "",
    message: "",
});

function submit() {
    form.post(route("contact.store"), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
}
</script>

<template>
    <FlashMessage
        v-if="$page.props.flash?.status"
        :message="$page.props.flash.status"
        type="success"
    />

    <section
        id="contact"
        class="relative py-32 bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
    >
        <div
            class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-20 items-center"
        >
            <div class="contact-card">
                <h3
                    class="text-emerald-400 text-2xl font-semibold tracking-widest mb-4"
                >
                    CONTACT WITH ME
                </h3>

                <p class="text-slate-300 mb-8 text-sm leading-relaxed">
                    If you have any questions or concerns, please don't hesitate
                    to contact me. I am open to any work opportunities that
                    align with my skills and interests.
                </p>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label>Your Name:</label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="border p-2 w-full"
                            required
                        />
                        <span v-if="form.errors.name" class="text-red-500">{{
                            form.errors.name
                        }}</span>
                    </div>

                    <div>
                        <label>Your Email:</label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="border p-2 w-full"
                            required
                        />
                        <span v-if="form.errors.email" class="text-red-500">{{
                            form.errors.email
                        }}</span>
                    </div>

                    <div>
                        <label>Your Message:</label>
                        <textarea
                            v-model="form.message"
                            rows="4"
                            class="border p-2 w-full"
                            required
                        ></textarea>
                        <span v-if="form.errors.message" class="text-red-500">{{
                            form.errors.message
                        }}</span>
                    </div>

                    <button
                        type="submit"
                        class="send-btn bg-blue-600 text-white px-4 py-2 rounded"
                    >
                        SEND MESSAGE ✉
                    </button>
                </form>
            </div>

            <div class="relative space-y-8">
                <div class="space-y-6 text-white">
                    <div class="info-item">
                        <span>@</span>
                        <p>sojibmia24.bd@gmail.com</p>
                    </div>

                    <div class="info-item">
                        <span>📞</span>
                        <p>+8801521768736</p>
                    </div>

                    <div class="info-item">
                        <span>📍</span>
                        <p>Mohakhali, Dhaka, Bangladesh - 1212</p>
                    </div>
                </div>

                <div class="flex gap-4 pt-6">
                    <div>
                        <a
                            href="https://github.com/sojib-miah"
                            target="_blank"
                            class="social"
                        >
                            <i class="fab fa-github text-2xl"></i>
                        </a>
                    </div>
                    <div>
                        <a
                            href="https://www.linkedin.com/in/md-sojib-mia/"
                            target="_blank"
                            class="social"
                        >
                            <i
                                class="fab fa-linkedin text-2xl text-blue-600"
                            ></i>
                        </a>
                    </div>
                    <div>
                        <a
                            href="https://www.facebook.com/Sojib.Mia.360"
                            target="_blank"
                            class="social"
                        >
                            <i
                                class="fab fa-facebook text-2xl text-blue-500"
                            ></i>
                        </a>
                    </div>
                </div>

                <div class="contact-tab">CONTACT</div>
            </div>
        </div>
    </section>
</template>

<script setup></script>

<style scoped>
.contact-card {
    background: linear-gradient(145deg, #141538, #0a0b25);
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 36px;
    box-shadow: 0 40px 120px rgba(0, 0, 0, 0.6);
}

label {
    display: block;
    color: white;
    font-size: 14px;
    margin-bottom: 6px;
}

input,
textarea {
    width: 100%;
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    padding: 12px 14px;
    color: white;
    outline: none;
}

input:focus,
textarea:focus {
    border-color: #7c3aed;
}

.send-btn {
    width: 100%;
    margin-top: 8px;
    padding: 14px;
    border-radius: 999px;
    background: linear-gradient(to right, #ec4899, #7c3aed);
    color: white;
    font-weight: 600;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.send-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 60px rgba(236, 72, 153, 0.5);
}

.info-item {
    display: flex;
    gap: 14px;
    align-items: center;
    font-size: 16px;
}

.info-item span {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: grid;
    place-items: center;
}

.social {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.social:hover {
    background: #7c3aed;
}

.contact-tab {
    position: absolute;
    right: -58px;
    top: 40%;
    transform: rotate(-90deg);
    background: linear-gradient(to right, #7c3aed, #4f46e5);
    padding: 10px 24px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    letter-spacing: 2px;
}
</style>
