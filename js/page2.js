function loadItems() {
    fetch('api/get_items.php')
    .then(res => res.json())
    .then(items => {
        const box = document.getElementById('accordionContainer');
        box.innerHTML = '';

        items.forEach(item => {
            const el = document.createElement('div');
            el.className = 'accordion-item';

            el.innerHTML = `
                <div class="accordion-header">${item.title}</div>
                <div class="accordion-body">${item.text}</div>
            `;

            el.querySelector('.accordion-header').addEventListener('click', () => {
                el.classList.toggle('open');
            });

            box.appendChild(el);
        });
    });
}

// Завантаження при відкритті сторінки
loadItems();

// Оновлення кожні 3 секунди
setInterval(loadItems, 3000);