require('./bootstrap');

import {createInertiaApp, Link} from '@inertiajs/vue3'
import DisableAutocomplete from 'vue-disable-autocomplete';
import SideBar from './Components/SideBar'
import {createApp, h} from 'vue'
import './mixins/Mixin'
import Success from "./Components/alerts/Success";
import Warning from "./Components/alerts/Warning";
import Error from "./Components/alerts/Error";
import ErrorModal from "./Components/modals/ErrorModal";
import Chartkick from 'vue-chartkick';
import Chart from 'chart.js/auto';
import 'chartjs-adapter-date-fns';
import Multiselect from '@vueform/multiselect'

createInertiaApp({
    resolve: name => require(`./Pages/${name}`),
    setup({el, App, props, plugin}) {
        createApp({render: () => h(App, props)})
            .use(plugin)
            .use(Chartkick.use(Chart))
            .use(DisableAutocomplete)
            .component('InertiaLink', Link)
            .component('success-alert', Success)
            .component('error-alert', Error)
            .component('error-modal', ErrorModal)
            .component('warning-alert', Warning)
            .component('multiselect', Multiselect)
            .mount(el)

        const sidebarElement = document.getElementById('sidebarmenu')
        if (sidebarElement) {
            createApp({})
                .use(plugin)
                .component('sidebar-menu', SideBar)
                .component('InertiaLink', Link)
                .mount(sidebarElement)
        }
    },
})
