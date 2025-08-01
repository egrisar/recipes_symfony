

import $ from 'jquery';
$(document).ready(function () {
    /*******
     AJOUTER RECIPE INGREDIENT
     */
    $('.addRecipeIngredient').on('click', function(){
        const container = document.getElementById('recipeIngredients-container');
        let index = container.querySelectorAll('.col-6').length;
        const prototype = container.dataset.prototype;
        const newRecipeIngredient = prototype.replace(/__name__/g, index);

        const div = document.createElement('div');
        div.innerHTML = newRecipeIngredient;

        container.appendChild(div.firstElementChild);
        index++;

        $(container).find('select').last().select2();
        updateIngredientSelectOption();
    });

    /*******
     AJOUTER RECIPE PERSONAL INGREDIENT
     */
    $('.addRecipePersonalIngredient').on('click', function(){
        const container = document.getElementById('recipePersonalIngredients-container');
        let index = container.querySelectorAll('.col-6').length;
        const prototype = container.dataset.prototype;
        const newRecipePersonalIngredient = prototype.replace(/__name__/g, index);

        const div = document.createElement('div');
        div.innerHTML = newRecipePersonalIngredient;

        container.appendChild(div.firstElementChild);
        index++;

        $(container).find('select').last().select2();
    });

    /*******
     AJOUTER RECIPE STEP
     */
    $('.addRecipeStep').on('click', function(){
        const container = document.getElementById('recipeSteps-container');
        let index = container.querySelectorAll('.text-primary').length;
        const prototype = container.dataset.prototype;
        const newStep = prototype.replace(/__name__/g, index+1);

        const div = document.createElement('div');
        div.innerHTML = newStep;

        container.appendChild(div.firstElementChild);
        index++;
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