import $ from 'jquery';

$(document).ready(function () {
    $('.btnFavoris').on('click', function () {
        const button = $(this);
        const icon = button.find('i');

        $.ajax({
            url: url_recipe_favoris,
            type: 'GET',
            success: function(response) {
                icon.toggleClass('fa-solid text-primary fa-regular');
            },
            error: function (xhr) {
                alert("Erreur lors de la mise à jour du favori.");
            }
        });
    });
    $('.recipePublic .form-check-input').on('click', function () {
        const $switchRecipe = $(this);
        const $labelRecipe = $(this).siblings('.form-check-label');


        $.ajax({
            url: url_recipe_isPublic,
            type: 'GET',
            success: function (response) {
                $switchRecipe.prop('checked') ? $labelRecipe.text('Publique') : $labelRecipe.text('Privée');
            },
            error: function (xhr){
                alert("Erreur lors du changement du statut.");
            }
        })

    })
});