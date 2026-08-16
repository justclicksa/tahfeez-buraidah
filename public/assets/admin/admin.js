function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}

// معاينة الصورة قبل الرفع
document.addEventListener('change', function (e) {
    if (e.target.matches('input[type="file"][data-preview]')) {
        const input = e.target;
        const target = document.getElementById(input.dataset.preview);
        if (target && input.files && input.files[0]) {
            const file = input.files[0];
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = ev => { target.innerHTML = '<img src="' + ev.target.result + '">'; };
                reader.readAsDataURL(file);
            } else {
                target.innerHTML = '<span class="form-hint">' + file.name + '</span>';
            }
        }
    }
});

// المكررات (repeater) لإضافة/حذف صفوف
function repeaterAdd(name) {
    const container = document.getElementById('repeater-' + name);
    const tpl = document.getElementById('repeater-tpl-' + name);
    if (!container || !tpl) return;
    const idx = container.children.length;
    const html = tpl.innerHTML.replace(/__INDEX__/g, idx);
    const div = document.createElement('div');
    div.className = 'repeater-row';
    div.innerHTML = html;
    container.appendChild(div);
}

function repeaterRemove(btn) {
    const row = btn.closest('.repeater-row');
    if (row) row.remove();
}

// تأكيد الحذف
document.addEventListener('submit', function (e) {
    if (e.target.matches('form[data-confirm]')) {
        if (!confirm(e.target.dataset.confirm)) {
            e.preventDefault();
        }
    }
});

// نسخ النص (لأرقام الحسابات في الواجهة، يُعاد استخدامه عند الحاجة)
function copyText(text, el) {
    navigator.clipboard.writeText(text).then(() => {
        if (el) {
            const old = el.innerHTML;
            el.innerHTML = '<i class="fa-solid fa-check"></i>';
            setTimeout(() => { el.innerHTML = old; }, 1200);
        }
    });
}
