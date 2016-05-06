$(document).ready(function() {
    var countBlessing = $( ".blessing" ).length;
    $(".blessing").css({"width": "calc(80% / "+ countBlessing + ")"});
});