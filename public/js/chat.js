(() => {
    const all = (selector) => document.querySelectorAll(selector);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    // Marks the clicked tab as the selected one
    const activate = (buttons, button) => buttons.forEach((b) => b.classList.toggle('active', b === button));

    // Inbox tabs: all, private, group
    all('[data-inbox-filter]').forEach((button) => button.addEventListener('click', () => {
        activate(all('[data-inbox-filter]'), button);
        const type = button.dataset.inboxFilter;
        all('.conversation-item').forEach((item) => item.classList.toggle('d-none', type !== 'all' && item.dataset.type !== type));
    }));

    // Contacts filtered by role and name together
    let role = 'all';
    const search = document.getElementById('contactSearch');
    const filterContacts = () => {
        const term = search.value.trim().toLowerCase();
        all('.contact-item').forEach((item) => {
            const match = (role === 'all' || item.dataset.role === role) && item.dataset.name.includes(term);
            item.classList.toggle('d-none', !match);
        });
    };
    search?.addEventListener('input', filterContacts);
    all('[data-contact-filter]').forEach((button) => button.addEventListener('click', () => {
        activate(all('[data-contact-filter]'), button);
        role = button.dataset.contactFilter;
        filterContacts();
    }));

    // Everything below needs an open thread
    const list = document.getElementById('messages');
    if (!list) return;

    const form = document.getElementById('messageForm');
    const scrollDown = () => { list.scrollTop = list.scrollHeight; };

    const request = async (url, options = {}) => {
        const response = await fetch(url, { ...options, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf } });
        if (!response.ok) throw new Error(`Request failed: ${response.status}`);
        return response.json();
    };

    // textContent keeps message text from running as HTML
    const element = (className, text = '') => {
        const node = document.createElement('div');
        node.className = className;
        node.textContent = text;
        return node;
    };

    const render = (message) => {
        // Skips messages already on screen
        if (list.querySelector(`[data-id="${message.id}"]`)) return;

        const own = String(message.user_id) === list.dataset.userId;
        const bubble = element(`message ${own ? 'own-message' : 'other-message'}`);
        bubble.dataset.id = message.id;
        bubble.append(element('message-sender', message.sender), element('', message.body), element('message-time', message.time));

        if (own) {
            const actions = element('message-actions');
            actions.innerHTML = '<button type="button" class="btn btn-sm btn-danger" data-delete title="Delete"><i class="fas fa-trash"></i></button>';
            bubble.append(actions);
        }

        list.append(bubble);
        scrollDown();
    };

    // Only advanced by polling, so a reply sent just before yours is never skipped
    let lastId = Math.max(0, ...[...list.querySelectorAll('.message')].map((m) => Number(m.dataset.id)));
    const poll = async () => {
        try {
            const messages = await request(`${list.dataset.pollUrl}?last_message_id=${lastId}`);
            messages.forEach((message) => { render(message); lastId = Math.max(lastId, message.id); });
        } catch (error) {
            console.error(error);
        }
        setTimeout(poll, 3000);
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const body = new FormData(form);
        const button = form.querySelector('button');
        button.disabled = true;
        try {
            const data = await request(form.action, { method: 'POST', body });
            render(data.message);
            form.reset();
        } catch (error) {
            alert('Failed to send message. Please try again.');
        } finally {
            button.disabled = false;
        }
    });

    list.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-delete]');
        if (!button || !confirm('Delete this message?')) return;
        const bubble = button.closest('.message');
        try {
            await request(`${list.dataset.deleteUrl}/${bubble.dataset.id}`, { method: 'DELETE' });
            bubble.remove();
        } catch (error) {
            alert('Failed to delete message.');
        }
    });

    scrollDown();
    setTimeout(poll, 3000);
})();
