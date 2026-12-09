document.querySelector('[data-login-form]')
    ?.addEventListener('submit', function () {
        const button = this.querySelector('button[type="submit"]');

        button.disabled = true;
        button.textContent = 'Входим…';
    });

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
