<template>
    <section
        id="about"
        class="relative py-32 overflow-hidden bg-[radial-gradient(circle_at_left,_#10143a_0%,_#07081a_45%,_#050510_100%)]"
        data-aos="fade-up"
    >
        <div
            class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px), linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:80px_80px] opacity-20 pointer-events-none"
        ></div>

        <div
            class="relative z-10 max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-center"
        >
            <div>
                <p class="text-emerald-400 font-semibold mb-4 tracking-wider">
                    WHO I AM?
                </p>

                <p class="text-slate-300 leading-relaxed text-lg text-justify">
                    My name is
                    <span class="text-white font-semibold">MD. Sojib</span>. I
                    am a professional and enthusiastic programmer in my daily
                    life. I am a quick learner with a self-learning attitude. I
                    love to learn and explore new technologies and am passionate
                    about problem-solving. I love almost all the stacks of web
                    application development and love to make the web more open
                    to the world. My core skill is based on JavaScript and I
                    love to do most of the things using JavaScript. I am
                    available for any kind of job opportunity that suits my
                    skills and interests.
                </p>
            </div>

            <div class="relative flex justify-between md:ml-20">
                <div
                    class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 p-2 shadow-2xl"
                >
                    <img
                        :src="aboutImg"
                        alt="About Image"
                        class="w-72 h-80 object-cover rounded-xl grayscale contrast-110 brightness-90 transition-all duration-500 ease-out group-hover:grayscale-0 group-hover:contrast-100 group-hover:brightness-100"
                    />
                </div>

                <div class="relative hidden md:flex items-center">
                    <span
                        class="px-6 py-3 text-sm tracking-widest font-semibold bg-gradient-to-b from-purple-600 to-indigo-600 text-white rounded-lg rotate-90 shadow-xl"
                    >
                        ABOUT ME
                    </span>
                    <span class="w-px h-40 bg-purple-500 opacity-50"></span>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import aboutImg from "/public/storage/images/profile/sojib3.png";
</script>
