const Encore = require('@symfony/webpack-encore');

Encore
    // Définir le répertoire de sortie pour le build
    .setOutputPath('public/build/')
    .setPublicPath('/build')

    // Ajoute l'entrée JavaScript (fichier app.js)
    .addEntry('app', './assets/js/app.js')
    .addEntry('search-recipe', './assets/js/search.js')
    .addEntry('show-recipe', './assets/js/show.js')
    .addEntry('form-recipe', './assets/js/form.js')
    .addEntry('select2', './assets/js/select2.js')
    .addEntry('modal', './assets/js/modal.js')
    .addEntry('register', './assets/js/register.js')
    .addEntry('cropper', './assets/js/cropper.js')

    // Ajouter un fichier CSS principal
    .addStyleEntry('custom', './assets/styles/custom.scss')
    .addStyleEntry('base',   './assets/styles/base.scss')
    .addStyleEntry('form',   './assets/styles/form.scss')
    .addStyleEntry('index-recipe',   './assets/styles/index.scss')
    .addStyleEntry('show',   './assets/styles/show.scss')
    .addStyleEntry('login',   './assets/styles/login.scss')
    .addStyleEntry('select2-asset',   './assets/styles/select2.scss')
    .addStyleEntry('homepage',   './assets/styles/homepage.scss')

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
