/**
=========================================================
* Vue Soft UI Dashboard - v3.0.0
=========================================================

* Product Page: https://creative-tim.com/product/vue-soft-ui-dashboard-laravel
* Copyright 2022 Creative Tim (https://www.creative-tim.com)

Coded by www.creative-tim.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
*/

import { createApp } from "vue";
import App from "./App.vue";
import store from "./store";
import router from "./router";
import "./assets/css/nucleo-icons.css";
import "./assets/css/nucleo-svg.css";
import SoftUIDashboard from "./soft-ui-dashboard";

import VueTippy from 'vue-tippy'
import 'tippy.js/dist/tippy.css';

import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faEdit, faTrash } from '@fortawesome/free-solid-svg-icons';

import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css'

import formatDate from './directives/formatDate';

import axios from "axios";

// Configuração base do Axios
axios.defaults.withCredentials = true;
axios.defaults.baseURL = process.env.VUE_APP_API_BASE_URL;

// Interceptor para obter o CSRF Cookie antes de requisições
axios.interceptors.request.use(async (config) => {
    // Verifica se o cookie CSRF já existe
    const xsrfCookie = document.cookie.split("; ").find((row) => row.startsWith("XSRF-TOKEN"));
    if (!xsrfCookie) {
        await axios.get('/sanctum/csrf-cookie'); // Chama a rota de CSRF
    }
    return config;
});

export default axios;

library.add(faEdit, faTrash);

const appInstance = createApp(App);
appInstance.use(store);
appInstance.use(router);
appInstance.use(SoftUIDashboard);

appInstance.use(ElementPlus);

appInstance.directive('format-date', formatDate);

appInstance.mount("#app");

// Use Tippy plugin
appInstance.use(VueTippy);
  
// Register FontAwesomeIcon globally
appInstance.component('FontAwesomeIcon', FontAwesomeIcon);