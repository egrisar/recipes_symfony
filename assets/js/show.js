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

    });

    $('#noteContent').on('input', function (){
        const noteContent = $(this).val().trim();
        $('.addNoteContent').prop('disabled', noteContent === '');
    })


    /*******
     AJOUTER RECIPE NOTE
     */
    $('.addNoteContent').on('click', function (){
       const textArea = $(this).closest('.newNote').find('#noteContent');
       const noteContent = textArea.val();

       $.ajax({
           url: url_recipe_note,
           type: 'POST',
           data: {
               content: noteContent
           },
           success: function (response) {
               // Crée l’élément HTML de la note
               const today = new Date();
               const formattedDateTime = today.toLocaleString('fr-FR', {
                   day: '2-digit',
                   month: '2-digit',
                   year: 'numeric',
                   hour: '2-digit',
                   minute: '2-digit',
                   hour12: false
               });

               const noteHtml = `
                <div class="mb-4">
                    <p class="mb-2">${noteContent}</p>
                    <p class="fw-bold mb-1">${formattedDateTime}</p>
                    <div class="mb-1 mt-2 border border-primary opacity-25 rounded"></div>
                </div>
            `;

               $('#recipeNotes-container').prepend(noteHtml);
               textArea.val('');
           },
           error: function (xhr) {
               alert("Erreur lors de la création de la note" + xhr);
           }
       })
    });
});