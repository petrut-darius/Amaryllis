<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const structuredData = computed(() => {
    return JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'AboutPage',
        mainEntity: {
            '@id': 'https://floraria-amaryllis.ro/#organization',
        },
        description:
            'Povestea Amaryllis - O tradiție de peste 25 de ani în design floral și evenimente premium în Târgu Mureș.',
        publisher: {
            '@id': 'https://floraria-amaryllis.ro/#organization',
        },
    });
});
</script>

<template>
    <Head>
        <title>Povestea Noastră | Amaryllis Florărie Târgu Mureș</title>
        <meta
            name="description"
            content="Descoperă povestea Amaryllis: peste 25 de ani de pasiune pentru evenimente și flori în Târgu Mureș. Eleganță, autenticitate și emoție în fiecare creație florală."
        />
        <link rel="canonical" :href="route('about')" />

        <meta
            property="og:title"
            content="Povestea Noastră | Amaryllis Florărie Târgu Mureș"
        />
        <meta
            property="og:description"
            content="Amaryllis un loc în care eleganța, autenticitatea și emoția se întâlnesc. De la decoruri premium la arta floristicii moderne."
        />
        <meta property="og:type" content="website" />
        <meta property="og:url" :content="route('about')" />
        <meta
            property="og:image"
            content="https://floraria-amaryllis.ro/amaryllis_logo.png"
        />

        <component :is="'script'" type="application/ld+json">
            {{ structuredData }}
        </component>
    </Head>
    <GuestLayout>
        <div class="space-y-6 pt-4 md:space-y-10 md:pt-6">
            <!-- Story Section: Large Scale Editorial -->
            <section
                class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-16"
            >
                <div
                    class="order-2 space-y-6 px-4 md:space-y-8 md:px-0 lg:order-1 lg:col-span-6"
                >
                    <div class="mx-auto max-w-3xl text-center">
                        <h1
                            class="animate-reveal font-serif text-3xl leading-[1.1] text-brand-charcoal md:text-6xl md:leading-[1]"
                        >
                            Fondată din <br />
                            <span
                                class="font-script text-3xl font-normal tracking-normal text-brand-gold lowercase italic md:text-6xl"
                                >pasiune pentru frumos</span
                            >
                        </h1>
                    </div>
                    <div
                        class="animate-fade-in-up max-w-xl space-y-4 text-base leading-relaxed font-normal text-brand-charcoal/85 delay-500 md:space-y-6 md:text-lg"
                    >
                        <p>
                            Totul a început acum aproape 25 de ani, din pasiunea
                            pentru organizarea de evenimente. De la nunți și
                            botezuri până la majorate, fondatoarea Amaryllis a
                            fost printre primele persoane din Târgu Mureș care
                            au introdus decorurile premium și husele de brocard.
                        </p>
                        <p>
                            Experiența a dus firesc către lumea florilor, iar în
                            2015 am preluat florăria înființată în 2003. Astăzi,
                            Amaryllis este locul în care eleganța,
                            autenticitatea și emoția dau viață fiecărui moment.
                        </p>
                    </div>
                    <div class="animate-fade-in pt-2 delay-700 md:pt-4">
                        <div class="h-px w-16 bg-brand-gold/50 md:w-24"></div>
                    </div>
                </div>
                <div
                    class="group relative order-first aspect-[3/4] overflow-hidden bg-brand-cream shadow-xl md:aspect-[4/5] md:shadow-2xl lg:order-last lg:col-span-6"
                >
                    <img
                        src="/images/about-us-main-960w.webp"
                        srcset="
                            /images/about-us-main-640w.webp 640w,
                            /images/about-us-main-960w.webp 960w
                        "
                        sizes="(min-width: 1024px) 50vw, 100vw"
                        alt="Amaryllis Studio"
                        width="960"
                        height="1280"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                        class="h-full w-full object-cover grayscale-[0.4] transition-all duration-[3s] group-hover:scale-110 group-hover:grayscale-0"
                    />
                    <div
                        class="absolute inset-0 bg-brand-charcoal/10 transition-colors duration-1000 group-hover:bg-transparent"
                    ></div>
                </div>
            </section>

            <!-- Philosophy Section: Asymmetrical Split -->
            <section class="space-y-10 px-4 md:space-y-16 md:px-0">
                <div class="mx-auto max-w-3xl text-center">
                    <h2
                        class="font-serif text-2xl text-brand-charcoal md:text-7xl"
                    >
                        O abordare
                        <span
                            class="font-script text-2xl font-normal tracking-normal text-brand-gold lowercase italic md:text-8xl"
                            >autentică</span
                        >
                    </h2>
                </div>

                <div
                    class="grid grid-cols-1 items-start gap-8 md:grid-cols-12 md:gap-12"
                >
                    <!-- Column 1 -->
                    <div class="group space-y-6 md:col-span-6 md:space-y-8">
                        <div
                            class="relative aspect-[3/4] overflow-hidden bg-brand-ruby/10 shadow-xl md:aspect-[4/5] md:shadow-2xl"
                        >
                            <img
                                src="/images/about-us-second-960w.webp"
                                srcset="
                                    /images/about-us-second-640w.webp 640w,
                                    /images/about-us-second-960w.webp 960w
                                "
                                sizes="(min-width: 768px) 50vw, 100vw"
                                alt="Design Floral"
                                width="960"
                                height="1280"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover grayscale-[0.2] transition-transform duration-[2s] group-hover:scale-110 group-hover:grayscale-0"
                            />
                        </div>
                        <div class="max-w-md space-y-3 md:space-y-4">
                            <h3
                                class="font-serif text-xl text-brand-charcoal italic md:text-5xl"
                            >
                                Design Intuitiv
                            </h3>
                            <p
                                class="text-sm leading-relaxed font-normal text-brand-charcoal/80 md:text-base"
                            >
                                La Amaryllis, credem că florile transmit emoții
                                și spun povești dincolo de cuvinte. Fiecare
                                creație este realizată cu grijă și adaptată
                                fiecărui client, într-un stil autentic, fresh și
                                elegant, care transformă orice moment într-o
                                amintire de neuitat.
                            </p>
                        </div>
                    </div>
                    <!-- Column 2 (Offset) -->
                    <div
                        class="group space-y-6 md:col-span-6 md:mt-10 md:space-y-8"
                    >
                        <div
                            class="relative aspect-[3/4] overflow-hidden bg-brand-rose/10 shadow-xl md:aspect-[4/5] md:shadow-2xl"
                        >
                            <img
                                src="/images/about-us-third-960w.webp"
                                srcset="
                                    /images/about-us-third-640w.webp 640w,
                                    /images/about-us-third-960w.webp 960w
                                "
                                sizes="(min-width: 768px) 50vw, 100vw"
                                alt="Evoluție"
                                width="960"
                                height="1280"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover grayscale-[0.2] transition-transform duration-[2s] group-hover:scale-110 group-hover:grayscale-0"
                            />
                        </div>
                        <div class="max-w-md space-y-3 md:ml-auto md:space-y-4">
                            <h3
                                class="font-serif text-xl text-brand-charcoal italic md:text-5xl"
                            >
                                Evoluție Constantă
                            </h3>
                            <p
                                class="text-sm leading-relaxed font-normal text-brand-charcoal/80 md:text-base"
                            >
                                De la florăria de pe strada Tisei, ne continuăm
                                astăzi povestea într-un nou spațiu, pe strada 1
                                Decembrie 1918, păstrând aceeași pasiune și o
                                viziune modernă. Ne dorim să oferim o experiență
                                florală deosebită și să fim un brand local ales
                                pentru calitate, profesionalism și emoția
                                fiecărei vizite.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Final Quote: Minimalist Grandeur -->
            <section
                class="mx-4 border-t border-brand-charcoal py-8 text-center md:mx-0 md:py-12"
            >
                <div class="mx-auto max-w-4xl space-y-6 md:space-y-8">
                    <p
                        class="font-serif text-xl leading-snug text-brand-charcoal italic md:text-6xl"
                    >
                        "Într-un oraș al recomandărilor sincere, ne-am construit
                        povestea natural prin
                        <span
                            class="font-script text-2xl tracking-normal text-brand-gold lowercase md:text-8xl"
                            >emoții reale</span
                        >
                        și oameni mulțumiți."
                    </p>
                    <div class="animate-fade-in-up pt-4 delay-500 md:pt-6">
                        <Link :href="route('contact.create')">
                            <PrimaryButton>Contactează-ne</PrimaryButton>
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </GuestLayout>
</template>

<style scoped>
@keyframes fade-in {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out forwards;
}

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
}

@keyframes reveal {
    from {
        clip-path: inset(100% 0 0 0);
    }
    to {
        clip-path: inset(0 0 0 0);
    }
}

.animate-reveal {
    animation: reveal 1.5s cubic-bezier(0.77, 0, 0.175, 1) forwards;
}

.delay-100 {
    animation-delay: 0.1s;
}
.delay-300 {
    animation-delay: 0.3s;
}
.delay-500 {
    animation-delay: 0.5s;
}
.delay-700 {
    animation-delay: 0.7s;
}
</style>
