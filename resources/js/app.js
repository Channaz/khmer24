import "./bootstrap";
import { createApp } from "vue";
import router, { injectStore } from "./router/index";
import Layout from "./layout/main.vue";
import store from "./store";
import App from "./pages/App.vue";
import i18n from "./i18n";

// CSS imports
import "bootstrap/dist/css/bootstrap.min.css";
import "admin-lte/dist/css/adminlte.min.css";
import "@fortawesome/fontawesome-free/css/all.min.css";

// JavaScript imports
import "jquery";
import "bootstrap/dist/js/bootstrap.bundle.min.js";
import "admin-lte/dist/js/adminlte.min.js";

// Global utilities
import axios from "axios";
import Swal from "sweetalert2";

// Configure axios defaults
axios.defaults.withCredentials = true;
axios.defaults.timeout = 10000;

// Global error handler for axios
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Handle unauthorized access
            store.dispatch("auth/logout");
        }
        return Promise.reject(error);
    }
);

// Make utilities globally available
window.axios = axios;
window.Swal = Swal;

const app = createApp(App);

// Inject store into router
injectStore(store);

app.component("admin-layout", Layout);
//<admin-layout></admin-layout>

app.use(store);
app.use(router);
app.use(i18n);

app.mount("#app");
