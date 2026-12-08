document.querySelector('[data-login-form]')
    ?.addEventListener('submit', function () {
        const button = this.querySelector('button[type="submit"]');

        button.disabled = true;
        button.textContent = 'Входим…';
    });