const canUseCustomCursor = window.matchMedia('(pointer: fine) and (prefers-reduced-motion: no-preference)').matches;

if (canUseCustomCursor) {
    const dot = document.createElement('span');
    const ring = document.createElement('span');
    dot.className = 'custom-cursor-dot';
    ring.className = 'custom-cursor-ring';
    document.body.append(dot, ring);
    document.documentElement.classList.add('has-custom-cursor');

    let pointerX = -100;
    let pointerY = -100;
    let ringX = pointerX;
    let ringY = pointerY;
    let isOverInteractive = false;

    window.addEventListener('pointermove', (event) => {
        pointerX = event.clientX;
        pointerY = event.clientY;
        dot.style.transform = `translate3d(${pointerX}px, ${pointerY}px, 0)`;
        document.documentElement.classList.add('cursor-visible');
    });

    document.addEventListener('pointerover', (event) => {
        isOverInteractive = Boolean(event.target.closest('a, button, input, select, textarea, summary, [role="button"]'));
    });

    document.addEventListener('pointerout', (event) => {
        if (event.relatedTarget instanceof Element) {
            isOverInteractive = Boolean(event.relatedTarget.closest('a, button, input, select, textarea, summary, [role="button"]'));
        } else {
            isOverInteractive = false;
        }
    });

    const animateRing = () => {
        ringX += (pointerX - ringX) * 0.16;
        ringY += (pointerY - ringY) * 0.16;
        const distance = Math.hypot(pointerX - ringX, pointerY - ringY);
        const scale = isOverInteractive ? 1.45 : Math.max(0.42, 1 - distance / 420);

        ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) scale(${scale})`;
        requestAnimationFrame(animateRing);
    };

    animateRing();
}

const chatResponses = {
    work: "I'm a full-stack developer who focuses primarily on back-end development, especially with Laravel and database-driven applications.",
    technology: "I mainly work with Laravel, PHP, JavaScript, Tailwind CSS, databases, and machine learning concepts.",
    interest: "Outside of tech, I enjoy playing chess, taking photos, and occasionally sketching.",
};

const chat = document.querySelector('[data-ask-nusvaa]');

if (chat) {
    const form = chat.querySelector('[data-chat-form]');
    const input = chat.querySelector('[data-chat-input]');
    const messages = chat.querySelector('[data-chat-messages]');

    const scrollMessages = () => {
        messages.scrollTop = messages.scrollHeight;
    };

    const addMessage = (text, isUser = false) => {
        const row = document.createElement('div');
        row.className = 'flex items-start gap-3';

        const prefix = document.createElement('span');
        prefix.className = isUser
            ? 'mt-0.5 font-mono text-paper/50'
            : 'mt-0.5 font-mono text-crimson';
        prefix.textContent = isUser ? '$' : '>';

        const message = document.createElement('p');
        message.className = 'max-w-2xl text-base leading-relaxed text-paper/90 sm:text-lg';
        message.textContent = text;

        row.append(prefix, message);
        messages.append(row);
        scrollMessages();
    };

    const getResponse = (question) => {
        const normalized = question.toLowerCase();

        if (normalized.includes('tech') || normalized.includes('technolog') || normalized.includes('stack')) {
            return chatResponses.technology;
        }

        if (normalized.includes('outside') || normalized.includes('hobby') || normalized.includes('enjoy')) {
            return chatResponses.interest;
        }

        if (normalized.includes('work') || normalized.includes('do') || normalized.includes('develop')) {
            return chatResponses.work;
        }

        return "That's a great question. I would be happy to talk about web development, back-end engineering, machine learning, or anything else in my portfolio.";
    };

    const askQuestion = (question) => {
        const trimmedQuestion = question.trim();

        if (!trimmedQuestion) {
            input.focus();
            return;
        }

        addMessage(trimmedQuestion, true);
        input.value = '';
        input.disabled = true;

        window.setTimeout(() => {
            addMessage(getResponse(trimmedQuestion));
            input.disabled = false;
            input.focus();
        }, 420);
    };

    chat.querySelectorAll('[data-question]').forEach((button) => {
        button.addEventListener('click', () => {
            askQuestion(button.dataset.question);
        });
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        askQuestion(input.value);
    });
}
