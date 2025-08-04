$(document).ready(function() {
    // Show the popup banner on page load
    $('#popup-banner').fadeIn();

    // Close the popup when the close button is clicked
    $('#popup-close').click(function() {
        $('#popup-banner').fadeOut();
    });

    $('#show-menu').click(function() {
        $('#navigation').toggle();
    });
});