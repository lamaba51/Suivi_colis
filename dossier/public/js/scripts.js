window.addEventListener('DOMContentLoaded', function() {
    const toggle = document.body.querySelector('#sidebarToggle');
    if (toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
        });
    }
});