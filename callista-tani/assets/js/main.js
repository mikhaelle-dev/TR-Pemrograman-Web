

















const FOCUS_KEY = 'autoSubmitFocus';
const DEBOUNCE_MS = 400;

function rememberFocus(input) {
    try {
        sessionStorage.setItem(FOCUS_KEY, input.id);
    } catch {
        
    }
}

function restoreFocus(input) {
    try {
        if (input.id && sessionStorage.getItem(FOCUS_KEY) === input.id) {
            sessionStorage.removeItem(FOCUS_KEY);
            input.focus();
            const end = input.value.length;
            input.setSelectionRange(end, end);
        }
    } catch {
        
    }
}

function initAutoSubmit() {
    document.querySelectorAll('form[data-auto-submit]').forEach((form) => {
        const submit = () => form.requestSubmit();

        form.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', submit);
        });

        form.querySelectorAll('input[type="search"]').forEach((input) => {
            let timer;

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    rememberFocus(input);
                    submit();
                }, DEBOUNCE_MS);
            });

            restoreFocus(input);
        });
    });
}





function initConfirm() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}






function initModal() {
    document.querySelectorAll('[data-modal]').forEach((modal) => {
        const close = () => {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        };

        modal.querySelectorAll('[data-close-modal]').forEach((el) => el.addEventListener('click', close));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('show')) {
                close();
            }
        });

        if (modal.classList.contains('show')) {
            modal.querySelector('button[data-close-modal]')?.focus();
        }
    });
}







const MAX_BYTES = 8 * 1024 * 1024;
const MAX_SIDE = 1200;
const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

function compress(file) {
    return new Promise((resolve) => {
        const url = URL.createObjectURL(file);
        const img = new Image();

        img.onload = () => {
            const scale = Math.min(1, MAX_SIDE / Math.max(img.width, img.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(img.width * scale);
            canvas.height = Math.round(img.height * scale);
            canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
            URL.revokeObjectURL(url);

            canvas.toBlob(
                (blob) => {
                    const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                    resolve(blob ? new File([blob], name, { type: 'image/jpeg' }) : file);
                },
                'image/jpeg',
                0.78,
            );
        };

        img.onerror = () => {
            URL.revokeObjectURL(url);
            resolve(null);
        };

        img.src = url;
    });
}

function initProductForm() {  }




document.addEventListener('DOMContentLoaded', () => {
    initAutoSubmit();
    initConfirm();
    initModal();
    initProductForm();
});



(() => {
    const input = document.getElementById('pimage-file');
    const zone = document.getElementById('upload-zone');
    const carousel = document.getElementById('photo-carousel');
    const stage = document.getElementById('photo-carousel-stage');
    const main = document.getElementById('photo-carousel-main');
    const thumbs = document.getElementById('photo-carousel-thumbs');
    const count = document.getElementById('photo-carousel-count');
    const prev = document.getElementById('photo-prev');
    const next = document.getElementById('photo-next');
    const remove = document.getElementById('photo-remove-current');
    const removedInputs = document.getElementById('removed-photo-inputs');
    if (!input || !zone || !carousel || !stage || !main || !thumbs) return;

    const existingData = Array.from(document.querySelectorAll('#existing-photo-data [data-photo-src]'));
    let items = existingData.map(node => ({
        kind: 'existing', id: Number(node.dataset.photoId || 0), src: node.dataset.photoSrc,
        path: node.dataset.photoPath || '', removed: false
    }));
    let active = 0;
    let touchStartX = null;
    let urls = [];

    const clearUrls = () => { urls.forEach(URL.revokeObjectURL); urls = []; };
    const syncFiles = () => {
        const transfer = new DataTransfer();
        items.filter(item => item.kind === 'new').forEach(item => transfer.items.add(item.file));
        input.files = transfer.files;
        removedInputs.innerHTML = '';
        items.filter(item => item.kind === 'existing' && item.removed && item.id > 0).forEach(item => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden'; hidden.name = 'remove_images[]'; hidden.value = String(item.id);
            removedInputs.append(hidden);
        });
    };
    const visibleItems = () => items.filter(item => !item.removed);
    const render = () => {
        clearUrls(); thumbs.innerHTML = '';
        const visible = visibleItems();
        if (!visible.length) { carousel.hidden = true; return; }
        active = Math.max(0, Math.min(active, visible.length - 1));
        const current = visible[active];
        const currentSrc = current.kind === 'new' ? URL.createObjectURL(current.file) : current.src;
        if (current.kind === 'new') urls.push(currentSrc);
        main.src = currentSrc;
        main.alt = `Pratinjau foto ${active + 1}`;
        count.textContent = `Foto ${active + 1} dari ${visible.length}`;
        visible.forEach((item, index) => {
            const src = item.kind === 'new' ? URL.createObjectURL(item.file) : item.src;
            if (item.kind === 'new') urls.push(src);
            const button = document.createElement('button');
            button.type = 'button'; button.className = `photo-carousel-thumb${index === active ? ' active' : ''}`;
            button.setAttribute('aria-label', `Tampilkan foto ${index + 1}`);
            const image = document.createElement('img'); image.src = src; image.alt = '';
            const label = document.createElement('span'); label.textContent = index === 0 ? 'Foto utama' : `Foto ${index + 1}`;
            button.append(image, label); button.addEventListener('click', () => { active = index; render(); });
            thumbs.append(button);
        });
        carousel.hidden = false;
        prev.disabled = visible.length < 2; next.disabled = visible.length < 2;
        remove.disabled = false;
        syncFiles();
    };
    const addFiles = incoming => {
        const additions = Array.from(incoming || []).filter(file => file.type.startsWith('image/'));
        const currentCount = visibleItems().length;
        const accepted = additions.slice(0, Math.max(0, 8 - currentCount));
        accepted.forEach(file => items.push({ kind: 'new', file, removed: false }));
        const error = document.getElementById('upload-error');
        if (error) error.textContent = additions.length > accepted.length ? 'Maksimal 8 foto untuk satu produk.' : '';
        active = Math.max(0, visibleItems().length - accepted.length);
        render();
    };
    zone.addEventListener('click', () => input.click());
    zone.addEventListener('keydown', event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); input.click(); } });
    ['dragenter','dragover'].forEach(name => zone.addEventListener(name, event => { event.preventDefault(); zone.classList.add('dragover'); }));
    ['dragleave','drop'].forEach(name => zone.addEventListener(name, event => { event.preventDefault(); zone.classList.remove('dragover'); }));
    zone.addEventListener('drop', event => addFiles(event.dataTransfer.files));
    input.addEventListener('change', () => { const selected = Array.from(input.files); input.value = ''; addFiles(selected); });
    const move = delta => { const n = visibleItems().length; if (n < 2) return; active = (active + delta + n) % n; render(); };
    prev.addEventListener('click', () => move(-1)); next.addEventListener('click', () => move(1));
    remove.addEventListener('click', () => {
        const visible = visibleItems(); if (!visible.length) return;
        const target = visible[active]; target.removed = true;
        active = Math.min(active, visibleItems().length - 1); render();
    });
    stage.addEventListener('touchstart', event => { touchStartX = event.changedTouches[0].clientX; }, { passive: true });
    stage.addEventListener('touchend', event => { if (touchStartX === null) return; const delta = event.changedTouches[0].clientX - touchStartX; if (Math.abs(delta) > 40) move(delta < 0 ? 1 : -1); touchStartX = null; }, { passive: true });
    stage.addEventListener('keydown', event => { if (event.key === 'ArrowLeft') move(-1); if (event.key === 'ArrowRight') move(1); });
    if (items.length) render();
})();



(() => {
    document.querySelectorAll('[data-detail-gallery]').forEach(gallery => {
        const photos = Array.from(gallery.querySelectorAll('.detail-photo'));
        const prev = gallery.querySelector('[data-gallery-prev]');
        const next = gallery.querySelector('[data-gallery-next]');
        const count = gallery.querySelector('[data-gallery-count]');
        if (photos.length < 2 || !prev || !next) return;
        let active = 0;
        const show = index => {
            active = (index + photos.length) % photos.length;
            photos.forEach((photo, i) => {
                photo.hidden = i !== active;
                photo.classList.toggle('is-active', i === active);
            });
            if (count) count.textContent = `${active + 1} / ${photos.length}`;
        };
        prev.addEventListener('click', () => show(active - 1));
        next.addEventListener('click', () => show(active + 1));
        const stage = gallery.querySelector('.detail-gallery-stage');
        let startX = null;
        stage?.addEventListener('pointerdown', event => {
            if (event.target.closest('button')) return;
            event.preventDefault();
            startX = event.clientX;
            stage.setPointerCapture(event.pointerId);
        });
        stage?.addEventListener('pointerup', event => {
            if (startX === null) return;
            const delta = event.clientX - startX;
            if (Math.abs(delta) > 45) show(active + (delta < 0 ? 1 : -1));
            startX = null;
        });
        stage?.addEventListener('pointercancel', () => { startX = null; });
    });
})();



(() => {
    const root = document.querySelector('[data-chatbot]');
    if (!root) return;
    const panel = root.querySelector('[data-chat-panel]');
    const open = root.querySelector('[data-chat-open]');
    const close = root.querySelector('[data-chat-close]');
    const form = root.querySelector('[data-chat-form]');
    const input = root.querySelector('[data-chat-input]');
    const messages = root.querySelector('[data-chat-messages]');
    const suggestions = root.querySelector('[data-chat-suggestions]');
    const endpoint = root.dataset.endpoint;
    const token = root.dataset.token;
    const addMessage = (text, who) => {
        const item = document.createElement('div');
        item.className = `chat-bubble ${who}`;
        item.textContent = text;
        messages.append(item);
        messages.scrollTop = messages.scrollHeight;
        return item;
    };
    const addProductCards = (products) => {
        if (!Array.isArray(products) || !products.length) return;
        const cardList = document.createElement('div');
        cardList.className = 'chat-product-list';
        products.forEach((product) => {
            if (!product.image || /product-placeholder\.svg/i.test(product.image)) return;
            const link = document.createElement('a');
            link.className = 'chat-product-card';
            link.href = product.url;
            const image = document.createElement('img');
            image.src = product.image;
            image.alt = product.name;
            image.loading = 'lazy';
            const text = document.createElement('span');
            const name = document.createElement('strong');
            name.textContent = product.name;
            const price = document.createElement('small');
            price.textContent = product.price;
            text.append(name, price);
            link.append(image, text);
            cardList.append(link);
        });
        messages.append(cardList);
        messages.scrollTop = messages.scrollHeight;
    };
    const send = async (text) => {
        const message = String(text || '').trim();
        if (!message) return;
        addMessage(message, 'user');
        input.value = '';
        const waiting = addMessage('Sedang menyiapkan jawaban...', 'bot waiting');
        form.querySelector('button').disabled = true;
        try {
            const body = new URLSearchParams({ _token: token, message });
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                body
            });
            const data = await response.json();
            waiting.remove();
            addMessage(data.reply || 'Maaf, belum ada jawaban. Silakan hubungi toko melalui WhatsApp.', 'bot');
            addProductCards(data.products);
            messages.scrollTop = messages.scrollHeight;
        } catch (error) {
            waiting.remove();
            addMessage('Koneksi sedang bermasalah. Kamu bisa melanjutkan pertanyaan melalui WhatsApp.', 'bot');
        } finally {
            form.querySelector('button').disabled = false;
            input.focus();
        }
    };
    open.addEventListener('click', () => { panel.hidden = false; open.hidden = true; input.focus(); });
    close.addEventListener('click', () => { panel.hidden = true; open.hidden = false; });
    form.addEventListener('submit', event => { event.preventDefault(); send(input.value); });
    suggestions.querySelectorAll('button').forEach(button => button.addEventListener('click', () => {
        const question = button.textContent;
        button.remove();
        suggestions.hidden = suggestions.querySelectorAll('button').length === 0;
        send(question);
    }));
})();
