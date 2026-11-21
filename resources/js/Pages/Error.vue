<script setup>
import { Head } from '@inertiajs/vue3';
import { useStatusName, useStatusMessage } from '@/composables/status';
import logotype from '/public/amaryllis_logo.png';

const props = defineProps({ status: Number });
</script>

<template>
    <Head>
        <title>{{ useStatusName(status) }}</title>
    </Head>

    <div class="flex h-screen justify-center">
        <div class="flex items-center space-x-10">
            <img class="w-20" v-bind:src="logotype" decoding="async" />

            <div
                class="text-primary-black flex flex-col items-start space-y-2 font-mono"
            >
                <h1
                    class="text-primary-blue text-2xl"
                    v-text="`${props.status} - ${useStatusName(status)}`"
                />

                <p class="text-md" v-text="useStatusMessage(status)" />
            </div>
        </div>
    </div>
</template>
