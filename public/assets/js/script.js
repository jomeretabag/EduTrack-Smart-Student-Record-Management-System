document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.querySelector('[data-confirm]').getAttribute('data-confirm');
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('.alert').forEach(function (alert) {
        window.setTimeout(function () {
            if (window.bootstrap && alert.classList.contains('show')) {
                window.bootstrap.Alert.getOrCreateInstance(alert).close();
            }
        }, 5000);
    });
});
