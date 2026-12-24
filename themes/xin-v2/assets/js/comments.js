/**
 * XIN-V2 — обсуждения: отправка без перезагрузки, ответы, отметки.
 */
(function () {
	'use strict';

	/* Подписи приходят из темы переведёнными: зашитая в скрипт строка
	   остаётся русской на любом языке сайта. */
	function say(key) {
		var dict = (window.xvData && window.xvData.i18n) || {};
		return dict[key] || '';
	}


	var root = document.querySelector('[data-xv-comments]');

	if (!root || !window.xvData) { return; }

	var postId = parseInt(root.getAttribute('data-xv-comments'), 10);
	var list = root.querySelector('[data-xv-cmt-list]');
	var counter = root.querySelector('[data-xv-comments-count]');

	function send(path, body) {
		return fetch(xvData.root + path, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': xvData.nonce },
			body: JSON.stringify(body)
		}).then(function (response) {
			return response.json().then(function (data) {
				if (!response.ok) { throw new Error(data.message || xvData.i18n.error); }
				return data;
			});
		});
	}

	function note(form, text, isError) {
		var box = form.querySelector('[data-xv-cmt-note]');
		if (!box) { return; }

		box.textContent = text || '';
		box.classList.toggle('is-error', !!isError);
	}

	function setCount(value) {
		if (counter) { counter.textContent = Number(value).toLocaleString(document.documentElement.lang || 'en'); }
	}

	/* ── Отправка ───────────────────────────────────────────── */

	function decorate(form) {
        const input = form.querySelector('textarea');
        const foot = form.querySelector('.xv-cmt-form-foot');
        const note = form.querySelector('[data-xv-cmt-note]');
        note.setAttribute('role','status');
        const count = document.createElement('span');
        count.className = 'xv-cmt-length';
        foot.insertBefore(count,foot.querySelector('button'));
        function update(){
            const size = Array.from(input.value).length;
            count.textContent = size + ' / 4000';
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight+3,320)+'px';
        }
        input.addEventListener('input',update);
        input.addEventListener('keydown',event=>{
            if ((event.ctrlKey || event.metaKey) && event.key==='Enter' && !event.isComposing) {
                event.preventDefault();
                form.requestSubmit();
            }
        });
        if (form.dataset.parent) {
            input.setAttribute('aria-label',say('replyPlaceholder'));
            const cancel = document.createElement('button');
            cancel.type='button';
            cancel.className='xv-cmt-act';
            cancel.textContent=root.dataset.cancel;
            cancel.onclick=()=>form.remove();
            foot.insertBefore(cancel,foot.querySelector('button'));
        }
        update();
    }
    root.querySelectorAll('[data-xv-cmt-form]').forEach(decorate);
    function actionError(button,error) {
        const host = button.closest('.xv-cmt-body');
        let alert = host.querySelector('[role=alert]');
        if (!alert) {
            alert=document.createElement('p');
            alert.setAttribute('role','alert');
            host.appendChild(alert);
        }
        alert.textContent=error.message || say('error');
    }
    function submit(form, parent) {
		var field = form.querySelector('textarea');
		var text = field.value.trim();

		if (!text) {
			note(form, say('sayMore'), true);
			field.focus();
			return;
		}

		var button = form.querySelector('button[type="submit"]');
		if (button.disabled) return;
        field.readOnly = true;
        button.disabled = true;
		note(form, say('sending'));

		send('comment', { post: postId, parent: parent || 0, text: text })
			.then(function (data) {
				// Премодерация: реплики в ленте ещё нет, и делать вид, что
				// она опубликована, нельзя.
				if (data.held) {
					field.value = '';
					note(form, say('held'));
					return;
				}

				var box = document.createElement('div');
				box.innerHTML = data.html.trim();
				var card = box.firstElementChild;

				if (data.parent) {
					var thread = root.querySelector('[data-xv-cmt-thread="' + data.parent + '"]');
					var children = thread && thread.querySelector('[data-xv-cmt-children]');

					if (children) { children.appendChild(card); }

					form.remove();
				} else {
					var empty = list.querySelector('.xv-cmt-empty');
					if (empty) { empty.remove(); }

					var thread2 = document.createElement('div');
					thread2.className = 'xv-cmt-thread';
					thread2.setAttribute('data-xv-cmt-thread', data.id);
					thread2.appendChild(card);

					var kids = document.createElement('div');
					kids.className = 'xv-cmt-children';
					kids.setAttribute('data-xv-cmt-children', '');
					thread2.appendChild(kids);

					if (root.dataset.order==='old') list.appendChild(thread2); else list.prepend(thread2);

					field.value = '';
					note(form, say('posted'));
					setTimeout(function () { note(form, ''); }, 2500);
				}

				setCount(data.count);
			})
			.catch(function (error) { note(form, error.message, true); })
			.finally(function () { button.disabled = false; field.readOnly=false; field.dispatchEvent(new Event('input')); });
	}

	root.addEventListener('submit', function (event) {
		var form = event.target.closest('[data-xv-cmt-form]');
		if (!form) { return; }

		event.preventDefault();
		submit(form, parseInt(form.getAttribute('data-parent'), 10) || 0);
	});

	/* ── Ответ ──────────────────────────────────────────────── */

	root.addEventListener('click', function (event) {
		var reply = event.target.closest('[data-xv-cmt-reply]');

		if (reply) {
			var id = reply.getAttribute('data-xv-cmt-reply');
			var thread = root.querySelector('[data-xv-cmt-thread="' + id + '"]');
			var existing = thread.querySelector('[data-xv-cmt-form]');

			if (existing) {
				existing.remove();
				return;
			}

			if (!xvData.loggedIn) {
				window.location.href = root.dataset.login;
				return;
			}

			var form = document.createElement('form');
			form.className = 'xv-cmt-form is-reply';
			form.setAttribute('data-xv-cmt-form', '');
			form.setAttribute('data-parent', id);
			form.innerHTML =
				'<div class="xv-cmt-form-body">' +
				'<textarea class="xv-textarea" rows="2" placeholder="' + ((window.xvData && window.xvData.i18n.replyPlaceholder) || 'Your reply…') + '" required></textarea>' +
				'<div class="xv-cmt-form-foot">' +
				'<span class="xv-cmt-form-note" data-xv-cmt-note></span>' +
				'<button type="submit" class="xv-btn primary sm">' + ((window.xvData && window.xvData.i18n.reply) || 'Reply') + '</button>' +
				'</div></div>';

			thread.querySelector('[data-xv-cmt-children]').appendChild(form);
			decorate(form);
            form.querySelector('textarea').focus();
			return;
		}

		/* ── Отметка «полезно» ──────────────────────────────── */

		var like = event.target.closest('[data-xv-cmt-like]');

		if (like) {
			if (!xvData.loggedIn) {
				window.location.href = root.dataset.login;
				return;
			}

			like.disabled = true;

			send('comment/like', { comment: parseInt(like.getAttribute('data-xv-cmt-like'), 10) })
				.then(function (data) {
					like.classList.toggle('is-on', data.on);
					like.setAttribute('aria-pressed', data.on ? 'true' : 'false');

					var out = like.querySelector('[data-xv-cmt-likes]');
					if (out) { out.textContent = data.likes; }
				})
				.catch(function (error) {actionError(like,error);})
				.finally(function () { like.disabled = false; });

			return;
		}

		/* ── Удаление ───────────────────────────────────────── */

		var remove = event.target.closest('[data-xv-cmt-delete]');

		if (remove) {
			if (!remove.dataset.confirmed) {
                const prompt = document.createElement('span');
                prompt.className='xv-cmt-confirm';
                prompt.textContent=say('dropAsk');
                const yes=document.createElement('button');
                const no=document.createElement('button');
                yes.type=no.type='button';
                yes.textContent=remove.textContent.trim();
                no.textContent=root.dataset.cancel;
                no.onclick=()=>{prompt.remove();remove.hidden=false;remove.focus();};
                yes.onclick=()=>{prompt.remove();remove.hidden=false;remove.dataset.confirmed='1';remove.click();};
                prompt.append(yes,no);
                remove.after(prompt);
                remove.hidden=true;
                no.focus();
                return;
            }
            delete remove.dataset.confirmed;

			var commentId = parseInt(remove.getAttribute('data-xv-cmt-delete'), 10);
			remove.disabled = true;

			send('comment/delete', { comment: commentId })
				.then(function (data) {
					var card = root.querySelector('[data-xv-cmt="' + commentId + '"]');
					var thread = root.querySelector('[data-xv-cmt-thread="' + commentId + '"]');

					if (thread) {
						if (thread.querySelector('.xv-cmt-children .xv-cmt')) {window.location.reload();return;}
                        thread.remove();
					} else if (card) {
						card.remove();
					}

					setCount(data.count);

					if (!list.querySelector('.xv-cmt')) {
						var empty = document.createElement('p');
						empty.className = 'xv-cmt-empty';
						empty.textContent = say('quiet');
						list.appendChild(empty);
					}
				})
				.catch(function (error) { remove.disabled = false;actionError(remove,error); });
		}
	});
})();
