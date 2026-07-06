<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimento</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .chat { background: rgba(255,255,255,.06); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; width: 100%; max-width: 500px; height: 600px; display: flex; flex-direction: column; overflow: hidden; }
        .header { padding: 1.25rem; border-bottom: 1px solid rgba(255,255,255,.08); }
        .header h1 { color: #fff; font-size: 1.1rem; }
        .header p { color: rgba(255,255,255,.5); font-size: .8rem; margin-top: .2rem; }
        .messages { flex: 1; overflow-y: auto; padding: 1rem; display: flex; flex-direction: column; gap: .75rem; }
        .msg { padding: .75rem 1rem; border-radius: 12px; max-width: 85%; line-height: 1.5; font-size: .9rem; }
        .user { background: #2563eb; color: #fff; align-self: flex-end; }
        .bot { background: rgba(255,255,255,.08); color: #e2e8f0; align-self: flex-start; }
        .input-area { display: flex; gap: .5rem; padding: 1rem; border-top: 1px solid rgba(255,255,255,.08); }
        .input-area input { flex: 1; padding: .75rem 1rem; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 12px; color: #fff; font-size: .9rem; outline: none; }
        .input-area input:focus { border-color: #3b82f6; }
        .input-area button { padding: .75rem 1.25rem; background: #2563eb; color: #fff; border: none; border-radius: 12px; cursor: pointer; font-weight: 600; }
        .input-area button:hover { background: #3b82f6; }
        .loading { text-align: center; color: rgba(255,255,255,.4); font-size: .85rem; padding: .5rem; }
    </style>
</head>
<body>
    <div class="chat">
        <div class="header">
            <h1>Atendimento</h1>
            <p>Como posso ajudar?</p>
        </div>
        <div class="messages" id="messages">
            <div class="msg bot">Olá! Como posso ajudar você hoje?</div>
        </div>
        <div class="input-area">
            <input type="text" id="input" placeholder="Digite sua mensagem..." autofocus>
            <button id="send">Enviar</button>
        </div>
    </div>

    <script>
        const input = document.getElementById('input');
        const send = document.getElementById('send');
        const messages = document.getElementById('messages');

        function addMsg(text, tipo) {
            const div = document.createElement('div');
            div.className = 'msg ' + tipo;
            div.textContent = text;
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
            return div;
        }

        async function enviar() {
            const msg = input.value.trim();
            if (!msg) return;

            addMsg(msg, 'user');
            input.value = '';
            const botDiv = addMsg('', 'bot');
            let buffer = '';

            try {
                const res = await fetch('/api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ mensagem: msg })
                });

                const reader = res.body.getReader();
                const decoder = new TextDecoder();

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;

                    buffer += decoder.decode(value, { stream: true });
                    const lines = buffer.split('\n');
                    buffer = lines.pop() || '';

                    for (const line of lines) {
                        if (line.startsWith('data: ')) {
                            const data = line.slice(6);
                            if (data === '[DONE]') continue;
                            try {
                                const parsed = JSON.parse(data);
                                const texto = parsed.candidates?.[0]?.content?.parts?.[0]?.text || parsed.erro || '';
                                botDiv.textContent += texto;
                                messages.scrollTop = messages.scrollHeight;
                            } catch {}
                        }
                    }
                }
            } catch {
                botDiv.textContent = 'Erro de conexão.';
            }
        }

        send.addEventListener('click', enviar);
        input.addEventListener('keydown', e => { if (e.key === 'Enter') enviar(); });
    </script>
</body>
</html>