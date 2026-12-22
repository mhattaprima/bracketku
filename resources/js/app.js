const initCopyButtons = () => {
    document.querySelectorAll('[data-copy-text]').forEach((button) => {
        button.addEventListener('click', async () => {
            const text = button.getAttribute('data-copy-text') || '';
            const labelEl = button.querySelector('[data-copy-label]');
            const original = labelEl ? labelEl.textContent : button.textContent;

            try {
                await navigator.clipboard.writeText(text);
                if (labelEl) {
                    labelEl.textContent = 'Link tersalin!';
                } else {
                    button.textContent = 'Link tersalin!';
                }
            } catch {
                window.prompt('Salin link turnamen:', text);
                return;
            }

            setTimeout(() => {
                if (labelEl) {
                    labelEl.textContent = original;
                } else {
                    button.textContent = original;
                }
            }, 2200);
        });
    });
};

const initPrintButtons = () => {
    document.querySelectorAll('[data-print-bracket]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });
};

const initParticipantFilter = () => {
    const input = document.querySelector('[data-participant-filter]');
    if (!input) return;

    const rows = Array.from(document.querySelectorAll('[data-participant-row]'));
    input.addEventListener('input', () => {
        const keyword = input.value.trim().toLowerCase();
        rows.forEach((row) => {
            const name = (row.getAttribute('data-participant-name') || '').toLowerCase();
            row.classList.toggle('hidden', keyword !== '' && !name.includes(keyword));
        });
    });
};

const initScoreModal = () => {
    const modal = document.getElementById('score-modal');
    if (!modal) return;

    const form = document.getElementById('score-modal-form');
    const titleEl = document.getElementById('score-modal-title');
    const team1Label = document.getElementById('score-team1-label');
    const team2Label = document.getElementById('score-team2-label');
    const score1Input = document.getElementById('score1-input');
    const score2Input = document.getElementById('score2-input');
    const errorBox = document.getElementById('score-modal-error');
    const submitBtn = document.getElementById('score-modal-submit');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const showError = (msg) => {
        errorBox.textContent = msg;
        errorBox.classList.remove('hidden');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        errorBox.classList.add('hidden');
        errorBox.textContent = '';
    };

    document.querySelectorAll('[data-open-score-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const action = trigger.getAttribute('data-action') || '';
            const roundLabel = trigger.getAttribute('data-round-label') || 'Match';
            const team1 = trigger.getAttribute('data-team1') || 'Tim 1';
            const team2 = trigger.getAttribute('data-team2') || 'Tim 2';

            form.setAttribute('action', action);
            titleEl.textContent = `Input Skor — ${roundLabel}`;
            team1Label.textContent = team1;
            team2Label.textContent = team2;
            score1Input.value = '';
            score2Input.value = '';
            errorBox.classList.add('hidden');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => score1Input.focus(), 50);
        });
    });

    modal.querySelectorAll('[data-close-score-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        errorBox.classList.add('hidden');

        const s1 = Number.parseInt(score1Input.value, 10);
        const s2 = Number.parseInt(score2Input.value, 10);

        if (Number.isNaN(s1) || Number.isNaN(s2) || s1 < 0 || s2 < 0) {
            showError('Skor harus berupa angka bulat 0 atau lebih.');
            return;
        }
        if (s1 === s2) {
            showError('Skor tidak boleh seri pada format eliminasi gugur.');
            return;
        }

        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ score1: s1, score2: s2 }),
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstFieldError = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
                showError(firstFieldError || payload?.message || 'Gagal menyimpan skor.');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
                return;
            }

            window.location.reload();
        } catch {
            showError('Koneksi gagal. Silakan coba lagi.');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initCopyButtons();
    initPrintButtons();
    initParticipantFilter();
    initScoreModal();
});
