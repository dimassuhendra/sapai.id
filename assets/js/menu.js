// Function menu/chatbot.php
document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const messagesContainer = document.getElementById('chat-messages');
        const historyList = document.getElementById('chat-history-list');
        const newChatBtn = document.getElementById('new-chat-btn');

        let chats = {};
        let currentChatId = null;

        // Fungsi untuk memuat semua chat dari localStorage
        function loadChatsFromStorage() {
            const storedChats = localStorage.getItem('edubot_chats');
            if (storedChats) {
                chats = JSON.parse(storedChats);
            }
            // Jika tidak ada chat, buat chat pertama
            if (Object.keys(chats).length === 0) {
                startNewChat();
            } else {
                // Muat chat terakhir yang aktif atau chat pertama
                currentChatId = localStorage.getItem('edubot_active_chat') || Object.keys(chats)[0];
            }
        }

        // Fungsi untuk menyimpan semua chat ke localStorage
        function saveChatsToStorage() {
            localStorage.setItem('edubot_chats', JSON.stringify(chats));
            localStorage.setItem('edubot_active_chat', currentChatId);
        }

        // Fungsi untuk menampilkan riwayat chat di sidebar
        function renderHistory() {
            historyList.innerHTML = '';
            Object.keys(chats).forEach(id => {
                const chat = chats[id];
                const listItem = document.createElement('li');
                listItem.textContent = chat.title;
                listItem.dataset.chatId = id;
                if (id === currentChatId) {
                    listItem.classList.add('active');
                }
                listItem.addEventListener('click', () => {
                    loadChat(id);
                });
                historyList.prepend(listItem); // Pesan baru di atas
            });
        }

        // Fungsi untuk memuat pesan dari chat yang dipilih
        function loadChat(id) {
            currentChatId = id;
            messagesContainer.innerHTML = '';
            const chat = chats[id];
            chat.messages.forEach(msg => {
                addMessageToUI(msg.text, msg.type);
            });
            renderHistory();
            saveChatsToStorage();
        }

        // Fungsi HANYA untuk menambahkan elemen pesan ke UI
        function addMessageToUI(text, type) {
            const bubble = document.createElement('div');
            bubble.className = `message-bubble ${type}`;
            bubble.textContent = text;
            messagesContainer.appendChild(bubble);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Fungsi untuk memulai chat baru
        function startNewChat() {
            const newChatId = `chat_${Date.now()}`;
            chats[newChatId] = {
                title: `Percakapan Baru`,
                messages: [{
                    text: "Halo! Saya EduBot, asisten belajarmu. Ada yang bisa saya bantu?",
                    type: 'received'
                }]
            };
            loadChat(newChatId);
        }

        newChatBtn.addEventListener('click', startNewChat);

        // Event listener utama untuk mengirim pesan
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const userMessageText = messageInput.value.trim();

            if (userMessageText === '') return;

            // Tambahkan pesan user ke data dan UI
            const userMessage = {
                text: userMessageText,
                type: 'sent'
            };
            chats[currentChatId].messages.push(userMessage);
            addMessageToUI(userMessage.text, userMessage.type);

            // Update judul chat jika ini pesan pertama
            if (chats[currentChatId].messages.length === 2) {
                chats[currentChatId].title = userMessageText.substring(0, 25) + (userMessageText
                    .length > 25 ? '...' : '');
                renderHistory();
            }

            messageInput.value = '';

            // Simulasikan balasan bot
            setTimeout(() => {
                let botResponseText =
                    "Maaf, saya belum mengerti pertanyaan itu. Coba tanyakan hal lain ya.";
                if (userMessageText.toLowerCase().includes('pythagoras')) {
                    botResponseText =
                        "Tentu! Rumus pythagoras adalah a² + b² = c², di mana c adalah sisi miring (hipotenusa) dari segitiga siku-siku.";
                } else if (userMessageText.toLowerCase().includes('ibu kota')) {
                    botResponseText =
                        "Ibu kota Indonesia saat ini adalah Jakarta. Rencananya akan dipindahkan ke Nusantara di Kalimantan Timur.";
                }

                const botMessage = {
                    text: botResponseText,
                    type: 'received'
                };
                chats[currentChatId].messages.push(botMessage);
                addMessageToUI(botMessage.text, botMessage.type);

                saveChatsToStorage(); // Simpan setelah ada balasan
            }, 1000);
        });

        // --- Inisialisasi ---
        loadChatsFromStorage();
        renderHistory();
        loadChat(currentChatId);
    });