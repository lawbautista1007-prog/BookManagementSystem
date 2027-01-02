// Auto-hide success alerts after a few seconds.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () { el.style.display = 'none'; }, 4000);
    });

    document.querySelectorAll('[data-delete-title]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            var title = button.getAttribute('data-delete-title');
            if (!window.confirm('Delete "' + title + '"?')) {
                event.preventDefault();
            }
        });
    });
});
