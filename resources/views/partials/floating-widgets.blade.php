<!-- Floating WhatsApp & AI Chatbot Widgets -->
<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
  <!-- AI Chat Dialog -->
  <div id="ai-chat-panel" hidden role="dialog" aria-modal="false" aria-labelledby="ai-chat-title" class="animate-chat-in w-[calc(100vw-2.5rem)] sm:w-96 max-h-[75vh] flex flex-col rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-2xl overflow-hidden">
    <!-- Chat Header -->
    <div class="bg-light-primary text-light-on-primary px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-sm">
      <div class="flex items-center gap-gutter-sm">
        <span class="w-9 h-9 rounded-full bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">auto_awesome</span>
        </span>
        <div>
          <h2 id="ai-chat-title" class="font-title text-title-md text-light-on-primary leading-tight">Medhaversum AI Assistant</h2>
          <p class="font-label text-label-sm text-light-primary-container">Programs · Plans · FAQs · Contact</p>
        </div>
      </div>
      <button id="ai-chat-close" type="button" aria-label="Close AI chat" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center text-light-on-primary">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </div>

    <!-- Chat Messages -->
    <div id="ai-chat-messages" class="flex-1 overflow-y-auto p-gutter-md flex flex-col gap-gutter-sm bg-light-surface min-h-[260px] max-h-[420px]">
      <div class="self-start max-w-[90%] rounded-lg rounded-tl-none bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm text-body-md text-light-on-surface">
        <p>Namaste! Ask me anything about <strong>Medhaversum Gurukulam</strong> — our programs, Dr. Mahesh Sahu (PT), how we work, plans &amp; batches, FAQs, policies, or contact details.</p>
      </div>
    </div>

    <!-- Quick Suggestion Chips -->
    <div id="ai-chat-suggestions" class="px-gutter-md py-2 bg-light-surface-container-low border-t border-light-outline-variant flex flex-wrap gap-1.5">
      <button type="button" class="ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors">Programs &amp; Ages</button>
      <button type="button" class="ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors">Plans &amp; Fees</button>
      <button type="button" class="ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors">How We Work</button>
      <button type="button" class="ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors">Contact &amp; Timings</button>
      <button type="button" class="ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors">Policies &amp; Terms</button>
    </div>

    <!-- Chat Input -->
    <form id="ai-chat-form" class="p-gutter-sm bg-light-surface-container-lowest border-t border-light-outline-variant flex items-center gap-2">
      <label for="ai-chat-input" class="sr-only">Ask a question</label>
      <input id="ai-chat-input" type="text" required placeholder="Ask about programs, fees, timings..." autocomplete="off" class="flex-1 rounded-full bg-light-surface border border-light-outline-variant px-gutter-md py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-0">
      <button id="ai-chat-send" type="submit" aria-label="Send message" class="w-10 h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0 hover:opacity-90 transition-opacity">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">send</span>
      </button>
    </form>
  </div>

  <!-- Floating Buttons Row -->
  <div class="flex items-center gap-3">
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/919893362477?text=Hello%20Medhaversum%20Gurukulam%2C%20I%20would%20like%20to%20know%20more%20about%20your%20programs%20and%20book%20a%20free%20assessment." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" title="Chat on WhatsApp (+91 98933 62477)" class="w-13 h-13 p-3.5 rounded-full bg-[#25D366] text-white shadow-lg hover:scale-105 transition-transform flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#25D366]">
      <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.9 11.9 0 0 0 5.83 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.42ZM12.07 21.84h-.01a9.89 9.89 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.61-.24-.37a9.86 9.86 0 0 1-1.52-5.28c0-5.46 4.44-9.9 9.9-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.92 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.03-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
      </svg>
    </a>

    <!-- Floating AI Chat Toggle Button -->
    <button id="ai-chat-toggle" type="button" aria-expanded="false" aria-controls="ai-chat-panel" class="inline-flex items-center gap-2 px-4 py-3.5 rounded-full bg-light-primary text-light-on-primary shadow-lg hover:opacity-95 hover:scale-105 transition-all font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
      <span class="material-symbols-outlined text-[22px]" aria-hidden="true">auto_awesome</span>
      <span>Ask AI</span>
    </button>
  </div>
</div>

<script>
  (function () {
    const toggle = document.getElementById('ai-chat-toggle');
    const panel = document.getElementById('ai-chat-panel');
    const closeBtn = document.getElementById('ai-chat-close');
    const form = document.getElementById('ai-chat-form');
    const input = document.getElementById('ai-chat-input');
    const messages = document.getElementById('ai-chat-messages');
    const suggestionsBox = document.getElementById('ai-chat-suggestions');
    const chatUrl = @json(route('chat.respond'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!toggle || !panel || !form || !input || !messages) return;

    function setOpen(open) {
      panel.hidden = !open;
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) input.focus();
    }

    toggle.addEventListener('click', function () {
      setOpen(panel.hidden);
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        setOpen(false);
      });
    }

    function escapeHtml(text) {
      return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
    }

    function formatReply(text) {
      let html = escapeHtml(text);
      html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
      html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
      html = html.replace(/\n---\n/g, '<hr class="my-2 border-light-outline-variant">');
      html = html.replace(/\n/g, '<br>');
      return html;
    }

    function appendMessage(text, isUser) {
      const bubble = document.createElement('div');
      if (isUser) {
        bubble.className = 'self-end max-w-[85%] rounded-lg rounded-tr-none bg-light-primary text-light-on-primary p-gutter-sm font-body text-body-md';
        bubble.textContent = text;
      } else {
        bubble.className = 'self-start max-w-[90%] rounded-lg rounded-tl-none bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm font-body text-body-md text-light-on-surface leading-relaxed';
        bubble.innerHTML = formatReply(text);
      }
      messages.appendChild(bubble);
      messages.scrollTop = messages.scrollHeight;
      return bubble;
    }

    function renderSuggestions(list) {
      if (!suggestionsBox || !Array.isArray(list)) return;
      suggestionsBox.innerHTML = '';
      list.forEach(function (label) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'ai-chip px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-sm text-light-primary hover:bg-light-primary-container transition-colors';
        btn.textContent = label;
        btn.addEventListener('click', function () {
          sendMessage(label);
        });
        suggestionsBox.appendChild(btn);
      });
    }

    async function sendMessage(text) {
      const trimmed = text.trim();
      if (!trimmed) return;

      appendMessage(trimmed, true);
      input.value = '';
      const typing = appendMessage('Thinking...', false);

      try {
        const res = await fetch(chatUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ message: trimmed }),
        });

        const data = await res.json();
        typing.remove();

        if (res.ok && data.reply) {
          appendMessage(data.reply, false);
          if (data.suggestions) renderSuggestions(data.suggestions);
        } else {
          appendMessage('Sorry, I could not process that right now. You can call us at +91 98933 62477.', false);
        }
      } catch (err) {
        typing.remove();
        appendMessage('Connection issue. Please call or WhatsApp us at +91 98933 62477.', false);
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      sendMessage(input.value);
    });

    document.querySelectorAll('.ai-chip').forEach(function (chip) {
      chip.addEventListener('click', function () {
        sendMessage(chip.textContent);
      });
    });
  })();
</script>
