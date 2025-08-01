import '@fortawesome/fontawesome-free/css/all.css';
import '/public/assets/plugins/custom/datatables/datatables.bundle.css';
import '/public/assets/plugins/global/plugins.bundle.css';
import 'bootstrap/dist/css/bootstrap.min.css';
import '/public/css/plugins.css';
import '/public/css/style.bundle.css';
import '../css/app.css';
import '../css/style.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'animate.css';
import WOW from 'wow.js';
import Toast from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import { createHead } from '@vueuse/head';
import { createInertiaApp, Link, router} from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import $ from 'jquery';
import moment from 'moment';
window.$ = $; // Make jQuery globally available
window.jQuery = $; // ← add this line
window.moment = moment; // Make Moment.js globally available

import DataTablesLib from 'datatables.net';
import DataTable from 'datatables.net-vue3';

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

DataTable.use(DataTablesLib);

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const wow = new WOW({
    boxClass: 'wow',
    animateClass: 'animated',
    offset: 0,
    mobile: true,
    live: true,
});
wow.init();
new WOW().init();

const toastOptions = {
    timeout: 3000,
    closeOnClick: true,
    pauseOnFocusLoss: true,
    pauseOnHover: true,
    draggable: true,
    draggablePercent: 0.6,
    showCloseButtonOnHover: true,
    hideProgressBar: false,
    closeButton: 'button',
    icon: true,
    transition: 'Vue-Toastification__bounce',
    maxToasts: 5,
    newestOnTop: true,
};
const head = createHead();

window.router = router;


let metronicScriptsLoaded = false;
let dataTableScriptsLoaded = false;

// Function to initialize Metronic scripts
function initMetronic() {
    console.log('Initializing Metronic...');
    const defaultThemeMode = 'light';
    let themeMode;
    if (document.documentElement) {
      if (document.documentElement.hasAttribute('data-bs-theme-mode')) {
        themeMode = document.documentElement.getAttribute('data-bs-theme-mode');
      } else {
        themeMode = localStorage.getItem('data-bs-theme') || defaultThemeMode;
      }
      if (themeMode === 'system') {
        themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }
      document.documentElement.setAttribute('data-bs-theme', themeMode);
    }
    return Promise.all([
      loadScript('/js/plugins.bundle.js'),
      loadScript('/js/scripts.bundle.js'),
    ])
      .then(() => {
        console.log('✅ Metronic scripts loaded successfully.');
        if (typeof KTComponents !== 'undefined' && KTComponents.init) {
          KTComponents.init();
          console.log('🎯 KTComponents initialized.');
        }
        if (typeof KTUtil !== 'undefined') {
          console.log('✅ KTUtil is available.');
        }
        metronicScriptsLoaded = true;
      })
      .catch((error) => {
        console.error('❌ Error loading Metronic scripts:', error);
      });
  }


// Function to initialize DataTable scripts
function initDataTables() {
    if (!dataTableScriptsLoaded) {
      console.log('Initializing DataTable scripts...');
      return loadStylesheet('/assets/plugins/custom/datatables/datatables.bundle.css')
        .then(() => loadScript('/assets/plugins/custom/datatables/datatables.bundle.js'))
        .then(() => loadScript('/assets/js/custom/apps/ecommerce/sales/listing.js'))
        .then(() => {
          console.log('✅ DataTable scripts loaded successfully.');
          dataTableScriptsLoaded = true; // Mark as loaded
        })
        .catch((error) => {
          console.error('❌ Error loading DataTable scripts:', error);
        });
    }
    return Promise.resolve(); // Already loaded
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.body.appendChild(script);
    });
}
function loadStylesheet(href) {
    return new Promise((resolve, reject) => {
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = href;
      link.onload = resolve;
      link.onerror = reject;
      document.head.appendChild(link);
    });
  }
createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.use(plugin);
        app.use(ZiggyVue);
        app.use(Toast, toastOptions);
        app.use(head);
        app.component('Link', Link);
        app.component('DataTable', DataTable);

        app.mount(el);

        if (!metronicScriptsLoaded) {
            initMetronic().then(() => {
                // Optionally, load DataTables only if current page needs them:
                if (document.querySelector('[data-kt-page-type]')) {
                initDataTables();
                }
            });
            }
        // Reinitialize Metronic components on Inertia navigation
        router.on('success', async () => {
            if (typeof KTComponents !== 'undefined' && KTComponents.init) {
                KTComponents.init();
                console.log('🎯 KTComponents reinitialized after Inertia navigation.');
            }

            // const pageType = document.querySelector('[data-kt-page-type]')?.getAttribute('data-kt-page-type');
            // if (pageType) {
            //     // Reinitialize DataTables on pages with datatable markup
            //     if (typeof $.fn.dataTable === 'undefined') {
            //         console.warn('$.fn.dataTable is undefined. Reloading DataTable scripts...');
            //         dataTableScriptsLoaded = false;
            //         await initDataTables();
            //       }
            //     if (typeof KTDataTableFactory !== 'undefined' && KTDataTableFactory.init) {
            //     KTDataTableFactory.init(pageType);
            //     console.log(`🎯 DataTable initialized for page type: ${pageType}`);
            //     }
            // }
        });
        window.addEventListener('popstate', () => {
            if (typeof KTComponents !== 'undefined' && KTComponents.init) {
              // Use a slight delay to ensure that the new page is rendered
              setTimeout(() => {
                KTComponents.init();
                console.log('🎯 KTComponents reinitialized on popstate (back/forward navigation).');
              }, 100);
            }
          });

    },
    progress: {
        color: '#4B5563',
    },
});
