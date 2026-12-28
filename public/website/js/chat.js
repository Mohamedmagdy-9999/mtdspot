/* Chat button: text and small pictures only. Loaded after main.js (uses window.VV). */
(function () {
    const VV = window.VV;

    // Phone photos are large, so pictures are shrunk in the browser before sending
    async function shrink(file) {
        try {
            const image = await createImageBitmap(file);
            const scale = Math.min(1, 1280 / Math.max(image.width, image.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.width * scale);
            canvas.height = Math.round(image.height * scale);
            const context = canvas.getContext('2d');
            context.fillStyle = '#fff';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(image, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.8));
            return blob ? new File([blob], 'picture.jpg', { type: 'image/jpeg' }) : file;
        } catch (error) {
            return file;
        }
    }

    // Also used by the Contact us form
    VV.sendMessage = async function (url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': VV.csrf },
            body: data
        });
        const result = await response.json().catch(() => null);
        if (!response.ok) {
            const errors = result && result.errors;
            throw new Error(errors ? Object.values(errors)[0][0] : 'Your message was not sent. Please try again.');
        }
        return result;
    };

    const chat = document.querySelector('.chat');
    if (!chat) return;

    const find = (selector) => chat.querySelector(selector);
    const panel = find('.chat__panel');
    const toggle = find('.chat__toggle');
    const body = find('.chat__body');
    const list = find('.chat__list');
    const form = find('.chat__form');
    const input = find('textarea');
    const file = find('input[type="file"]');
    const preview = find('.chat__preview');
    const badge = toggle.querySelector('.header__badge');
    let hasChat = chat.dataset.hasChat === '1';
    let picture = null;
    let shown = '';
    let timer;

    function setUnread(count) {
        badge.textContent = count;
        badge.classList.toggle('is-visible', count > 0);
    }

    function render(messages) {
        const state = messages.map((message) => message.id).join();
        if (state === shown) return;
        shown = state;
        list.textContent = '';
        messages.forEach((message) => {
            const row = document.createElement('div');
            row.className = 'chat__msg' + (message.from_admin ? '' : ' chat__msg--mine');
            if (message.image) {
                const link = document.createElement('a');
                link.href = message.image;
                link.target = '_blank';
                link.rel = 'noopener';
                const image = document.createElement('img');
                image.src = message.image;
                image.alt = 'Picture';
                image.addEventListener('load', () => { body.scrollTop = body.scrollHeight; });
                link.appendChild(image);
                row.appendChild(link);
            }
            if (message.body) {
                const text = document.createElement('p');
                text.dir = 'auto';
                text.textContent = message.body;
                row.appendChild(text);
            }
            const time = document.createElement('small');
            time.textContent = message.time;
            row.appendChild(time);
            list.appendChild(row);
        });
        body.scrollTop = body.scrollHeight;
    }

    // Messages are only marked as read while the panel is open
    async function load() {
        const { data } = await VV.request(chat.dataset.url + (panel.hidden ? '?peek=1' : ''));
        setUnread(panel.hidden ? data.unread : 0);
        render(data.messages);
    }

    function schedule() {
        clearTimeout(timer);
        if (!hasChat) return;
        timer = setTimeout(async () => {
            if (!document.hidden) await load().catch(() => {});
            schedule();
        }, panel.hidden ? 60000 : 8000);
    }

    function open(show) {
        panel.hidden = !show;
        toggle.setAttribute('aria-expanded', show);
        chat.classList.toggle('is-open', show);
        if (show) {
            if (hasChat) load().catch(() => {});
            body.scrollTop = body.scrollHeight;
            input.focus();
        }
        schedule();
    }

    function setPicture(value) {
        picture = value;
        preview.hidden = !value;
        if (value) preview.querySelector('img').src = URL.createObjectURL(value);
        if (!value) file.value = '';
    }

    toggle.addEventListener('click', () => open(panel.hidden));
    find('.chat__close').addEventListener('click', () => open(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) open(false);
    });
    file.addEventListener('change', async () => {
        const chosen = file.files[0];
        if (!chosen) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(chosen.type)) {
            VV.toast('Only JPG, PNG or WEBP pictures can be sent', { error: true });
            file.value = '';
            return;
        }
        setPicture(await shrink(chosen));
    });
    preview.querySelector('button').addEventListener('click', () => setPicture(null));
    // Enter sends, Shift + Enter starts a new line
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const text = input.value.trim();
        const button = find('.chat__send');
        if ((!text && !picture) || button.disabled) return;

        const data = new FormData();
        if (text) data.append('body', text);
        if (picture) data.append('image', picture);
        button.disabled = true;
        try {
            await VV.sendMessage(chat.dataset.url, data);
            input.value = '';
            setPicture(null);
            hasChat = true;
            await load();
            schedule();
        } catch (error) {
            VV.toast(error.message, { error: true });
        }
        button.disabled = false;
    });

    // The Contact us form sends into the same conversation
    document.addEventListener('chat:sent', () => {
        hasChat = true;
        load().catch(() => {});
        schedule();
    });

    if (hasChat) load().catch(() => {});
    schedule();
})();
