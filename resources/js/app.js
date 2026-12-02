import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    // Sidebar mobile
    const shell = document.querySelector('.app-shell');
    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => shell?.classList.toggle('sidebar-open'));
    });
    document.querySelector('.sidebar-backdrop')?.addEventListener('click', () => {
        shell?.classList.remove('sidebar-open');
    });

    // Konfirmasi hapus
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });


    // Form laporan: tampilkan input sesuai periode
    const periodSelect = document.querySelector('[data-report-period]');

    if (periodSelect) {
        const toggle = () => {
            document.querySelectorAll('[data-period-field]').forEach((field) => {
                const periods = field.dataset.periodField.split(' ');
                field.classList.toggle('d-none', !periods.includes(periodSelect.value));
            });
        };

        periodSelect.addEventListener('change', toggle);
        toggle();
    }
});
