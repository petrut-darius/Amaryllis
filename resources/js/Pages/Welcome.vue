<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const scrollY = ref(0);
const targetScrollY = ref(0);
const headerHeight = ref(0);
const isMobile = ref(false);

const updateHeaderHeight = () => {
    const header = document.querySelector('header');
    if (header) {
        headerHeight.value = header.offsetHeight;
    }
    isMobile.value = window.innerWidth < 768;
};

let rafId = null;
const lerp = (start, end, factor) => start + (end - start) * factor;

const smoothScrollLoop = () => {
    // Smoothly interpolate scrollY towards targetScrollY
    // 0.1 is the smoothing factor (lower = smoother/slower)
    scrollY.value = lerp(scrollY.value, targetScrollY.value, 0.1);

    // Continue the loop if there's still a significant difference
    if (Math.abs(scrollY.value - targetScrollY.value) > 0.01) {
        rafId = requestAnimationFrame(smoothScrollLoop);
    } else {
        scrollY.value = targetScrollY.value;
        rafId = null;
    }
};

const handleScroll = () => {
    targetScrollY.value = window.scrollY;
    if (!rafId) {
        rafId = requestAnimationFrame(smoothScrollLoop);
    }
};

onMounted(() => {
    updateHeaderHeight();
    targetScrollY.value = window.scrollY;
    scrollY.value = window.scrollY;
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', updateHeaderHeight);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('resize', updateHeaderHeight);
    if (rafId) cancelAnimationFrame(rafId);
});

const heroScrollProgress = computed(() => {
    if (typeof window === 'undefined') return 0;

    // Use documentElement.clientHeight for more stable vh on mobile Safari
    const vh = document.documentElement.clientHeight || window.innerHeight;
    const heroCenter = headerHeight.value + vh * 0.5;
    const viewportCenter = vh / 2;
    const triggerPoint = heroCenter - viewportCenter;

    if (scrollY.value <= triggerPoint) return 0;

    // Adjusted duration for a more controlled travel distance
    const scrollDuration = vh * 0.5;
    const progress = (scrollY.value - triggerPoint) / scrollDuration;

    return Math.min(Math.max(progress, 0), 1);
});

const pinnedOffset = computed(() => {
    if (typeof window === 'undefined') return 0;
    const vh = document.documentElement.clientHeight || window.innerHeight;
    const heroCenter = headerHeight.value + vh * 0.5;
    const viewportCenter = vh / 2;
    const triggerPoint = heroCenter - viewportCenter;

    if (scrollY.value <= triggerPoint) return 0;

    const scrollDuration = vh * 0.5;
    const offset = scrollY.value - triggerPoint;

    // Reduced pinning and sink to avoid hitting the image below
    const pinning = Math.min(offset, scrollDuration);
    const sink = heroScrollProgress.value * (vh * 0.05);

    return pinning + sink;
});

const structuredData = computed(() => {
    return JSON.stringify({
        '@context': 'https://schema.org',
        '@graph': [
            {
                '@type': 'LocalBusiness',
                '@id': 'https://floraria-amaryllis.ro/#organization',
                name: 'Amaryllis Floral Design',
                url: 'https://floraria-amaryllis.ro',
                logo: 'https://floraria-amaryllis.ro/amaryllis_logo.png',
                image: 'https://floraria-amaryllis.ro/amaryllis_logo.png',
                description:
                    'Florărie boutique în Târgu Mureș specializată în design floral creativ, buchete artizanale și decor pentru evenimente.',
                telephone: '+40743331147',
                email: 'hello@amaryllis.com',
                address: {
                    '@type': 'PostalAddress',
                    addressLocality: 'Târgu Mureș',
                    addressCountry: 'RO',
                },
                geo: {
                    '@type': 'GeoCoordinates',
                    latitude: 46.53663,
                    longitude: 24.58163,
                },
                openingHoursSpecification: [
                    {
                        '@type': 'OpeningHoursSpecification',
                        dayOfWeek: [
                            'Monday',
                            'Tuesday',
                            'Wednesday',
                            'Thursday',
                            'Friday',
                            'Saturday',
                        ],
                        opens: '09:00',
                        closes: '19:00',
                    },
                ],
                sameAs: [
                    'https://www.facebook.com/amaryllis.flori',
                    'https://www.instagram.com/amaryllis.flori',
                ],
            },
            {
                '@type': 'WebSite',
                '@id': 'https://floraria-amaryllis.ro/#website',
                url: 'https://floraria-amaryllis.ro',
                name: 'Amaryllis Floral Design',
                publisher: {
                    '@id': 'https://floraria-amaryllis.ro/#organization',
                },
                inLanguage: 'ro-RO',
            },
        ],
    });
});
</script>

<template>
    <Head>
        <title>Florărie Târgu Mureș | Buchete & Nunți – Amaryllis</title>
        <meta
            name="description"
            content="Florărie boutique în Târgu Mureș. Creăm buchete unice, aranjamente florale pentru evenimente, nunți și botezuri. Livrare flori la domiciliu și design floral de excepție."
        />
        <link rel="canonical" :href="route('home')" />

        <meta
            property="og:title"
            content="Amaryllis | Florărie Târgu Mureș - Design Floral Creativ"
        />
        <meta
            property="og:description"
            content="Florărie boutique în Târgu Mureș. Creăm buchete unice, aranjamente florale pentru evenimente, nunți și botezuri."
        />
        <meta property="og:type" content="website" />
        <meta property="og:url" :content="route('home')" />
        <meta property="og:image" content="/amaryllis_logo.png" />

        <component :is="'script'" type="application/ld+json">
            {{ structuredData }}
        </component>
    </Head>

    <GuestLayout>
        <div class="mt-4">
            <!-- Hero Section: Editorial & Grand -->
            <section
                class="animate-fade-in relative -mx-4 flex min-h-[75dvh] items-center justify-center sm:-mx-8"
                :style="{
                    marginBottom: isMobile
                        ? `${15 + heroScrollProgress * 10}dvh`
                        : `${15 + heroScrollProgress * 45}dvh`,
                }"
            >
                <div
                    class="absolute inset-0 z-0 transform-gpu overflow-hidden"
                    :style="{ opacity: 1 - heroScrollProgress }"
                >
                    <picture class="block h-full w-full">
                        <source
                            media="(min-width: 768px)"
                            srcset="
                                /images/hero-desktop-1200.webp 1200w,
                                /images/hero-desktop-1600.webp 1600w
                            "
                            sizes="100vw"
                            width="1600"
                            height="900"
                        />
                        <img
                            src="/images/hero-mobile-900.webp"
                            srcset="
                                /images/hero-mobile-640.webp 640w,
                                /images/hero-mobile-900.webp 900w
                            "
                            sizes="100vw"
                            width="900"
                            height="1350"
                            fetchpriority="high"
                            decoding="async"
                            alt="Buchet de flori proaspete creat în atelierul Amaryllis, Târgu Mureș"
                            class="h-full w-full object-cover"
                        />
                    </picture>
                    <h1
                        class="mb-8 text-xs font-semibold tracking-[0.35em] text-brand-charcoal uppercase md:text-sm"
                    >
                        Florărie Târgu Mureș | Buchete & Nunți – Amaryllis
                    </h1>
                    <div
                        class="absolute inset-0 bg-gradient-to-b from-brand-charcoal/20 via-transparent to-brand-cream/60"
                    ></div>
                </div>

                <div
                    class="relative z-30 flex w-full items-center justify-center px-4 sm:px-6"
                >
                    <div
                        class="flex transform-gpu flex-col items-center text-center will-change-transform"
                        :style="{
                            transform: `translate3d(0, ${isMobile ? pinnedOffset * 0.8 : pinnedOffset}px, 0) scale(${1 + heroScrollProgress * 0.01})`,
                            transition: 'transform 0.1s linear',
                        }"
                    >
                        <!-- Logo Image (Original Size) -->
                        <div class="mb-8">
                            <img
                                src="/amaryllis_logo.png"
                                alt="Amaryllis Floral Design"
                                class="mx-auto w-32 md:w-auto"
                                width="160"
                                height="60"
                                decoding="async"
                            />
                        </div>

                        <!-- Buttons Container -->
                        <div
                            class="animate-fade-in-up mb-2 flex flex-col items-center justify-center gap-6 delay-500 sm:flex-row"
                        >
                            <Link :href="route('contact.create')">
                                <PrimaryButton>Trimite o cerere</PrimaryButton>
                            </Link>
                            <Link
                                :href="route('bouquets')"
                                class="border-b-2 border-brand-ruby/30 pb-2 text-xs font-bold tracking-[0.3em] text-brand-ruby uppercase drop-shadow-md transition-all hover:border-brand-ruby hover:tracking-[0.35em] hover:text-brand-gold md:text-sm"
                            >
                                Vezi colecția
                            </Link>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Philosophy Section: Asymmetrical Editorial -->
            <section class="mx-auto max-w-7xl px-4 sm:px-6">
                <div
                    class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12"
                >
                    <div class="group relative lg:col-span-7">
                        <div
                            class="animate-reveal aspect-[4/5] overflow-hidden bg-brand-sage/20 shadow-2xl delay-300"
                        >
                            <img
                                src="https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&q=80&w=1200"
                                alt="Philosophy"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover grayscale-[0.3]"
                            />
                        </div>
                        <!-- Overlapping Text -->
                        <div
                            class="animate-fade-in-up absolute -right-4 -bottom-8 max-w-[280px] bg-white p-6 shadow-xl delay-700 md:max-w-md lg:-right-16 lg:-bottom-12 lg:p-12"
                        >
                            <h2
                                class="font-serif text-2xl leading-tight text-brand-charcoal md:text-5xl"
                            >
                                Transformam spatii in
                                <span
                                    class="font-script text-3xl font-normal tracking-normal text-brand-gold lowercase italic md:text-4xl"
                                    >amintiri.</span
                                >.
                            </h2>
                        </div>
                    </div>
                    <div class="space-y-6 pt-12 lg:col-span-5 lg:pt-0 lg:pl-12">
                        <p
                            class="text-base leading-relaxed font-semibold text-brand-charcoal/85 italic md:text-lg"
                        >
                            „Credem că florile sunt mai mult decât simple
                            decorațiuni ele sunt un mesager al emoțiilor, o
                            modalitate de a surprinde frumusețea trecătoare a
                            unui moment și de a o păstra aproape de inimă pentru
                            totdeauna.”
                        </p>
                    </div>
                </div>
            </section>

            <!-- Final CTA: Bold Editorial -->
            <section class="my-8 space-y-8 text-center md:my-12 md:space-y-10">
                <div class="mt-20 space-y-4 px-0 md:mt-10 md:space-y-6">
                    <h2
                        class="font-serif text-4xl leading-none tracking-tighter text-brand-charcoal md:text-[10rem]"
                    >
                        Ești gata să
                        <span
                            class="font-script text-5xl font-normal tracking-normal text-brand-ruby italic md:text-[12rem]"
                            >înflorești?</span
                        >
                    </h2>
                </div>
                <div
                    class="flex flex-col items-center justify-center gap-6 md:flex-row md:gap-8"
                >
                    <Link :href="route('contact.create')">
                        <PrimaryButton>Trimite o cerere</PrimaryButton>
                    </Link>
                    <Link
                        :href="route('gallery')"
                        class="border-b-2 border-brand-ruby/20 pb-2 text-xs font-bold tracking-[0.25em] text-brand-charcoal/80 uppercase transition-all hover:border-brand-ruby hover:tracking-[0.3em] hover:text-brand-gold md:text-sm"
                    >
                        Vezi portofoliul
                    </Link>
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
