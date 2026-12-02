const formsBlocks = document.querySelectorAll('.wp-block-leads-leads-form');

formsBlocks.forEach((block) => {
    block.querySelector('.leads-form').addEventListener('submit', async (e) => {
        e.preventDefault();

        const button = block.querySelector('button');
        const messageEl = block.querySelector('.leads-form__message');

        try {
            button.disabled = true;
            const response = await fetch(block.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': block.dataset.nonce,
                },
                body: JSON.stringify({
                    name: block.querySelector('.name').value,
                    email: block.querySelector('.email').value,
                }),
            });
            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                messageEl.textContent = 'Спасибо!';
                block.querySelector('.leads-form').reset();
            } else {
                messageEl.textContent = data.message || 'Произошла ошибка. Пожалуйста, попробуйте еще раз.';
                button.disabled = false;
            }
        } catch (error) {
            console.error(error);
            messageEl.textContent = 'Произошла ошибка. Пожалуйста, попробуйте еще раз.';
            button.disabled = false;
        }
    });
});
