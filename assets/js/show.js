import $ from 'jquery';

import { showToast } from './modal.js';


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

        const $buttonCopyLink = $(this).closest('.recipePublic').next('.copyLink');
        console.log($buttonCopyLink);

        $.ajax({
            url: url_recipe_isPublic,
            type: 'GET',
            success: function (response) {
                $switchRecipe.prop('checked') ? $labelRecipe.text('Publique') : $labelRecipe.text('Privée');
                $buttonCopyLink.toggleClass('d-none');
            },
            error: function (xhr){
                alert("Erreur lors du changement du statut.");
            }
        })

    });

    function toggleButtonOnInput(inputSelector, buttonSelector){
        $(document).on('input', inputSelector, function () {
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
        $(this).prop('disabled', true);
    });

    /*******
     AJOUTER RECIPE COMMENT
     */
    $('.addCommentContent').on('click', function (){
        const textArea = $(this).closest('.newComment').find('#commentContent');

        addNoteOrCommentRecipe(textArea, url_recipe_comment, 'Comments');
        $(this).prop('disabled', true);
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
                <div class="mb-4 recipeNote-container">
                    <p class="mb-2">${content}</p>
                    <p class="fw-bold mb-1 d-flex justify-content-between">
                        ${formattedDateTime}
                        <button class="btn deleteNote" data-note-id="${response['noteId']}">
                            <i class="fa-solid fa-trash"></i>
                       </button>
                    </p>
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
    $(document).on('click', '.deleteNote', function (){

        const noteId = $(this).data('note-id');
        const trash = $(this)

        openConfirmModal("Voulez vous vraiment supprimer cette note ?", () => {
            $.ajax({
                url: url_recipe_delete_note,
                type: 'DELETE',
                data: { id : noteId},
                success: function () {
                    const noteToRemove = trash.closest('.recipeNote-container');
                    console.log(noteToRemove);
                    noteToRemove.remove();
                },
                error: function (){
                    alert("Erreur lors du changement du statut.");
                }
            });
        });
    });

    /*******
     COPY LINK RECIPE
     */
    $(document).on('click', '.copyLink', function (){
        navigator.clipboard.writeText(recipeUrl).then(() => {
            showToast("Lien copié dans le presse-papier !", 'bg-success');
        });
    });
});