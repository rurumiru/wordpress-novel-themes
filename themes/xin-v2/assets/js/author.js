/**
 * XIN-V2 — кабинет автора: счётчик слов и поля раннего доступа.
 */
(function () {
	'use strict';

	var doc = document;
	    { const search = doc.querySelector('[data-xv-work-search]');
    if (search) {
        const tabs = doc.querySelectorAll('[data-work-state]');
        const works = doc.querySelectorAll('.xv-work');
        let state = '';
        function filter() {
            const term = search.value.toLocaleLowerCase().trim();
            let shown = 0;
            works.forEach(work => {
                work.hidden = (state && work.dataset.state !== state) || !work.querySelector('.xv-work-title').textContent.toLocaleLowerCase().includes(term);
                if (!work.hidden) shown++;
            });
            doc.querySelector('[data-work-empty]').hidden = shown > 0;
        }
        search.addEventListener('input',filter);
        tabs.forEach(tab => tab.addEventListener('click',() => {
            state = tab.dataset.workState;
            tabs.forEach(item => item.setAttribute('aria-pressed',String(tab===item)));
            filter();
        }));
    }
    const form = doc.querySelector('.creator-form');
    if (form) {
        const profile = form.querySelector('.creator-preview');
        const book = form.querySelector('.creator-book');
        const file = form.querySelector('input[type=file]');
        const portrait = form.querySelector('.creator-portrait');
        const original = portrait?.firstElementChild;
        const cover = book?.querySelector('img');
        const source = cover?.getAttribute('src');
        let url;
        function update() {
            const input = key => form.elements.namedItem(key)?.value.trim() || '';
            if (profile) {
                profile.dataset.scene = input('creator_theme');
                const name = profile.querySelector('[data-name]');
                name.textContent = input('xv_pen_name') || name.dataset.default;
                profile.querySelector('[data-tagline]').textContent = input('xv_tagline');
                if (url && !form.elements.drop_avatar?.checked) {
                    const image = new Image();
                    image.alt = '';
                    image.src = url;
                    portrait.replaceChildren(image);
                } else if (original) portrait.replaceChildren(original);
            }
            if (book) {
                const title = book.querySelector('[data-title]');
                title.textContent = input('title') || title.dataset.default;
                book.querySelector('[data-credit]').textContent = [input('author_name'),input('translator')].filter(Boolean).join(' · ');
                book.querySelector('[data-summary]').textContent = input('summary') || input('description').replace(/<[^>]*>/g,' ');
                const src = url || (!form.elements.remove_cover?.checked && source);
                cover.hidden = !src;
                if (src) cover.src = src;
            }
        }
        file?.addEventListener('change',() => {
            if (url) URL.revokeObjectURL(url);
            url = file.files[0] ? URL.createObjectURL(file.files[0]) : '';
            update();
        });
        form.addEventListener('input',update);
        update();
    }
}
    const writer = doc.querySelector('[data-manuscript]');
    if (writer) {
        const id = writer.dataset.manuscript;
        const field = doc.getElementById(id);
        const wrap = writer.querySelector('.wp-editor-wrap');
        const proof = writer.querySelector('.xv-proof');
        const toggle = writer.querySelector('[data-proof]');
        const previewLabel = toggle.textContent;
        const words = writer.querySelector('[data-xv-count-out]');
        const active = () => window.tinymce?.get(id);
        function refresh(sync = true) {
            const editor = active();
            if (sync && editor?.initialized && !editor.isHidden()) editor.save();
            const text = field.value.replace(/<[^>]*>/g,' ').replace(/&nbsp;/gi,' ').trim();
            const count = text ? text.split(/\s+/).length : 0;
            words.textContent = (window.xvData?.i18n?.wordCount || '%1$s words · %2$s min')
                .replace('%1$s',count.toLocaleString(doc.documentElement.lang || 'en'))
                .replace('%2$s',Math.max(1,Math.round(count/180)));
        }
        let timer;
        function connect(editor) {
            if (editor.id !== id || editor.xvConnected) return;
            editor.xvConnected = true;
            editor.on('input change undo redo',()=>{
                dirty = true;
                clearTimeout(timer);
                timer = setTimeout(()=>{
                    refresh();
                    field.dispatchEvent(new Event('input',{bubbles:true}));
                },160);
            });
        }
        if (window.jQuery) window.jQuery(doc).on('tinymce-editor-init',(_,editor)=>connect(editor));
        window.addEventListener('load',()=>{if(active()) connect(active());refresh();});
        if(active()) connect(active());
        field.addEventListener('input',()=>refresh(false));
        field.form.addEventListener('submit',()=>{clearTimeout(timer);refresh();},true);
        toggle.addEventListener('click',()=>{
            const show = proof.hidden;
            if (show) {
                refresh();
                const html = window.switchEditors?.wpautop ? window.switchEditors.wpautop(field.value) : field.value;
                proof.srcdoc = '<meta http-equiv="Content-Security-Policy" content="default-src &apos;none&apos;; style-src &apos;unsafe-inline&apos;"><style>body{font:18px/1.8 Georgia,serif;padding:12px 5%;max-width:680px;margin:auto;color:#252436;overflow-wrap:anywhere}blockquote{border-left:3px solid #8a71dc;padding-left:16px;margin-left:0}</style>' + html;
            }
            wrap.hidden = show;
            proof.hidden = !show;
            toggle.textContent = show ? toggle.dataset.editLabel : previewLabel;
            toggle.setAttribute('aria-pressed',String(show));
        });
        refresh();
    }
var status = doc.querySelector('[data-xv-status]');
	var when = doc.querySelector('[data-xv-when]');

	if (status && when) {
		status.addEventListener('change', function () {
			when.hidden = status.value !== 'future';
		});
	}

	var lock = doc.querySelector('[data-xv-lock]');
	var lockFields = doc.querySelector('[data-xv-lock-fields]');

	if (lock && lockFields) {
		lock.addEventListener('change', function () {
			lockFields.hidden = !lock.checked;
		});
	}

	/* ── Защита от потери текста ────────────────────────────── */

	var form = doc.querySelector('.xv-form');

	if (form) {
		var dirty = false;

		form.addEventListener('input', function () { dirty = true; });
		form.addEventListener('submit', function () { dirty = false; });

		window.addEventListener('beforeunload', function (event) {
			if (!dirty) { return; }

			event.preventDefault();
			event.returnValue = '';
		});
	}
})();

(() => {
    const search=document.querySelector('.xi-find-chapter');
    if (!search) return;
    const rows=document.querySelectorAll('.xi-desk .xv-toc-row');
    search.addEventListener('input',()=>{
        const term=search.value.trim().toLocaleLowerCase();
        let count=0;
        rows.forEach(row=>{
            const value=['.xv-toc-num','.xv-toc-title'].map(sel=>row.querySelector(sel)?.textContent.trim()).join(' ');
            row.hidden=!value.toLocaleLowerCase().includes(term);
            if(!row.hidden) count++;
        });
        document.querySelector('[data-no-chapters]').hidden=count>0;
    });
})();
