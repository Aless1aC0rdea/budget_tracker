/*
 * Budget Tracker – scripturi comune.
 * Spec 3.5: lista „Categorie” din formularul de tranzacție conține doar categoriile tipului ales.
 * (Serverul verifică oricum potrivirea dintre tip și categorie, chiar dacă JavaScript e oprit.)
 */
document.addEventListener('DOMContentLoaded', function () {
    var select = document.querySelector('select[data-filter-by-type]');
    if (!select) return;

    var radios = document.querySelectorAll('input[name="type"]');

    function filterCategories(resetSelection) {
        var checked = document.querySelector('input[name="type"]:checked');
        var type = checked ? checked.value : null;
        Array.prototype.forEach.call(select.options, function (option) {
            if (!option.dataset.type) return; // opțiunea „Alegeți categoria”
            var visible = type === null || option.dataset.type === type;
            option.hidden = !visible;
            option.disabled = !visible;
        });
        var current = select.options[select.selectedIndex];
        if (resetSelection && current && current.disabled) {
            select.value = '';
        }
    }

    Array.prototype.forEach.call(radios, function (radio) {
        radio.addEventListener('change', function () { filterCategories(true); });
    });
    filterCategories(false);
});
