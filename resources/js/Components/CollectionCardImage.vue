<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        src?: string | null;
        alt: string;
        eager?: boolean;
    }>(),
    {
        src: null,
        eager: false,
    },
);

const imgRef = ref<HTMLImageElement | null>(null);
const isLoaded = ref(false);

const syncLoadedFromCache = (): boolean => {
    if (imgRef.value?.complete && imgRef.value?.naturalWidth > 0) {
        isLoaded.value = true;

        return true;
    }

    return false;
};

const markLoaded = (): void => {
    isLoaded.value = true;
};

onMounted(() => {
    syncLoadedFromCache();
});

watch(
    () => props.src,
    () => {
        if (!syncLoadedFromCache()) {
            isLoaded.value = false;
        }
    },
);
</script>

<template>
    <div
        class="h-full w-full transition-opacity duration-500 ease-out"
        :class="isLoaded ? 'opacity-100' : 'opacity-0'"
    >
        <img
            ref="imgRef"
            :src="src ?? undefined"
            :alt="alt"
            :loading="eager ? 'eager' : 'lazy'"
            :fetchpriority="eager ? 'high' : 'auto'"
            :decoding="eager ? 'sync' : 'async'"
            @load="markLoaded"
            @error="markLoaded"
            class="h-full w-full object-cover grayscale-[0.3] transition-transform duration-[2s] group-hover:scale-110 group-hover:grayscale-0 group-hover:will-change-transform"
        />
    </div>
</template>
