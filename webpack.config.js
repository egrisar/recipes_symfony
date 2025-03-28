const Encore = require('@symfony/webpack-encore');

Encore
    // Définir le répertoire de sortie pour le build
    .setOutputPath('public/build/')
    .setPublicPath('/build')

    // Ajoute l'entrée JavaScript (fichier app.js)
    .addEntry('app', './assets/app.js')

    // Ajouter un fichier CSS principal
    .addStyleEntry('global', './assets/styles/global.css')
    .addStyleEntry('custom', './assets/styles/custom.scss')
    .addStyleEntry('base',   './assets/styles/base.scss')

    // Activer le support des fichiers CSS et SCSS
    .enableSassLoader()
    .enablePostCssLoader()

    .enableSingleRuntimeChunk()


    // Support pour les fichiers JS
    .enableReactPreset()


    // Autres configurations...
;

module.exports = Encore.getWebpackConfig();
