/*
 * Real words only: the browser copy of App\Rules\MeaningfulDescription::problemCode().
 * `rules` comes from MeaningfulDescription::clientConfig() or ReadableText::clientConfig()
 * (limits, word lists and messages), so the PHP rule stays the single source of truth and
 * the server always checks again.
 *
 *   window.cpTextProblem(text, rules)  -> message string, or '' when the text is fine
 *   <input data-readable-rules='{...}'> -> checked on submit with the browser's validation bubble
 */
function cpTextProblem(text, rules) {
    const M = rules.messages;
    const t = String(text ?? '').replace(/\s+/gu, ' ').trim();
    const lower = t.toLowerCase();
    if (!t) return '';
    if (/(https?:\/\/|www\.)/i.test(t)) return M.link;
    if (rules.blockedPhrases.some((p) => lower.includes(p))) return M.rude;
    const all = lower.match(/\p{L}+/gu) || [];
    if (all.some((w) => rules.blockedWords.includes(w))) return M.rude;
    if (rules.testPhrases.some((p) => lower.includes(p))) return M.test;
    if (/(\p{L})\1{3,}/u.test(lower)) return M.stretched;
    const words = all.filter((w) => [...w].length >= 2);
    if (words.length < rules.minWords) return M.too_few_words;
    const letters = (t.match(/\p{L}/gu) || []).length;
    if (letters / Math.max(1, [...t.replace(/\s/gu, '')].length) < rules.minLetterShare) return M.symbols;
    const plainOf = (w) => w.normalize('NFD').replace(/[̀-ͯ]/g, '');
    // Mashing that still has vowels ("asdasd", "ababab", "asdfgh"): one such word fails the text.
    const isMashed = (w) => {
        const plain = plainOf(w);
        const chars = [...plain];
        if (chars.length >= 6 && /^(\p{L}{2,4})+$/u.test(plain)) return true;
        if (chars.length >= 5 && new Set(chars).size <= 2) return true;
        const backwards = chars.reverse().join('');
        return (rules.keyboardRuns || []).some((run) => plain.includes(run) || backwards.includes(run));
    };
    if (words.some(isMashed)) return M.gibberish;
    const isJunk = (w) => {
        if (rules.placeholderWords.includes(w)) return true;
        const plain = plainOf(w);
        if ([...plain].length >= 5 && !/[aeiouy]/.test(plain)) return true;
        return /[bcdfghjklmnpqrstvwxz]{6,}/.test(plain);
    };
    if (words.filter(isJunk).length / words.length > rules.maxJunkShare) return M.gibberish;
    if (words.length >= 4 && new Set(words).size / words.length < rules.minUniqueShare) return M.repeated;
    return '';
}

window.cpTextProblem = cpTextProblem;

// Fields marked with data-readable-rules: block the submit and show the message in the
// browser's own validation bubble (interactions.js skips forms whose submit was prevented).
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    for (const field of form.querySelectorAll('[data-readable-rules]')) {
        let rules;
        try {
            rules = JSON.parse(field.dataset.readableRules);
        } catch (e) {
            continue;
        }
        const problem = cpTextProblem(field.value, rules);
        field.setCustomValidity(problem);
        if (problem) {
            event.preventDefault();
            field.reportValidity();
            field.focus();
            return;
        }
    }
}, true);

document.addEventListener('input', (event) => {
    const field = event.target;
    if (field instanceof HTMLElement && field.hasAttribute('data-readable-rules')) field.setCustomValidity('');
});
