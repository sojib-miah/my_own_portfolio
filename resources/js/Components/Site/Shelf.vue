<script setup>
// Every project as a book spine. One Tab stop; arrow keys walk along the shelf.
import { computed, ref } from "vue";
import { Link } from "@inertiajs/vue3";
import { n } from "@/lang";

const props = defineProps({ books: Array });

const root = ref(null);
const current = ref(0);
const peek = ref(null);
const picked = ref(null);

const languages = computed(() => {
    const counts = {};
    for (const { language } of props.books) if (language) counts[language] = (counts[language] ?? 0) + 1;
    return Object.entries(counts).sort((a, b) => b[1] - a[1]);
});
const firstOfYear = (i) => (props.books[i].year !== props.books[i - 1]?.year ? n(props.books[i].year) : null);

function show(book, event) {
    const area = root.value.getBoundingClientRect();
    const spine = event.currentTarget.getBoundingClientRect();
    const width = 272;
    const left = spine.left - area.left + spine.width / 2 - width / 2;
    // The room above the shelf ends where the tallest spines do, plus the lift on hover.
    peek.value = { book, left: Math.max(0, Math.min(left, area.width - width)) };
}
function walk(event) {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
    if (!step) return;
    event.preventDefault();
    current.value = (current.value + step + props.books.length) % props.books.length;
    root.value.querySelectorAll(".spine a")[current.value].focus();
}
</script>

<template>
    <div class="shelf-area wrap">
        <div ref="root" style="position: relative" @mouseleave="peek = null" @focusout="peek = null">
            <div class="shelf-scroll">
                <ol class="shelf" :class="{ picking: picked }" :aria-label="$t('All projects, oldest first')" @keydown="walk">
                    <li
                        v-for="(book, i) in books"
                        :key="book.slug"
                        class="spine"
                        :class="{ big: book.is_featured, picked: book.language === picked }"
                        :data-lang="book.language"
                        :data-year="firstOfYear(i)"
                        :style="{ '--w': book.width, '--h': `${book.height}%` }"
                    >
                        <Link
                            :href="`/work/${book.slug}`"
                            :tabindex="i === current ? 0 : -1"
                            @mouseenter="show(book, $event)"
                            @focus="(current = i), show(book, $event)"
                        ><span>{{ book.title }}</span></Link>
                    </li>
                </ol>
            </div>
            <div v-if="peek" class="peek" :style="{ left: `${peek.left}px` }" aria-hidden="true">
                <img v-if="peek.book.image" :src="peek.book.image" alt="" width="272" height="183" />
                <p>{{ peek.book.title }}<small>{{ peek.book.language }}, {{ $n(peek.book.year) }}</small></p>
            </div>
        </div>
        <div class="legend">
            <button
                v-for="[name, count] in languages"
                :key="name"
                type="button"
                :data-lang="name"
                :aria-pressed="picked === name"
                @click="picked = picked === name ? null : name"
            >{{ name }} {{ $n(count) }}</button>
            <Link href="/projects">{{ $t('All :count projects', { count: books.length }) }}</Link>
        </div>
    </div>
</template>
