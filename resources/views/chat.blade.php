<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesan lewat chat</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --latar: #dfe7e3;
            --kertas: #fbfcfb;
            --balon: #fff;
            --teks: #13241f;
            --utama: #0d5c4d;
            --garis: #dce4e0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            height: 100dvh;
            display: flex;
            justify-content: center;
            background: var(--latar);
            color: var(--teks);
            font: 15px/1.6 "Geist", system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        main {
            width: 100%;
            max-width: 720px;
            min-height: 0;
            display: flex;
            flex-direction: column;
            background: var(--kertas);
            overflow: hidden;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: var(--balon);
            border-bottom: 1px solid var(--garis);
        }

        h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: -.02em;
        }

        #box {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pesan {
            flex-shrink: 0;
            max-width: 82%;
            padding: 10px 15px;
            border-radius: 18px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .ai {
            align-self: flex-start;
            background: var(--balon);
            border: 1px solid var(--garis);
            border-bottom-left-radius: 5px;
        }

        .saya {
            align-self: flex-end;
            background: var(--utama);
            color: #fff;
            border-bottom-right-radius: 5px;
        }

        .gagal {
            align-self: center;
            background: #fff0ee;
            border: 1px solid #f3c8c2;
            color: #8a1c12;
        }

        form {
            display: flex;
            gap: 6px;
            margin: 0 16px calc(16px + env(safe-area-inset-bottom, 0px));
            padding: 6px;
            background: var(--balon);
            border: 1px solid var(--garis);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgb(19 36 31 / .08);
        }

        form:focus-within {
            border-color: var(--utama);
        }

        input {
            flex: 1;
            min-width: 0;
            padding: 8px 12px;
            border: 0;
            outline: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            font-size: 16px;
        }

        button {
            padding: 9px 20px;
            border: 0;
            border-radius: 11px;
            background: var(--utama);
            color: #fff;
            font: inherit;
            font-weight: 500;
            cursor: pointer;
        }

        button:hover:not(:disabled) {
            filter: brightness(1.15);
        }

        header button {
            padding: 6px 12px;
            background: transparent;
            border: 1px solid var(--garis);
            color: var(--teks);
            font-size: .875rem;
        }

        header button:hover:not(:disabled) {
            filter: none;
            background: #eef3f0;
        }

        button:disabled {
            opacity: .45;
            cursor: wait;
        }

        button:focus-visible {
            outline: 3px solid #e0a100;
            outline-offset: 2px;
        }

        @media (min-width: 760px) {
            body {
                padding: 24px;
            }

            main {
                border-radius: 20px;
                box-shadow: 0 20px 60px rgb(19 36 31 / .12);
            }
        }
    </style>
</head>

<body>
    <main>
        <header>
            <h1>Pesan lewat chat</h1>
            <button id="ulang" type="button">Mulai baru</button>
        </header>

        <div id="box" aria-live="polite">
            <div class="pesan ai">Halo! Mau cari atau pesan produk apa?</div>
            @foreach ($history as $item)
                <div class="pesan {{ $item['role'] === 'user' ? 'saya' : 'ai' }}">{{ $item['content'] }}</div>
            @endforeach
        </div>

        <form id="form">
            <input id="msg" aria-label="Pesan" placeholder="Tulis pesan" maxlength="2000" autocomplete="off" required>
            <button id="kirim">Kirim</button>
        </form>
    </main>

    <script>
        const box = document.getElementById('box');
        const msg = document.getElementById('msg');
        const kirim = document.getElementById('kirim');
        const ulang = document.getElementById('ulang');
        const token = document.querySelector('meta[name="csrf-token"]').content;
        box.scrollTop = box.scrollHeight;

        function tambah(jenis, teks) {
            const el = document.createElement('div');
            el.className = 'pesan ' + jenis;
            el.textContent = teks; // aman dari XSS
            box.appendChild(el);
            box.scrollTop = box.scrollHeight;
            return el;
        }

        function post(url, data = {}) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(data),
                signal: AbortSignal.timeout(30000),
            });
        }

        document.getElementById('form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = msg.value.trim();
            if (!message || kirim.disabled) return;

            tambah('saya', message);
            msg.value = '';
            kirim.disabled = ulang.disabled = true;
            const tunggu = tambah('ai', 'Sedang mengetik…');

            try {
                const res = await post('/chat', {
                    message
                });
                if (res.status === 419) throw new Error('Sesi berakhir. Muat ulang halaman.');
                if (res.status === 429) throw new Error('Terlalu banyak pesan. Tunggu sebentar.');
                if (!res.ok) throw new Error('Pesan gagal diproses. Jika sedang memesan, cek dulu sebelum mengulang.');
                tunggu.textContent = (await res.json()).reply;
            } catch (err) {
                tunggu.className = 'pesan gagal';
                tunggu.textContent = err.name === 'TimeoutError' ?
                    'Server terlalu lama merespons. Jika sedang memesan, cek pesanan dulu.' :
                    err.message;
            } finally {
                kirim.disabled = ulang.disabled = false;
                box.scrollTop = box.scrollHeight;
                msg.focus();
            }
        });

        ulang.addEventListener('click', async () => {
            const res = await post('/chat/reset');
            if (res.ok) location.reload();
        });
    </script>
</body>

</html>
