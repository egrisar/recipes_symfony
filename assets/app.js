// Importation de Bootstrap (CSS et JavaScript)
import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css'; 
import './styles/global.css';
import './styles/custom.scss';
import './styles/base.scss';



// Importation de Stimulus et de son application
import { Application } from 'stimulus';
import { definitionsFromContext } from 'stimulus/webpack-helpers';

// Importation des contrôleurs Stimulus
const application = Application.start();

// Chargement des contrôleurs Stimulus depuis le répertoire 'controllers'
const context = require.context('./controllers', true, /.js$/);
application.load(definitionsFromContext(context));

// Ajout de ton propre code JavaScript ici, si nécessaire
console.log('Hello, Symfony with Stimulus and Bootstrap!');
