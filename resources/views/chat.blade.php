<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body{font-family:Arial,Helvetica,sans-serif;padding:16px}
        #log{border:1px solid #ddd;padding:12px;height:300px;overflow:auto;background:#fafafa}
        .line{margin:6px 0}
        .role-user{color:#0b63d6}
        .role-bot{color:#22863a}
    </style>
</head>
<body>
    <h3>Chatbot</h3>
    <div id="log">Memuat riwayat...</div>
    <form id="form">
        <input id="message" autocomplete="off" style="width:70%" placeholder="Tulis pesan...">
        <button type="submit">Kirim</button>
    </form>

    <script>
        const token = document.querySelector('meta[name=csrf-token]').getAttribute('content');

        async function fetchHistory(){
            const res = await fetch('{{ route('chat.history') }}', {headers:{'Accept':'application/json'}});
            const data = await res.json();
            const log = document.getElementById('log');
            log.innerHTML = '';
            (data.history||[]).forEach(item=>{
                const el = document.createElement('div');
                el.className = 'line role-' + item.role;
                el.textContent = item.time + ' [' + item.role + '] ' + item.message;
                log.appendChild(el);
            });
            log.scrollTop = log.scrollHeight;
        }

        document.getElementById('form').addEventListener('submit', async function(e){
            e.preventDefault();
            const input = document.getElementById('message');
            const msg = input.value.trim();
            if(!msg) return;
            const res = await fetch('{{ route('chat.send') }}', {
                method:'POST',
                headers:{'Content-Type':'application/json','X-CSRF-TOKEN': token,'Accept':'application/json'},
                body: JSON.stringify({message: msg})
            });
            const data = await res.json();
            input.value = '';
            await fetchHistory();
        });

        // initial load
        fetchHistory();
        // poll every 5s to update
        setInterval(fetchHistory, 5000);
    </script>
</body>
</html>
