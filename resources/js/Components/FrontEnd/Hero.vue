<template>
    <section
        class="relative min-h-screen flex items-center overflow-hidden bg-[radial-gradient(ellipse_at_top,_#1b1b3a_0%,_#0a0a1a_45%,_#050510_100%)]"
    >
        <div
            class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px), linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:60px_60px] opacity-30 pointer-events-none"
        ></div>

        <img
            :src="heroImg"
            alt=""
            class="absolute right-0 top-1/2 -translate-y-1/2 opacity-20 blur-2xl pointer-events-none"
        />

        <div
            class="relative z-10 max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-14 items-center"
        >
            <div>
                <p class="text-pink-500 mb-3 text-lg">Hello,</p>

                <h1
                    class="text-4xl md:text-6xl font-extrabold leading-tight text-slate-500"
                >
                    This is
                    <span class="text-pink-500">Md. Sojib</span>,
                    <br />
                    I'm a
                    <span class="text-emerald-400">Software Developer</span>.
                </h1>

                <p class="max-w-xl text-slate-400 mt-6 text-lg">
                    I build scalable, high-performance web applications using
                    modern technologies.
                </p>

                <div class="flex gap-5 mt-10">
                    <a
                        href="#contact"
                        class="px-7 py-3 rounded-full border border-pink-500 text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-pink-500/30"
                    >
                        Contact Me <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>

                    <a
                        href="/storage/images/profile/MD_Sojib.pdf"
                        download
                        class="px-7 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-purple-500/40"
                    >
                        Get Resume <i class="fa-solid fa-arrow-down ml-2"></i>
                    </a>
                </div>
            </div>

            <div class="relative">
                <div
                    class="bg-gradient-to-br from-[#0f1133] to-[#07081a] border border-white/10 rounded-xl p-6 shadow-2xl backdrop-blur-md"
                >
                    <div class="flex gap-2 mb-4 border-b border-white/10 pb-5">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                        <span class="w-3 h-3 rounded-full bg-green-400"></span>
                    </div>

                    <pre
                        class="text-sm leading-relaxed font-mono text-slate-200"
                    >
  <span class="text-pink-400">const</span> coder = &#123;
    name: <span class="text-emerald-400">'MD. Sojib'</span>,
    skills: [
      <span class="text-yellow-300">'ReactJs'</span>,<span class="text-yellow-300">'VueJs'</span>,<span class="text-yellow-300">'PHP'</span>,<span class="text-yellow-300">'Laravel'</span>,<span class="text-yellow-300">'Python'</span>,<span class="text-yellow-300">'Django'</span>,<span class="text-yellow-300">'MySQL'</span>,
      <span class="text-yellow-300">'SQLite'</span>,<span class="text-yellow-300">'Git'</span>,<span class="text-yellow-300">'Github'</span>,<span class="text-yellow-300">'HTML'</span>,<span class="text-yellow-300">'CSS'</span>,<span class="text-yellow-300">'JavaScript'</span>,<span class="text-yellow-300">'JQuery'</span>
    ],
    hardWorker: <span class="text-purple-400">true</span>,
    quickLearner: <span class="text-purple-400">true</span>,
    problemSolver: <span class="text-purple-400">true</span>,
    hireable() &#123;
      <span class="text-pink-400">return</span> (
        <span class="text-cyan-400">this</span>.hardWorker &&
        <span class="text-cyan-400">this</span>.problemSolver &&
        <span class="text-cyan-400">this</span>.skills.length &gt;= <span class="text-purple-400">5</span>
      );
    &#125;
  &#125;;
          </pre>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import heroImg from "/public/storage/images/profile/hero.svg";
</script>
