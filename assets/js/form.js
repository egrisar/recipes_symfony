

import $ from 'jquery';
$(document).ready(function () {

    function addNewElement(containerId, classForInex, haveSelect){
        const container = document.getElementById(containerId);
        let index = container.querySelectorAll(classForInex).length;
        const prototype = container.dataset.prototype;
        const newElement = prototype.replace(/__name__/g, index+1);

        const div = document.createElement('div');
        div.innerHTML = newElement;

        container.appendChild(div.firstElementChild);

        haveSelect &&  $(container).find('select').last().select2();
    }

    /*******
     AJOUTER RECIPE INGREDIENT
     */
    $('.addRecipeIngredient').on('click', function(){
        addNewElement('recipeIngredients-container', '.col-6', true);
    });

    /*******
     AJOUTER RECIPE PERSONAL INGREDIENT
     */
    $('.addRecipePersonalIngredient').on('click', function(){
        addNewElement('recipePersonalIngredients-container', '.col-6', true);
    });

    /*******
     AJOUTER RECIPE STEP
     */
    $('.addRecipeStep').on('click', function(){
        addNewElement('recipeSteps-container', '.text-primary', false);
    })

    /*******
     MAJ SELECT INGREDIENT
     */
    function updateIngredientSelectOption(){
        const selectedValues = [];

        $('.ingredient-select').each(function (){
            const val = $(this).val();
            if (val) selectedValues.push(val)
        });

        $('.ingredient-select').each(function (){
            const $select = $(this);
            const currentVal = $select.val();

            $select.find('option').each(function (){
                const $option = $(this);
                const optionVal = $option.val();

                if (
                    optionVal !== "" &&
                    optionVal !== currentVal &&
                    selectedValues.includes(optionVal)
                ) {
                    $option.prop('disabled', true);
                } else {
                    $option.prop('disabled', false);
                }
            });

            $select.trigger('change.select2');
        });
    }

    $('.ingredient-select').on('change', function (){
        updateIngredientSelectOption();
    });

    updateIngredientSelectOption();
});