$(document).ready(function() {
    var searchUrl = $('script[src$="top_user_search.js"]').attr('data-search-url');

    $('#search_data').autocomplete({
        source: searchUrl,
        minLength: 1,
        select: function(event, ui) {
            $('#search_data').val(ui.item.value);
        }
    }).data('ui-autocomplete')._renderItem = function(ul, item) {
        return $("<li class='ui-autocomplete-row'></li>")
            .data("item.autocomplete", item)
            .append(item.label)
            .appendTo(ul);
    };
});
