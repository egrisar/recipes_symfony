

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
});