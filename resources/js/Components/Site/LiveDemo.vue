<script setup>
// The live site in a frame, at real device widths, scaled to fit. Loads on request only.
import { computed, onMounted, onUnmounted, ref } from "vue";

const props = defineProps({ url: String, title: String });

const sizes = { Phone: [390, 760], Tablet: [820, 1000], Desktop: [1280, 800] };
const size = ref(null);
const box = ref(null);
const room = ref(1000);
let observer;

onMounted(() => {
    observer = new ResizeObserver(([entry]) => requestAnimationFrame(() => (room.value = entry.contentRect.width)));
    observer.observe(box.value);
});
onUnmounted(() => observer?.disconnect());

const frame = computed(() => {
    const [width, height] = sizes[size.value] ?? sizes.Desktop;
    const scale = Math.min(1, room.value / width);
    return {
        outer: { width: `${width * scale}px`, height: `${height * scale}px` },
        inner: { width: `${width}px`, height: `${height}px`, transform: `scale(${scale})` },
    };
});
</script>

<template>
    <section class="sub">
        <h2>{{ $t("Try it here") }}</h2>
        <div class="demo-bar" role="group" :aria-label="$t('Screen size')">
            <button v-for="(_, name) in sizes" :key="name" type="button" :aria-pressed="size === name" @click="size = name">{{ $t(name) }}</button>
        </div>
        <div v-show="size" class="demo">
            <div ref="box">
                <div v-if="size" class="demo-frame" :style="frame.outer">
                    <iframe :src="props.url" :title="title" :style="frame.inner" sandbox="allow-scripts allow-same-origin allow-forms allow-popups" referrerpolicy="no-referrer" />
                </div>
            </div>
        </div>
        <p v-if="!size" class="made">{{ $t("Pick a screen size to load the site.") }}</p>
    </section>
</template>
