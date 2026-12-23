'use strict';

// Маски ввода телефона 8(XXX)XXX-XX-XX и даты ДД.ММ.ГГГГ
const masks = {
    phone(value) {
        let d = value.replace(/\D/g, '');
        if (!d) return '';
        if (d[0] === '7') d = '8' + d.slice(1);
        if (d[0] !== '8') d = '8' + d;
        d = d.slice(0, 11);
        let out = d[0];
        if (d.length > 1) out += '(' + d.slice(1, 4);
        if (d.length > 4) out += ')' + d.slice(4, 7);
        if (d.length > 7) out += '-' + d.slice(7, 9);
        if (d.length > 9) out += '-' + d.slice(9);
        return out;
    },
    date(value) {
        const d = value.replace(/\D/g, '').slice(0, 8);
        return [d.slice(0, 2), d.slice(2, 4), d.slice(4)].filter(Boolean).join('.');
    },
};

document.querySelectorAll('[data-mask]').forEach((input) => {
    input.addEventListener('input', () => { input.value = masks[input.dataset.mask](input.value); });
});

// Подсветка ошибок во время заполнения (окончательная проверка — на сервере)
document.querySelectorAll('input[pattern], input[type="email"]').forEach((input) => {
    input.addEventListener('blur', () => {
        if (input.value) input.classList.toggle('is-invalid', !input.checkValidity());
    });
});

// Фильтры администратора применяются сразу после выбора
document.querySelectorAll('[data-autosubmit]').forEach((select) => {
    select.addEventListener('change', () => select.form.submit());
});

// Фото выбранного помещения
const roomSelect = document.getElementById('room_id');
const preview = document.getElementById('room-preview');
if (roomSelect && preview) {
    const update = () => {
        const image = roomSelect.selectedOptions[0].dataset.image;
        if (!image || preview.getAttribute('src') === image) return;
        preview.style.opacity = 0;
        setTimeout(() => { preview.src = image; preview.style.opacity = 1; }, 200);
    };
    roomSelect.addEventListener('change', update);
    update();
}

// Всплывающее уведомление
document.querySelectorAll('.toast').forEach((toast) => new bootstrap.Toast(toast).show());

// Фильтр помещений на главной
document.querySelectorAll('[data-filter]').forEach((chip) => {
    chip.addEventListener('click', () => {
        document.querySelectorAll('[data-filter]').forEach((c) => c.classList.toggle('active', c === chip));
        document.querySelectorAll('.room-card').forEach((card) => {
            card.hidden = chip.dataset.filter !== '' && card.dataset.type !== chip.dataset.filter;
        });
    });
});
