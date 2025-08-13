// Importation de Bootstrap (CSS et JavaScript)
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import '../styles/custom.scss';
import '../styles/base.scss';
import '@fortawesome/fontawesome-free/css/all.min.css';
import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({
    once: false,
});

window.addEventListener('scroll', () => {
    AOS.refresh();
});



// Importation de Stimulus et de son application
import { Application } from 'stimulus';
import { definitionsFromContext } from 'stimulus/webpack-helpers';

// Importation des contrôleurs Stimulus
const application = Application.start();

// Chargement des contrôleurs Stimulus depuis le répertoire 'controllers'
const context = require.context('../controllers', true, /.js$/);
application.load(definitionsFromContext(context));

