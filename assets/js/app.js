import 'bootstrap/dist/css/bootstrap.min.css';
import '../styles/custom.scss';
import '../styles/base.scss';
import '@fortawesome/fontawesome-free/css/all.min.css';
import AOS from 'aos';
import 'aos/dist/aos.css';


import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

AOS.init({once: false});

window.addEventListener('scroll', () => {
    AOS.refresh();
});

document.addEventListener("DOMContentLoaded", function () {
    const sideMenu = document.getElementById("sideMenu");
    const openBtn = document.getElementById("openMenu");
    const closeBtn = document.getElementById("closeMenu");

    openBtn.addEventListener("click", () => sideMenu.classList.add("active"));
    closeBtn.addEventListener("click", () => sideMenu.classList.remove("active"));
});

