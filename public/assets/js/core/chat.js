/* RAM LAB · canal de mensajes entre participantes
   Solo se activa en juegos que declaran "chat" en su manifiesto. Consulta cada 2 s mientras la
   conversación está abierta y cada 5 s mientras está cerrada. Los mensajes se muestran con la letra
   anónima de cada integrante (A, B, C…). */
(function () {
  'use strict';
  var box = document.querySelector('[data-chat]');
  if (!box) { return; }
  var RL = window.RL, url = box.dataset.chatUrl;
  var list = box.querySelector('[data-chat-list]'), form = box.querySelector('[data-chat-form]'), input = box.querySelector('[data-chat-input]');
  var title = box.querySelector('[data-chat-title]'), who = box.querySelector('[data-chat-who]'), err = box.querySelector('[data-chat-err]');
  var last = 0, room = '', open = false, timer = null, sending = false;

  function add(m) {
    var d = document.createElement('div');
    d.className = 'chatmsg' + (m.mine ? ' mine' : '');
    d.innerHTML = '<span class="chatwho">' + (m.mine ? 'Usted' : 'Integrante ' + RL.esc(m.from)) + '</span><span class="chatbody">' + RL.esc(m.body) + '</span>';
    list.appendChild(d);
  }
  function poll() {
    clearTimeout(timer);
    RL.api('GET', url + '?after=' + last).then(function (r) {
      var d = r.data || {};
      if (!d.open) {
        if (open) { box.hidden = true; open = false; }
        timer = setTimeout(poll, 5000); return;
      }
      if (d.room !== room) { room = d.room; last = 0; list.innerHTML = ''; if (d.messages && d.messages.length && d.messages[0].id > 0) { /* nueva sala */ } }
      if (!open) { box.hidden = false; open = true; }
      title.textContent = d.title || 'Conversación';
      who.textContent = 'Usted es el integrante ' + (d.me || '?') + ' · ' + (d.members || []).length + ' en la conversación';
      var near = list.scrollHeight - list.scrollTop - list.clientHeight < 60;
      (d.messages || []).forEach(function (m) { if (m.id > last) { add(m); last = m.id; } });
      if (near || (d.messages || []).some(function (m) { return m.mine; })) { list.scrollTop = list.scrollHeight; }
      timer = setTimeout(poll, 2000);
    }).catch(function () { timer = setTimeout(poll, 5000); });
  }
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var t = input.value.trim();
    if (!t || sending) { return; }
    sending = true; err.textContent = '';
    RL.api('POST', url, { body: t }).then(function (r) {
      sending = false;
      if (r.status >= 400 || !(r.data || {}).ok) { err.textContent = (r.data && (r.data.error || r.data.message)) || 'No se pudo enviar.'; return; }
      input.value = ''; poll();
    }).catch(function () { sending = false; err.textContent = 'Sin conexión. Intente de nuevo.'; });
  });
  poll();
})();
