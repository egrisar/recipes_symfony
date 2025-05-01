const Encore = require('@symfony/webpack-encore');

Encore
    // Définir le répertoire de sortie pour le build
    .setOutputPath('public/build/')
    .setPublicPath('/build')

    // Ajoute l'entrée JavaScript (fichier app.js)
    .addEntry('app', './assets/js/app.js')

    // Ajouter un fichier CSS principal
    .addStyleEntry('custom', './assets/styles/custom.scss')
    .addStyleEntry('base',   './assets/styles/base.scss')
    .addStyleEntry('form-recipe',   './assets/styles/form.scss')
    .addStyleEntry('index-recipe',   './assets/styles/index.scss')

    // Activer le support des fichiers CSS et SCSS
    .enableSassLoader()
    .enablePostCssLoader()

    .enableSingleRuntimeChunk()


    // Support pour les fichiers JS
    .enableReactPreset()


    // Autres configurations...

    .copyFiles({
        from: './assets/images',
        to: 'images/[path][name].[hash:8].[ext]',
    })
;

module.exports = Encore.getWebpackConfig();
