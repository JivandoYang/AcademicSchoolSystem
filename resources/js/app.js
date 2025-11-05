import './bootstrap';
import '../css/app.css'
import { createApp, h } from 'vue'
import { createInertiaApp, Head, Link } from '@inertiajs/vue3'
import Breadcrumbs from './Components/Breadcrumbs.vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
import Vue3Toastify from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
import "/node_modules/flag-icons/css/flag-icons.min.css";
import SistemAkademikLayout from './Layout/SistemAkademikLayout.vue';
import DeleteButton from './Components/DeleteButton.vue';
import DetailButton from './Components/DetailButton.vue';
import Pagination from './Components/Pagination.vue'
import { Icon } from "@iconify/vue";

createInertiaApp({
    title: (title) => `${title}`,
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
        let page = pages[`./Pages/${name}.vue`]
        page.default.layout = page.default.layout || SistemAkademikLayout
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(Vue3Toastify, {
                autoClose: 3000,
                position: "top-right",
                transition: "slide",
                hideProgressBar: true,
                closeButton: false,
            })
            .component('Head', Head)
            .component('Icon', Icon)
            .component('Link', Link)
            .component('Breadcrumbs', Breadcrumbs)
            .component('DetailButton', DetailButton)
            .component('DeleteButton', DeleteButton)
            .component('Pagination', Pagination)
            .mount(el)
    },
})