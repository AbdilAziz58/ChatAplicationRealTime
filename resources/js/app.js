import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const authWrapper = document.querySelector('[data-auth-user-id]');
const authUserId = authWrapper ? Number(authWrapper.dataset.authUserId) : null;

const messagesBox = document.getElementById('messages');
const chatForm = document.getElementById('chat-form');
const messageInput = document.getElementById('message');
const receiverInput = document.getElementById('receiver_id');
const groupInput = document.getElementById('group_name');
const chatTitle = document.getElementById('chat-title');

let currentMode = 'group';
let currentReceiverId = null;
let currentGroupName = 'general';

window.setPrivateChat = function (userId, userName) {
    currentMode = 'private';
    currentReceiverId = Number(userId);
    currentGroupName = null;

    receiverInput.value = userId;
    groupInput.value = '';

    const userElement = document.querySelector(`[data-user-id="${userId}"]`);
    const statusElement = userElement ? userElement.querySelector('.status') : null;
    const status = statusElement ? statusElement.innerText.trim() : 'offline';

    chatTitle.innerHTML = `
        <div>
            <div class="text-2xl font-bold text-gray-800">
                ${escapeHtml(userName)}
            </div>

            <div class="text-sm ${status === 'online' ? 'text-green-600' : 'text-gray-500'}">
                ${escapeHtml(status)}
            </div>
        </div>
    `;

    loadMessages();
};

window.setGroupChat = function () {
    currentMode = 'group';
    currentReceiverId = null;
    currentGroupName = 'general';

    receiverInput.value = '';
    groupInput.value = 'general';

    chatTitle.innerHTML = `
        <div>
            <div class="text-2xl font-bold text-gray-800">
                Chat Group
            </div>
        </div>
    `;

    loadMessages();
};

if (chatForm) {

    fetch('/chat/online', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    });

    chatForm.addEventListener('submit', function (event) {
        event.preventDefault();

        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                message: messageInput.value,
                receiver_id: receiverInput.value || null,
                group_name: groupInput.value || null,
            }),
        })
            .then(response => response.json())
            .then(() => {
                messageInput.value = '';
            });
    });

    window.Echo.channel('chat')
        .listen('.message.sent', function (event) {

            if (shouldShowMessage(event.message)) {
                addMessage(event.message);
            }

        });

    window.Echo.channel('user-status')
        .listen('.user.status', function (event) {

            const userItem = document.querySelector(`[data-user-id="${event.user.id}"]`);

            if (userItem) {

                const status = userItem.querySelector('.status');

                if (status) {

                    status.innerText = event.status;

                    status.classList.toggle('text-green-600', event.status === 'online');

                    status.classList.toggle('text-gray-500', event.status !== 'online');
                }
            }

            if (
                currentMode === 'private' &&
                Number(event.user.id) === currentReceiverId
            ) {

                chatTitle.innerHTML = `
                    <div>
                        <div class="text-2xl font-bold text-gray-800">
                            ${escapeHtml(event.user.name)}
                        </div>

                        <div class="text-sm ${event.status === 'online' ? 'text-green-600' : 'text-gray-500'}">
                            ${escapeHtml(event.status)}
                        </div>
                    </div>
                `;
            }

        });

    window.addEventListener('beforeunload', function () {

        const formData = new FormData();

        formData.append(
            '_token',
            document.querySelector('meta[name="csrf-token"]').content
        );

        navigator.sendBeacon('/chat/offline', formData);

    });

}

function loadMessages() {

    let url = '/chat/messages';

    if (currentMode === 'private') {

        url += '?receiver_id=' + currentReceiverId;

    } else {

        url += '?group_name=' + currentGroupName;

    }

    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
        },
    })
        .then(response => response.json())
        .then(data => {

            messagesBox.innerHTML = '';

            data.messages.forEach(message => {
                addMessage(message);
            });

        });

}

function shouldShowMessage(message) {

    if (currentMode === 'group') {

        return !message.receiver_id;

    }

    if (currentMode === 'private') {

        return (
            Number(message.sender_id) === authUserId &&
            Number(message.receiver_id) === currentReceiverId
        ) || (
            Number(message.sender_id) === currentReceiverId &&
            Number(message.receiver_id) === authUserId
        );

    }

    return false;

}

function addMessage(message) {

    const div = document.createElement('div');

    const isMine = Number(message.sender_id) === authUserId;

    div.classList.add('mb-4', 'flex');

    if (isMine) {

        div.classList.add('justify-end');

    } else {

        div.classList.add('justify-start');

    }

    div.innerHTML = `
        <div class="
            ${isMine ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-900'}
            px-4
            py-3
            rounded-2xl
            shadow
            max-w-md
            break-words
        ">

            <div class="text-xs font-bold mb-1">
                ${escapeHtml(message.sender.name)}
            </div>

            <div class="text-base leading-relaxed">
                ${escapeHtml(message.message)}
            </div>

        </div>
    `;

    messagesBox.appendChild(div);

    messagesBox.scrollTop = messagesBox.scrollHeight;

}

function escapeHtml(value) {

    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

}