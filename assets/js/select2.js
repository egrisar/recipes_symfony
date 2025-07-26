import $ from "jquery";
import 'select2';


$(document).ready(function () {
    $('.S2Simple').select2({
        minimumResultsForSearch: Infinity
    });
});
