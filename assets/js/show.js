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

    function toggleButtonOnInput(inputSelector, buttonSelector){
        $(inputSelector).on('input', function (){
            const content = $(this).val().trim();
            $(buttonSelector).prop('disabled', content === '');
        })
    }
    toggleButtonOnInput('#noteContent', '.addNoteContent');
    toggleButtonOnInput('#commentContent', '.addCommentContent');


    /*******
     AJOUTER RECIPE NOTE
     */
    $('.addNoteContent').on('click', function (){
       const textArea = $(this).closest('.newNote').find('#noteContent');

        addNoteOrCommentRecipe(textArea, url_recipe_note, 'Notes');
    });

    /*******
     AJOUTER RECIPE COMMENT
     */
    $('.addCommentContent').on('click', function (){
        const textArea = $(this).closest('.newComment').find('#commentContent');

        addNoteOrCommentRecipe(textArea, url_recipe_comment, 'Comments');
    });

    function addNoteOrCommentRecipe(textArea, url, type){
        const content = textArea.val();
        const container = '#recipe' + type + '-container';

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                content: content
            },
            success: function (response) {
                const today = new Date();
                const formattedDateTime = today.toLocaleString('fr-FR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                });

                const Html = `
                <div class="mb-4">
                    <p class="mb-2">${content}</p>
                    <p class="fw-bold mb-1">${formattedDateTime}</p>
                    <div class="mb-1 mt-2 border border-primary opacity-25 rounded"></div>
                </div>
            `;

                $(container).prepend(Html);
                textArea.val('');
            },
            error: function (xhr) {
                alert("Erreur lors de la création" + xhr);
            }
        })
    }

    /*******
     DELETE RECIPE NOTE
     */
    $('.deleteNote').on('click', function(){
        const noteId = $(this).data('note-id');

        openConfirmModal("Voulez vous vraimment supprimer cette note ?", () => {
            $.ajax({
                url: url_recipe_isPublic,
                type: 'GET',
                success: function (response) {

                },
                error: function (xhr){
                    alert("Erreur lors du changement du statut.");
                }
            })
        })

    })
});