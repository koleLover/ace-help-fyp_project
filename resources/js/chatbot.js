import icons from './icons.json';
import data from './chatbot-data.json';

// ACE AI Assistant: a small question-and-answer helper that searches the prototype knowledge in chatbot-data.json.
// It is not connected to the live ACE system.
const { knowledgeEntries, suggestedQuestions, chatLabels } = data;
const STORAGE_KEY = 'ace-ai-knowledge-history-v2';

const icon = (name, size = 24) =>
    `<svg aria-hidden="true" class="icon" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${icons[name] ?? ''}</svg>`;


// Friendly robot mascot, drawn as SVG so it needs no image file.
const robotDefs = '<defs><linearGradient id="acr-w" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#c9dcf8"/></linearGradient><linearGradient id="acr-b" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4b97f5"/><stop offset="1" stop-color="#1257b6"/></linearGradient></defs>';
const robotFace = (cx, cy, r) => {
    const k = r / 36;
    const x = (v) => (cx + (v - 50) * k).toFixed(1);
    const y = (v) => (cy + (v - 52) * k).toFixed(1);
    const n = (v) => (v * k).toFixed(1);
    return `<rect x="${x(8)}" y="${y(40)}" width="${n(13)}" height="${n(27)}" rx="${n(6.5)}" fill="url(#acr-b)"/>
        <rect x="${x(79)}" y="${y(40)}" width="${n(13)}" height="${n(27)}" rx="${n(6.5)}" fill="url(#acr-b)"/>
        <circle cx="${cx}" cy="${cy}" r="${r}" fill="url(#acr-w)" stroke="#fff" stroke-width="${n(2)}"/>
        <rect x="${x(22)}" y="${y(35)}" width="${n(56)}" height="${n(36)}" rx="${n(18)}" fill="#0b1f4d"/>
        <path d="M${x(35)} ${y(53)}q${n(6)} ${n(-8)} ${n(12)} 0M${x(53)} ${y(53)}q${n(6)} ${n(-8)} ${n(12)} 0" fill="none" stroke="#5ee1ff" stroke-width="${n(4)}" stroke-linecap="round"/>
        <path d="M${x(43)} ${y(62)}q${n(7)} ${n(6)} ${n(14)} 0" fill="none" stroke="#5ee1ff" stroke-width="${n(2.6)}" stroke-linecap="round"/>
        <path d="M${cx} ${y(16)}v${n(-9)}" stroke="#9fb4cf" stroke-width="${n(3)}" stroke-linecap="round"/><circle cx="${cx}" cy="${y(5)}" r="${n(4)}" fill="#5ee1ff"/>`;
};
const robotHead = (size = 40) =>
    `<svg aria-hidden="true" width="${size}" height="${size}" viewBox="0 0 100 100">${robotDefs}${robotFace(50, 54, 33)}</svg>`;
const robotWave = () =>
    `<svg aria-hidden="true" viewBox="0 0 150 120">${robotDefs}
        <rect x="48" y="80" width="54" height="36" rx="16" fill="url(#acr-b)"/><rect x="66" y="92" width="18" height="10" rx="5" fill="#9fd5ff" opacity=".9"/>
        <path d="M44 92q-18-4-22-26" fill="none" stroke="#e6f0ff" stroke-width="9" stroke-linecap="round"/><circle cx="21" cy="62" r="10" fill="url(#acr-w)" stroke="#fff" stroke-width="2"/>
        <path d="M106 92q20-8 24-34" fill="none" stroke="#e6f0ff" stroke-width="9" stroke-linecap="round"/><circle cx="131" cy="52" r="10" fill="url(#acr-w)" stroke="#fff" stroke-width="2"/>
        ${robotFace(75, 46, 36)}</svg>`;
const sqIcons = ['briefcase', 'building', 'document', 'shield', 'spark'];

const esc = (value) =>
    String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

const welcomeMessage = () => ({ id: 'welcome', sender: 'assistant', text: '', kind: 'welcome' });

function loadHistory() {
    try {
        const saved = window.localStorage.getItem(STORAGE_KEY);
        if (saved) return JSON.parse(saved);
    } catch {
        // History is optional.
    }
    return [welcomeMessage()];
}

const state = {
    isOpen: false,
    input: '',
    language: 'en',
    mode: 'customer',
    lastEntryId: undefined,
    messages: loadHistory(),
};

function saveHistory() {
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state.messages.slice(-30)));
    } catch {
        // The chat still works without local storage.
    }
}

function createMessage(sender, text, kind) {
    return { id: `${Date.now()}-${Math.random().toString(36).slice(2)}`, sender, text, kind };
}

const malayIntentMap = {
    'firma baharu': 'new firm',
    'akaun cosec': 'cosec account',
    'urus pelanggan': 'manage clients',
    'kumpulan pelanggan': 'client groups',
    langganan: 'subscription',
    'urus tugasan': 'manage tasks',
    'rekod syarikat': 'company records',
    'daftar berkanun': 'statutory registers',
    'dokumen syarikat': 'company documents',
    pemfailan: 'filing',
    'tugasan diberikan': 'assigned tasks',
    'kemajuan tugasan': 'task progress',
    'hantar dokumen': 'submit documents',
    'onboarding pelanggan': 'client onboarding',
    'kelulusan tertunda': 'pending approvals',
    'meluluskan tugasan': 'approve task',
    'dokumen lembaga': 'board documents',
    'item ditugaskan': 'assigned items',
    'setiap peranan': 'what can each role do',
    // newer topics
    'tambah klien': 'add client',
    'klien baharu': 'new client',
    'tandatangan pengarah': 'director signature',
    'e-tandatangan': 'e-signature',
    'pindah saham': 'transfer shares',
    'kurangkan saham': 'reduce shares',
    'peruntukan saham': 'share allotment',
    'sijil saham': 'share certificate',
    'e-invois': 'e-invoice',
    invois: 'invoice',
    'aktifkan akaun': 'activate account',
    'kata laluan': 'reset password',
    'tamat sesi': 'session timeout',
    'pelan perniagaan': 'business plan',
    'pengesahan dua faktor': 'two-factor',
    'pengesahan identiti': 'identity check',
    peringatan: 'reminder',
    pembantu: 'assistant',
    'jual klien': 'list for sale',
    'beli klien': 'buy client',
    misi: 'missions',
    ganjaran: 'rewards',
    pengarah: 'director',
};

function findKnowledgeEntry(question, previousEntryId) {
    let normalised = question.toLowerCase().replace(/[^\p{L}\p{N}\s]/gu, ' ');
    for (const [malay, english] of Object.entries(malayIntentMap)) {
        normalised = normalised.replace(malay, english);
    }

    let bestEntry;
    let bestScore = 0;
    for (const entry of knowledgeEntries) {
        const score = entry.keywords.reduce((total, keyword) => {
            if (!normalised.includes(keyword)) return total;
            return total + Math.max(1, keyword.split(' ').length);
        }, 0);
        if (score > bestScore) {
            bestEntry = entry;
            bestScore = score;
        }
    }

    if (bestEntry && bestScore > 0) return { entry: bestEntry, contextual: false };

    const looksLikeFollowUp =
        normalised.trim().split(/\s+/).length <= 3 ||
        /\b(then|next|more|it|that|this|selepas|seterusnya|lagi|itu|ini)\b/.test(normalised);
    if (previousEntryId && looksLikeFollowUp) {
        return { entry: knowledgeEntries.find((entry) => entry.id === previousEntryId), contextual: true };
    }

    return { contextual: false };
}

function addIntelligentResponse(question) {
    const match = findKnowledgeEntry(question, state.lastEntryId);
    const userMessage = createMessage('user', question);
    const assistantMessage = createMessage('assistant', '', match.entry ? 'answer' : 'fallback');
    assistantMessage.entryId = match.entry?.id;
    assistantMessage.contextual = match.contextual;
    state.messages = [...state.messages, userMessage, assistantMessage];
    if (match.entry) state.lastEntryId = match.entry.id;
}

function messageView(message, labels) {
    const entry = message.entryId ? knowledgeEntries.find((item) => item.id === message.entryId) : undefined;
    const lang = state.language;
    const displayText =
        message.kind === 'welcome'
            ? labels.welcome
            : message.kind === 'fallback'
              ? labels.fallback
              : message.kind === 'support'
                ? labels.support
                : message.text;

    const avatar =
        message.sender === 'assistant' ? `<span class="ace-chatbot__avatar">${robotHead(34)}</span>` : '';

    let body;
    if (entry) {
        const guide = false && entry.guideUrl
            ? `<a href="${esc(entry.guideUrl)}" target="_blank" rel="noreferrer">${esc(labels.related)}${icon('arrow', 14)}</a>`
            : '';
        const note = message.feedback
            ? `<div class="ace-chatbot__feedback-note">${esc(labels.feedbackThanks)}${
                  message.feedback === 'not-helpful'
                      ? `<button type="button" data-action="support">${esc(labels.contact)}</button>`
                      : ''
              }</div>`
            : '';
        body = `<div class="ace-chatbot__answer">
            <div class="ace-chatbot__answer-tags">
                <span>${esc(entry.role)}</span>
                <span>${esc(entry.module)}</span>
                ${message.contextual ? `<span>${esc(labels.followUp)}</span>` : ''}
            </div>
            <p>${esc(entry.answer[lang])}</p>
            <ol>${entry.steps[lang].map((step) => `<li>${esc(step)}</li>`).join('')}</ol>
            <dl>
                <div><dt>${esc(labels.source)}</dt><dd>${esc(entry.source)}</dd></div>
                <div><dt>${esc(labels.updated)}</dt><dd>${esc(entry.lastUpdated[lang])}</dd></div>
            </dl>
            <div class="ace-chatbot__answer-actions">
                ${guide}
                <div class="ace-chatbot__feedback">
                    <button class="${message.feedback === 'helpful' ? 'active' : ''}" type="button" data-action="feedback" data-id="${esc(message.id)}" data-value="helpful"><span aria-hidden="true">+</span>${esc(labels.helpful)}</button>
                    <button class="${message.feedback === 'not-helpful' ? 'active' : ''}" type="button" data-action="feedback" data-id="${esc(message.id)}" data-value="not-helpful"><span aria-hidden="true">−</span>${esc(labels.notHelpful)}</button>
                </div>
            </div>
            ${note}
        </div>`;
    } else {
        body = `<div class="ace-chatbot__simple-answer">
            <p>${esc(displayText)}</p>
            ${
                message.kind === 'fallback'
                    ? `<button type="button" data-action="support">${icon('person', 14)}${esc(labels.contact)}</button>`
                    : ''
            }
        </div>`;
    }

    return `<div class="ace-chatbot__message ace-chatbot__message--${message.sender}">${avatar}${body}</div>`;
}

function windowView(labels) {
    const { language, mode, messages, input } = state;
    const main =
        mode === 'staff'
            ? `<div class="ace-chatbot__staff-lock">
                <span>${icon('shield', 27)}</span>
                <strong>${esc(labels.staffLocked)}</strong>
                <p>${esc(labels.staffBody)}</p>
                <button type="button" data-action="mode" data-value="customer">${esc(labels.backToCustomer)}</button>
            </div>`
            : `<div class="ace-chatbot__messages" aria-live="polite">${messages.map((m) => messageView(m, labels)).join('')}</div>
            ${
                messages.length === 1
                    ? `<div class="ace-chatbot__suggestions">
                        <span>${esc(labels.suggestions)}</span>
                        ${suggestedQuestions[language]
                            .map((q, i) => `<button type="button" data-action="suggest" data-value="${esc(q)}"><span class="ace-chatbot__sq-icon">${icon(sqIcons[i % sqIcons.length], 18)}</span><span class="ace-chatbot__sq-text">${esc(q)}</span>${icon('chevron', 16)}</button>`)
                            .join('')}
                    </div>`
                    : ''
            }
            <form class="ace-chatbot__composer" data-form="composer">
                <label class="sr-only" for="ace-chatbot-input">${esc(labels.askLabel)}</label>
                <span class="ace-chatbot__composer-spark" aria-hidden="true">${icon('spark', 20)}</span>
                <input id="ace-chatbot-input" value="${esc(input)}" placeholder="${esc(labels.placeholder)}" autocomplete="off" />
                <button type="submit" aria-label="Send message"${input.trim() ? '' : ' disabled'}>${icon('send', 18)}</button>
            </form>`;

    return `<section class="ace-chatbot__window" role="dialog" aria-modal="false" aria-labelledby="ace-chatbot-title">
        <header class="ace-chatbot__header">
            <div class="ace-chatbot__identity">
                <span class="ace-chatbot__mascot">${robotWave()}<i class="ace-chatbot__bubble" aria-hidden="true"><b></b><b></b><b></b></i></span>
                <span>
                    <strong id="ace-chatbot-title">ACE AI Assistant</strong>
                    <small>${esc(labels.subtitle)}</small>
                </span>
            </div>
            <div class="ace-chatbot__header-actions">
                <button class="ace-chatbot__clear" type="button" data-action="clear">${esc(labels.clear)}</button>
                <button class="ace-chatbot__close" type="button" aria-label="Close ACE AI Assistant" data-action="toggle">${icon('x', 18)}</button>
            </div>
        </header>
        <div class="ace-chatbot__controls">
            <div class="ace-chatbot__language" aria-label="Language">
                <button class="${language === 'en' ? 'active' : ''}" type="button" data-action="language" data-value="en">EN</button>
                <button class="${language === 'ms' ? 'active' : ''}" type="button" data-action="language" data-value="ms">BM</button>
            </div>
        </div>
        ${main}
    </section>`;
}

function view() {
    const labels = chatLabels[state.language];
    const open = state.isOpen;
    return `${open ? windowView(labels) : ''}
    <div class="ace-chatbot__launcher-wrap">
        <span class="ace-chatbot__tooltip" role="tooltip">Ask ACE AI</span>
        <button class="ace-chatbot__launcher ${open ? 'ace-chatbot__launcher--open' : ''}" type="button" aria-label="${open ? 'Close ACE AI Assistant' : 'Ask ACE AI'}" aria-expanded="${open}" data-action="toggle">
            ${icon(open ? 'x' : 'chat', 27)}
            ${open ? '' : `<span class="ace-chatbot__launcher-spark">${icon('spark', 13)}</span>`}
        </button>
    </div>`;
}

const root = document.getElementById('ace-chatbot');

function render({ focusInput = false } = {}) {
    if (!root) return;
    const input = root.querySelector('#ace-chatbot-input');
    const hadFocus = focusInput || (input && document.activeElement === input);
    const caret = input ? input.selectionStart : null;

    root.innerHTML = view();

    if (hadFocus) {
        const fresh = root.querySelector('#ace-chatbot-input');
        if (fresh) {
            fresh.focus();
            const position = caret ?? fresh.value.length;
            fresh.setSelectionRange(position, position);
        }
    }
}

if (root) {
    root.addEventListener('click', (event) => {
        const target = event.target.closest('[data-action]');
        if (!target) return;
        const { action, value, id } = target.dataset;

        switch (action) {
            case 'toggle':
                state.isOpen = !state.isOpen;
                break;
            case 'clear':
                state.messages = [welcomeMessage()];
                state.lastEntryId = undefined;
                saveHistory();
                break;
            case 'mode':
                state.mode = value;
                break;
            case 'language':
                state.language = value;
                break;
            case 'suggest':
                addIntelligentResponse(value);
                saveHistory();
                break;
            case 'feedback':
                state.messages = state.messages.map((m) => (m.id === id ? { ...m, feedback: value } : m));
                saveHistory();
                break;
            case 'support':
                state.messages = [...state.messages, createMessage('assistant', '', 'support')];
                saveHistory();
                break;
            default:
                return;
        }
        render();
    });

    root.addEventListener('submit', (event) => {
        if (!event.target.matches('[data-form="composer"]')) return;
        event.preventDefault();
        const question = state.input.trim();
        if (!question) return;
        addIntelligentResponse(question);
        state.input = '';
        saveHistory();
        render({ focusInput: true });
    });

    // Typing only updates the stored text and the send button, so the field never loses focus.
    root.addEventListener('input', (event) => {
        if (event.target.id !== 'ace-chatbot-input') return;
        state.input = event.target.value;
        const send = root.querySelector('.ace-chatbot__composer button[type="submit"]');
        if (send) send.disabled = !state.input.trim();
    });

    window.addEventListener('keydown', (event) => {
        if (state.isOpen && event.key === 'Escape') {
            state.isOpen = false;
            render();
        }
    });

    render();
}
