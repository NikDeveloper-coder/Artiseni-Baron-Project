
const el = (id) => document.getElementById(id);

const titleInput = el('titleInput');
const descInput = el('descInput');

const titleColorPicker = el('titleColorPicker');
const titleColorHex = el('titleColorHex');

const textColorPicker = el('textColorPicker');
const textColorHex = el('textColorHex');

const bgType = el('bgType');
const bgColorWrap = el('bgColorWrap');
const bgImageWrap = el('bgImageWrap');

const bgColorPicker = el('bgColorPicker');
const bgColorHex = el('bgColorHex');
const bgImageInput = el('bgImageInput');

const previewBox = el('previewBox');
const previewTitle = el('previewTitle');
const previewDesc = el('previewDesc');
const previewLine = el('previewLine');

const previewTitleText = el('previewTitleText');
const previewTitleColorText = el('previewTitleColorText');
const previewTextColorText = el('previewTextColorText');
const previewBgText = el('previewBgText');

const initial = {
    title: titleInput.value,
    desc: descInput.value,
    titleColor: titleColorHex.value,
    textColor: textColorHex.value,
    bgType: bgType.value,
    bgColor: bgColorHex.value,
    bgImage: bgImageInput ? bgImageInput.value : ''
};

function isHexColor(v) {
    return /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test((v || '').trim());
}

function setBgTypeUI() {
    if (bgType.value === 'color') {
        bgColorWrap.classList.remove('hidden');
        bgImageWrap.classList.add('hidden');

        // Only one field submits: section_bg
        bgColorHex.name = 'section_bg';
        if (bgImageInput) bgImageInput.name = '';
    } else {
        bgColorWrap.classList.add('hidden');
        bgImageWrap.classList.remove('hidden');

        if (bgImageInput) bgImageInput.name = 'section_bg';
        bgColorHex.name = '';
    }
    applyPreview();
}

function applyPreview() {
    const title = titleInput.value || 'What To Expect';
    const desc = descInput.value || '';

    previewTitle.textContent = title;
    previewDesc.textContent = desc;

    // Title color
    const tc = titleColorHex.value.trim();
    if (isHexColor(tc)) {
        previewTitle.style.color = tc;
        previewLine.style.background = tc;
        titleColorPicker.value = tc;
    }
    previewTitleColorText.textContent = tc || '(empty)';

    // Text color
    const txc = textColorHex.value.trim();
    if (isHexColor(txc)) {
        previewDesc.style.color = txc;
        textColorPicker.value = txc;
    }
    previewTextColorText.textContent = txc || '(empty)';

    // Background
    if (bgType.value === 'color') {
        const bg = bgColorHex.value.trim();
        previewBgText.textContent = bg || '(empty)';
        if (isHexColor(bg)) {
            previewBox.style.backgroundImage = '';
            previewBox.style.background = bg;
            bgColorPicker.value = bg;
        }
    } else {
        const url = (bgImageInput ? bgImageInput.value.trim() : '');
        previewBgText.textContent = url || '(empty)';

        if (url) {
            previewBox.style.background = '';
            previewBox.style.backgroundImage = `url('${url.replaceAll("'", "\\'")}')`;
            previewBox.style.backgroundSize = 'cover';
            previewBox.style.backgroundPosition = 'center';
        } else {
            previewBox.style.backgroundImage = '';
            previewBox.style.background = '#1e1b7b';
        }
    }

    previewTitleText.textContent = title;
}

// Sync pickers <-> hex
titleColorPicker.addEventListener('input', () => { titleColorHex.value = titleColorPicker.value; applyPreview(); });
titleColorHex.addEventListener('input', () => { if (isHexColor(titleColorHex.value)) titleColorPicker.value = titleColorHex.value; applyPreview(); });

textColorPicker.addEventListener('input', () => { textColorHex.value = textColorPicker.value; applyPreview(); });
textColorHex.addEventListener('input', () => { if (isHexColor(textColorHex.value)) textColorPicker.value = textColorHex.value; applyPreview(); });

bgColorPicker.addEventListener('input', () => { bgColorHex.value = bgColorPicker.value; applyPreview(); });
bgColorHex.addEventListener('input', () => { if (isHexColor(bgColorHex.value)) bgColorPicker.value = bgColorHex.value; applyPreview(); });

if (bgImageInput) bgImageInput.addEventListener('input', applyPreview);

titleInput.addEventListener('input', applyPreview);
descInput.addEventListener('input', applyPreview);

bgType.addEventListener('change', setBgTypeUI);

// Copy helper
function showToast(msg) {
    const toast = el('toast');
    const toastText = el('toastText');
    if (!toast || !toastText) return;
    toastText.textContent = msg;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 1200);
}

function copyValue(id) {
    const input = el(id);
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value || '').then(() => showToast('Copied!'));
}
window.copyValue = copyValue;

// Reset
function resetPreview() {
    titleInput.value = initial.title;
    descInput.value = initial.desc;

    titleColorHex.value = initial.titleColor;
    if (isHexColor(initial.titleColor)) titleColorPicker.value = initial.titleColor;

    textColorHex.value = initial.textColor;
    if (isHexColor(initial.textColor)) textColorPicker.value = initial.textColor;

    bgType.value = initial.bgType;

    bgColorHex.value = initial.bgColor;
    if (isHexColor(initial.bgColor)) bgColorPicker.value = initial.bgColor;

    if (bgImageInput) bgImageInput.value = initial.bgImage;

    setBgTypeUI();
    showToast('Reset done');
}
window.resetPreview = resetPreview;

// init
setBgTypeUI();
applyPreview();

