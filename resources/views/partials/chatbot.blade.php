<!-- Online Chatbot Widget (Bottom-Right) -->
<div id="nubek-chatbot" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <!-- Chat Panel -->
    <div id="chatbot-panel" class="nubek-chatbot-panel hidden w-[calc(100vw-2.5rem)] sm:w-88 rounded-xl border-2 border-light-on-surface bg-light-surface-container-lowest shadow-[6px_6px_0_#1A1A16] overflow-hidden flex-col" role="dialog" aria-label="Asisten Online Nubek Coffee">
        <!-- Header -->
        <div class="px-4 py-3 bg-light-primary text-light-on-primary border-b-2 border-light-on-surface flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-light-secondary-container inline-block animate-pulse" aria-hidden="true"></span>
                <div>
                    <p class="font-title text-title-md leading-tight">Nubek Assistant</p>
                    <p id="chatbot-subtitle" class="font-body text-body-sm text-light-on-primary/80 leading-tight">Online • Menu &amp; Reservasi</p>
                </div>
            </div>
            <button id="chatbot-close" type="button" aria-label="Tutup chat" class="w-8 h-8 rounded-full border border-light-on-primary/40 inline-flex items-center justify-center hover:bg-light-on-primary/15 transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
        </div>

        <!-- Messages -->
        <div id="chatbot-messages" class="p-4 h-72 overflow-y-auto flex flex-col gap-3 bg-light-surface-container-low">
            <div class="self-start max-w-[85%] rounded-lg rounded-tl-none border-2 border-light-on-surface bg-light-surface-container-lowest px-3.5 py-2.5">
                <p id="chatbot-welcome" class="font-body text-body-sm text-light-on-surface">
                    Halo! Selamat datang di <strong>Nubek Coffee</strong> ☕<br>
                    Mau tanya rekomendasi <strong>menu</strong>, atau butuh arahan <strong>reservasi meja</strong> untuk WFC?
                </p>
            </div>
        </div>

        <!-- Quick Replies -->
        <div class="px-3 py-2 bg-light-surface border-t border-light-outline-variant flex flex-wrap gap-1.5">
            <button type="button" data-quick="Rekomendasi menu best seller?" class="chatbot-quick px-2.5 py-1 rounded-full border border-light-on-surface bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-secondary-container transition-colors">
                Menu Best Seller
            </button>
            <button type="button" data-quick="Cara reservasi meja WFC?" class="chatbot-quick px-2.5 py-1 rounded-full border border-light-on-surface bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-secondary-container transition-colors">
                Arah Reservasi
            </button>
            <button type="button" data-quick="Jam buka dan lokasi?" class="chatbot-quick px-2.5 py-1 rounded-full border border-light-on-surface bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-secondary-container transition-colors">
                Jam &amp; Lokasi
            </button>
        </div>

        <!-- Input -->
        <form id="chatbot-form" class="p-2.5 bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center gap-2">
            <input id="chatbot-input" type="text" placeholder="Tanya menu atau reservasi..." autocomplete="off" class="flex-1 min-w-0 px-3 py-2 rounded-lg border-2 border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:outline-none focus:border-light-primary">
            <button type="submit" aria-label="Kirim pesan" class="w-9 h-9 rounded-lg bg-light-primary text-light-on-primary border-2 border-light-on-surface inline-flex items-center justify-center shrink-0 hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
            </button>
        </form>
    </div>

    <!-- Floating Action Button -->
    <button id="chatbot-toggle" type="button" aria-label="Buka asisten online Nubek" aria-expanded="false" class="nubek-chatbot-fab inline-flex items-center gap-2 px-4 py-3 rounded-full bg-light-primary text-light-on-primary border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] font-label text-label-lg hover:-translate-y-0.5 transition-transform duration-150">
        <span class="material-symbols-outlined text-[20px] text-light-on-primary" aria-hidden="true">chat_bubble</span>
        <span class="hidden sm:inline text-light-on-primary">Tanya Nubek</span>
    </button>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('chatbot-toggle');
        const closeBtn = document.getElementById('chatbot-close');
        const panel = document.getElementById('chatbot-panel');
        const form = document.getElementById('chatbot-form');
        const input = document.getElementById('chatbot-input');
        const messagesEl = document.getElementById('chatbot-messages');
        const quickBtns = document.querySelectorAll('.chatbot-quick');

        if (!toggleBtn || !panel) return;

        function openChat() {
            panel.classList.remove('hidden');
            panel.classList.add('flex');
            toggleBtn.setAttribute('aria-expanded', 'true');
            input?.focus();
        }

        function closeChat() {
            panel.classList.add('hidden');
            panel.classList.remove('flex');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }

        toggleBtn.addEventListener('click', () => {
            const isHidden = panel.classList.contains('hidden');
            isHidden ? openChat() : closeChat();
        });

        closeBtn?.addEventListener('click', closeChat);

        function appendMessage(text, isUser = false) {
            const wrapper = document.createElement('div');
            wrapper.className = isUser
                ? 'self-end max-w-[85%] rounded-lg rounded-tr-none border-2 border-light-on-surface bg-light-primary text-light-on-primary px-3.5 py-2.5'
                : 'self-start max-w-[85%] rounded-lg rounded-tl-none border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface px-3.5 py-2.5';

            const p = document.createElement('p');
            p.className = 'font-body text-body-sm whitespace-pre-line';
            p.textContent = text;
            wrapper.appendChild(p);
            messagesEl.appendChild(wrapper);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function getBotReply(query) {
            const q = query.toLowerCase();
            if (q.includes('menu') || q.includes('kopi') || q.includes('matcha') || q.includes('makan') || q.includes('best seller')) {
                return 'Best seller minuman kami: Americano (23K), Black Magic Woman (30K), dan Es Kopi Susu (25K). Untuk makanan favorit ada Beef Nubek Sauce (48K), Fried Rice (35K), dan Tempe Mendoan (27K)!';
            }
            if (q.includes('reservasi') || q.includes('booking') || q.includes('meja') || q.includes('wfc') || q.includes('spot')) {
                return 'Untuk reservasi meja WFC/nongkrong, klik tombol "Book a spot" di atas atau hubungi WhatsApp kami di +62 812-3456-7890. Tersedia area indoor ber-AC & courtyard!';
            }
            if (q.includes('jam') || q.includes('buka') || q.includes('lokasi') || q.includes('alamat') || q.includes('parkir')) {
                return 'Lokasi: Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan.\nBuka Selasa–Jumat (08:00–22:00 WITA) & Sabtu–Minggu (08:00–23:00 WITA). Senin tutup.';
            }
            return 'Terima kasih sudah menghubungi Nubek Coffee! Kamu bisa tanya soal menu best seller, cara reservasi meja WFC, atau jam buka & lokasi kami.';
        }

        function handleUserQuery(text) {
            const trimmed = text.trim();
            if (!trimmed) return;
            appendMessage(trimmed, true);
            setTimeout(() => {
                appendMessage(getBotReply(trimmed), false);
            }, 350);
        }

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            handleUserQuery(input.value);
            input.value = '';
        });

        quickBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                handleUserQuery(btn.dataset.quick || btn.textContent);
            });
        });
    });
</script>
@endpush
