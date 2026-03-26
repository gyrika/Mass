document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.product-tile').forEach(function (tile) {
        tile.addEventListener('click', function () {
            tile.classList.toggle('selected');
        });
    });
});
