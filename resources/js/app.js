import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

window.Alpine = Alpine;
window.gsap = gsap;

document.addEventListener('alpine:init', () => {
    Alpine.data('imagePicker', () => ({
        files: [],

        preview(event) {
            this.files.forEach((file) => URL.revokeObjectURL(file.url));
            this.files = Array.from(event.target.files || []).map((file) => ({
                name: file.name,
                url: URL.createObjectURL(file),
            }));
        },
    }));

    Alpine.data('openingHours', () => ({
        isOpen: false,
        currentTime: '',

        init() {
            this.updateStatus();
            window.setInterval(() => this.updateStatus(), 60_000);
        },

        updateStatus() {
            const now = new Date();
            const day = now.getDay();
            const minutes = now.getHours() * 60 + now.getMinutes();
            const schedule = {
                0: [10 * 60, 15 * 60],
                1: [9 * 60 + 30, 19 * 60 + 30],
                2: [9 * 60 + 30, 19 * 60 + 30],
                3: [9 * 60 + 30, 19 * 60 + 30],
                4: [9 * 60 + 30, 19 * 60 + 30],
                5: [9 * 60 + 30, 19 * 60 + 30],
                6: [10 * 60, 17 * 60],
            };

            const [opens, closes] = schedule[day];

            this.isOpen = minutes >= opens && minutes < closes;
            this.currentTime = new Intl.DateTimeFormat('es-MX', {
                hour: 'numeric',
                minute: '2-digit',
            }).format(now);
        },
    }));

    Alpine.data('locationSection', () => ({
        businessLocation: {
            name: 'Ópticas Ari',
            address: 'Kanasín, Yucatán',
            lat: 20.938729,
            lng: -89.563298,
            phone: '999 902 2780',
            whatsapp: '9999022780',
            email: 'opticasari11@gmail.com',
        },
        isOpen: false,
        currentTime: '',
        mapReady: false,

        get googleMapsUrl() {
            return `https://www.google.com/maps/dir/?api=1&destination=${this.businessLocation.lat},${this.businessLocation.lng}`;
        },

        get whatsappUrl() {
            return `https://wa.me/52${this.businessLocation.whatsapp}?text=${encodeURIComponent('Hola, quiero agendar una cita en Ópticas Ari.')}`;
        },

        init() {
            this.updateStatus();
            window.setInterval(() => this.updateStatus(), 60_000);
            this.$nextTick(() => this.initMap());
        },

        updateStatus() {
            const meridaDate = new Date(new Date().toLocaleString('en-US', { timeZone: 'America/Merida' }));
            const day = meridaDate.getDay();
            const minutes = meridaDate.getHours() * 60 + meridaDate.getMinutes();
            const schedule = {
                0: [10 * 60, 15 * 60],
                1: [9 * 60 + 30, 19 * 60 + 30],
                2: [9 * 60 + 30, 19 * 60 + 30],
                3: [9 * 60 + 30, 19 * 60 + 30],
                4: [9 * 60 + 30, 19 * 60 + 30],
                5: [9 * 60 + 30, 19 * 60 + 30],
                6: [10 * 60, 17 * 60],
            };

            const [opens, closes] = schedule[day];
            this.isOpen = minutes >= opens && minutes < closes;
            this.currentTime = new Intl.DateTimeFormat('es-MX', {
                hour: 'numeric',
                minute: '2-digit',
                timeZone: 'America/Merida',
            }).format(new Date());
        },

        async initMap() {
            if (this.mapReady || !this.$refs.map) {
                return;
            }

            await this.loadLeaflet();

            const leaflet = window.L;
            const coordinates = [this.businessLocation.lat, this.businessLocation.lng];
            const map = leaflet.map(this.$refs.map, {
                center: coordinates,
                zoom: 17,
                scrollWheelZoom: false,
                zoomControl: false,
            });

            leaflet.control.zoom({ position: 'bottomright' }).addTo(map);
            leaflet
                .tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
                    maxZoom: 20,
                })
                .addTo(map);

            const icon = leaflet.divIcon({
                className: '',
                html: '<span class="block size-7 rounded-full border-[5px] border-white bg-[#c21863] shadow-[0_14px_30px_rgba(194,24,99,0.34)] ring-4 ring-[#c21863]/20"><span class="m-auto mt-[5px] block size-2 rounded-full bg-white"></span></span>',
                iconSize: [28, 28],
                iconAnchor: [14, 14],
            });

            leaflet
                .marker(coordinates, { icon })
                .addTo(map)
                .bindPopup(`
                    <strong>Ópticas Ari</strong><br>
                    Kanasín, Yucatán<br>
                    <a href="${this.googleMapsUrl}" target="_blank" rel="noopener noreferrer">Ver en Google Maps</a>
                `);

            window.setTimeout(() => map.invalidateSize(), 100);
            this.mapReady = true;
        },

        loadLeaflet() {
            if (window.L) {
                return Promise.resolve();
            }

            if (!document.querySelector('link[data-leaflet]')) {
                const stylesheet = document.createElement('link');
                stylesheet.rel = 'stylesheet';
                stylesheet.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                stylesheet.dataset.leaflet = 'true';
                document.head.appendChild(stylesheet);
            }

            return new Promise((resolve, reject) => {
                const existingScript = document.querySelector('script[data-leaflet]');

                if (existingScript) {
                    existingScript.addEventListener('load', resolve, { once: true });
                    existingScript.addEventListener('error', reject, { once: true });
                    return;
                }

                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.defer = true;
                script.dataset.leaflet = 'true';
                script.addEventListener('load', resolve, { once: true });
                script.addEventListener('error', reject, { once: true });
                document.head.appendChild(script);
            });
        },
    }));

    Alpine.data('catalogGallery', (config) => ({
        endpoint: config.endpoint,
        generalWhatsappUrl: config.generalWhatsappUrl,
        categories: [],
        products: [],
        activeCategory: '',
        currentPage: 1,
        lastPage: 1,
        loading: true,
        loadingMore: false,
        error: false,
        selectedProduct: null,
        selectedImage: null,

        get hasProducts() {
            return this.products.length > 0;
        },

        get canLoadMore() {
            return this.currentPage < this.lastPage && !this.loading && !this.loadingMore;
        },

        init() {
            this.fetchProducts();
        },

        async fetchProducts(page = 1, append = false) {
            this.error = false;
            this.loading = !append;
            this.loadingMore = append;

            const url = new URL(this.endpoint, window.location.origin);
            url.searchParams.set('per_page', '8');
            url.searchParams.set('page', page.toString());

            if (this.activeCategory) {
                url.searchParams.set('category', this.activeCategory);
            }

            try {
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error('No pudimos cargar el catálogo.');
                }

                const payload = await response.json();
                this.categories = payload.categories || [];
                this.products = append ? [...this.products, ...(payload.data || [])] : payload.data || [];
                this.currentPage = payload.meta?.current_page || page;
                this.lastPage = payload.meta?.last_page || 1;
                this.animateCards();
            } catch (error) {
                this.error = true;
                if (!append) {
                    this.products = [];
                }
            } finally {
                this.loading = false;
                this.loadingMore = false;
            }
        },

        setCategory(slug) {
            if (this.activeCategory === slug) {
                return;
            }

            this.activeCategory = slug;
            this.fetchProducts(1, false);
        },

        loadMore() {
            if (this.canLoadMore) {
                this.fetchProducts(this.currentPage + 1, true);
            }
        },

        openProduct(product) {
            this.selectedProduct = product;
            this.selectedImage = product.main_image;
            document.documentElement.classList.add('overflow-hidden');
        },

        closeProduct() {
            this.selectedProduct = null;
            this.selectedImage = null;
            document.documentElement.classList.remove('overflow-hidden');
        },

        animateCards() {
            this.$nextTick(() => {
                if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }

                window.gsap.fromTo(
                    this.$root.querySelectorAll('.catalog-product-card'),
                    { y: 18, autoAlpha: 0 },
                    { y: 0, autoAlpha: 1, duration: 0.55, stagger: 0.05, ease: 'power3.out' },
                );
            });
        },
    }));
});

Alpine.start();

window.addEventListener('load', () => {
    gsap.registerPlugin(ScrollTrigger);

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        gsap.set('.hero-kicker, .hero-title span, .hero-copy, .hero-actions, .hero-badges, .hero-image-wrap, .reveal-title, .reveal-copy, .reveal-card', {
            clearProps: 'all',
        });

        return;
    }

    const heroTimeline = gsap.timeline({ defaults: { ease: 'power3.out' } });

    heroTimeline
        .from('.hero-kicker', { y: 18, autoAlpha: 0, duration: 0.7 })
        .from('.hero-title span', { y: 48, autoAlpha: 0, duration: 0.86, stagger: 0.13 }, '-=0.25')
        .from('.hero-copy', { y: 22, autoAlpha: 0, duration: 0.72 }, '-=0.32')
        .from('.hero-actions', { y: 18, autoAlpha: 0, duration: 0.68 }, '-=0.34')
        .from('.hero-badges span', { y: 16, autoAlpha: 0, duration: 0.55, stagger: 0.06 }, '-=0.28')
        .from('.hero-image-wrap', { scale: 0.96, autoAlpha: 0, duration: 1.15 }, '-=1.05');

    gsap.to('.butterfly-float', {
        y: (index) => [-18, 14, -10][index] || 10,
        x: (index) => [10, -12, 8][index] || 8,
        rotate: (index) => [7, -8, 5][index] || 5,
        duration: 7,
        ease: 'sine.inOut',
        repeat: -1,
        yoyo: true,
        stagger: 0.5,
    });

    gsap.to('.light-sweep', {
        xPercent: 42,
        duration: 5.8,
        ease: 'sine.inOut',
        repeat: -1,
        yoyo: true,
    });

    gsap.to('.lens-reflection', {
        x: '150%',
        duration: 4.8,
        ease: 'sine.inOut',
        repeat: -1,
        repeatDelay: 1.4,
    });

    gsap.to('.promo-shine', {
        x: '120%',
        duration: 3.8,
        ease: 'sine.inOut',
        repeat: -1,
        repeatDelay: 2,
    });

    gsap.utils.toArray('.reveal-title, .reveal-copy').forEach((element) => {
        gsap.from(element, {
            y: 28,
            autoAlpha: 0,
            duration: 0.82,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 84%',
            },
        });
    });

    gsap.utils.toArray('.reveal-card').forEach((card) => {
        gsap.from(card, {
            y: 34,
            autoAlpha: 0,
            duration: 0.78,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: card,
                start: 'top 88%',
            },
        });
    });

    gsap.to('.hero-image', {
        yPercent: 5,
        ease: 'none',
        scrollTrigger: {
            trigger: '.hero-stage',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
        },
    });
});
