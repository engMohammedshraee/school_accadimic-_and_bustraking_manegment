import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// Element Plus imports
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import { i18nVue } from 'laravel-vue-i18n'
import * as ElementPlusIconsVue from '@element-plus/icons-vue';

// Optional: Element Plus Arabic localization
import ar from 'element-plus/dist/locale/ar.mjs';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({ render: () => h(App, props) });

        // Use Inertia plugin
        vueApp.use(plugin);

        // Use Ziggy for routes
        vueApp.use(ZiggyVue);

        // Use Element Plus with Arabic locale
        vueApp.use(ElementPlus, {
            locale: ar, // Arabic localization
            size: 'default', // 'large' | 'default' | 'small'
            zIndex: 2000, // z-index for popups
        });
        vueApp.use(i18nVue, {
            locale: 'ar',
        });

        // Register all Element Plus icons globally
        for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
            vueApp.component(key, component);
        }

        // Optional: Register custom global components
        // vueApp.component('Sidebar', () => import('./Components/Sidebar.vue'));

        vueApp.mount(el);

        return vueApp;
    },
    progress: {
        color: '#4B5563',
    },
});
