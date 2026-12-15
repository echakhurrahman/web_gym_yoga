import './bootstrap';

const setupThemeToggle = () => {
    const button = document.getElementById('theme-toggle');
    const label = document.getElementById('theme-toggle-label');
    if (!button || !label) return;

    const sync = () => {
        const dark = document.documentElement.classList.contains('dark');
        button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        label.textContent = dark ? 'Mode terang' : 'Mode gelap';
    };

    sync();
    button.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('ready-yoga-theme', dark ? 'dark' : 'light'); } catch (_) {}
        sync();
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupThemeToggle, { once: true });
} else {
    setupThemeToggle();
}

const setupLiveChat = () => {
    const app = document.getElementById('chat-app');
    const messagesBox = document.getElementById('chat-messages');
    const form = document.getElementById('chat-form');
    if (!app || !messagesBox || !form) return;

    const contactId = app.dataset.contactId;
    const messagesUrl = app.dataset.messagesUrlTemplate.replace('__USER__', encodeURIComponent(contactId));
    const input = document.getElementById('chat-message-input');
    const sendButton = document.getElementById('chat-send-button');
    const errorBox = document.getElementById('chat-error');
    let latestId = 0;
    let firstLoad = true;
    let polling = false;

    const showError = (message = '') => {
        errorBox.textContent = message;
        errorBox.classList.toggle('hidden', !message);
    };

    const renderMessage = (message) => {
        const mine = Number(message.sender_id) === Number(app.dataset.currentUserId);
        const row = document.createElement('div');
        row.className = `flex items-end gap-2 ${mine ? 'justify-end' : 'justify-start'}`;

        if (!mine) {
            const avatar = document.createElement('div');
            avatar.className = 'grid h-8 w-8 shrink-0 place-items-center overflow-hidden rounded-full bg-emerald-100 text-xs font-bold text-emerald-800';
            if (message.sender_avatar) {
                const image = document.createElement('img');
                image.src = message.sender_avatar;
                image.alt = `Foto ${message.sender_name}`;
                image.className = 'h-full w-full object-cover';
                avatar.append(image);
            } else {
                avatar.textContent = (message.sender_name || '?').slice(0, 1).toUpperCase();
            }
            row.append(avatar);
        }

        const bubble = document.createElement('div');
        bubble.className = `max-w-[85%] rounded-2xl px-4 py-3 shadow-sm sm:max-w-[70%] ${mine ? 'rounded-br-sm bg-[#102f2b] text-white' : 'rounded-bl-sm border border-slate-200 bg-white text-slate-800'}`;
        const sender = document.createElement('p');
        sender.className = `mb-1 text-[11px] font-bold capitalize ${mine ? 'text-emerald-100' : 'text-emerald-700'}`;
        sender.textContent = mine ? 'Anda' : `${message.sender_name} · ${message.sender_role}`;
        const content = document.createElement('p');
        content.className = 'whitespace-pre-wrap break-words text-sm';
        content.textContent = message.message;
        const time = document.createElement('p');
        time.className = `mt-2 text-right text-[10px] ${mine ? 'text-emerald-100/70' : 'text-slate-400'}`;
        time.textContent = new Date(message.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        bubble.append(sender, content, time);
        row.append(bubble);
        messagesBox.append(row);
    };

    const poll = async () => {
        if (polling || document.hidden) return;
        polling = true;
        try {
            const response = await fetch(`${messagesUrl}?after=${latestId}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('Pesan gagal dimuat. Coba lagi sebentar.');
            const payload = await response.json();
            const loading = document.getElementById('chat-loading');
            if (loading) loading.remove();

            const wasNearBottom = messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 120;
            for (const message of payload.messages) {
                if (message.id <= latestId) continue;
                renderMessage(message);
                latestId = message.id;
            }
            if (firstLoad && latestId === 0) {
                const empty = document.createElement('p');
                empty.id = 'chat-empty';
                empty.className = 'py-8 text-center text-sm text-slate-500';
                empty.textContent = 'Belum ada pesan. Mulai percakapan sekarang.';
                messagesBox.append(empty);
            }
            if (latestId > 0) document.getElementById('chat-empty')?.remove();
            if (wasNearBottom || firstLoad) messagesBox.scrollTop = messagesBox.scrollHeight;
            firstLoad = false;
            showError('');
        } catch (error) {
            showError(error.message || 'Koneksi chat terputus.');
        } finally {
            polling = false;
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!input.value.trim()) return;
        sendButton.disabled = true;
        showError('');
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const payload = await response.json();
            if (!response.ok) {
                const validationMessage = payload.errors ? Object.values(payload.errors).flat()[0] : payload.message;
                throw new Error(validationMessage || 'Pesan gagal dikirim.');
            }
            input.value = '';
            await poll();
            input.focus();
        } catch (error) {
            showError(error.message || 'Pesan gagal dikirim.');
        } finally {
            sendButton.disabled = false;
        }
    });

    poll();
    window.setInterval(poll, 3000);
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupLiveChat, { once: true });
} else {
    setupLiveChat();
}

const setupMobileNavigation = () => {
    const openButton = document.getElementById('mobile-menu-open');
    const closeButton = document.getElementById('mobile-menu-close');
    const drawer = document.getElementById('mobile-drawer');
    const overlay = document.getElementById('mobile-menu-overlay');
    if (!openButton || !closeButton || !drawer || !overlay) return;

    const closeMenu = (restoreFocus = true) => {
        drawer.classList.add('-translate-x-full');
        drawer.setAttribute('aria-hidden', 'true');
        overlay.classList.add('hidden');
        overlay.setAttribute('aria-hidden', 'true');
        openButton.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
        if (restoreFocus) openButton.focus();
    };

    const openMenu = () => {
        overlay.classList.remove('hidden');
        overlay.setAttribute('aria-hidden', 'false');
        drawer.classList.remove('-translate-x-full');
        drawer.setAttribute('aria-hidden', 'false');
        openButton.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        closeButton.focus();
    };

    openButton.addEventListener('click', openMenu);
    closeButton.addEventListener('click', () => closeMenu());
    overlay.addEventListener('click', () => closeMenu());
    drawer.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => closeMenu(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && openButton.getAttribute('aria-expanded') === 'true') closeMenu();
    });
    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches && openButton.getAttribute('aria-expanded') === 'true') closeMenu(false);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupMobileNavigation, { once: true });
} else {
    setupMobileNavigation();
}
