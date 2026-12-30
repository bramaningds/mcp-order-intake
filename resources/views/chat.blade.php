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

        .pesan.md {
            white-space: normal;
        }

        .pesan.md > :first-child {
            margin-top: 0;
        }

        .pesan.md > :last-child {
            margin-bottom: 0;
        }

        .pesan.md p {
            margin: 0 0 .65em;
        }

        .pesan.md ul,
        .pesan.md ol {
            margin: .35em 0 .65em;
            padding-left: 1.4em;
        }

        .pesan.md li {
            margin: .2em 0;
        }

        .pesan.md strong {
            font-weight: 600;
        }

        .pesan.md h1,
        .pesan.md h2,
        .pesan.md h3,
        .pesan.md h4,
        .pesan.md h5,
        .pesan.md h6 {
            margin: .65em 0 .35em;
            font-size: 1.05em;
            font-weight: 600;
            line-height: 1.35;
        }

        .pesan.md h1 {
            font-size: 1.15em;
        }

        .pesan.md h2 {
            font-size: 1.08em;
        }

        .pesan.md code {
            padding: .1em .35em;
            border-radius: 5px;
            background: #eef3f0;
            font: .9em/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        .pesan.md pre {
            margin: .5em 0 .65em;
            padding: 10px 12px;
            overflow-x: auto;
            border-radius: 10px;
            background: #13241f;
            color: #f4f7f6;
            white-space: pre;
        }

        .pesan.md pre code {
            padding: 0;
            background: none;
            color: inherit;
            font-size: .875em;
        }

        .pesan.md blockquote {
            margin: .45em 0 .65em;
            padding-left: .8em;
            border-left: 3px solid var(--garis);
            color: #4b5f58;
        }

        .pesan.md a {
            color: var(--utama);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .pesan.md hr {
            margin: .7em 0;
            border: 0;
            border-top: 1px solid var(--garis);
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
                <div class="pesan {{ $item['role'] === 'user' ? 'saya' : 'ai' }}" @if ($item['role'] !== 'user') data-markdown @endif>{{ $item['content'] }}</div>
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

        function htmlAman(teks) {
            return String(teks).replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[c]);
        }

        function tautanAman(url) {
            const bersih = url.trim();
            const boleh = /^(https?:\/\/|mailto:|tel:|\/|#)/i.test(bersih);
            const adaKontrol = /[\u0000-\u001f\u007f]/.test(bersih);
            return boleh && !adaKontrol ? bersih : null;
        }

        function inlineMarkdown(teks) {
            const simpan = [];
            const stok = (html) => {
                simpan.push(html);
                return '\u0000' + (simpan.length - 1) + '\u0000';
            };

            // Code span dan tautan dilindungi dulu agar tidak ikut diproses sebagai penekanan.
            let s = String(teks).replace(/`([^`\n]+)`/g, (_, isi) => stok('<code>' + htmlAman(isi) + '</code>'));

            s = s.replace(/\[([^\]\n]+)\]\(([^)\s]+)\)/g, (asli, label, url) => {
                const aman = tautanAman(url);
                if (!aman) return asli;
                return stok('<a href="' + htmlAman(aman) + '" target="_blank" rel="noopener noreferrer">' + inlineMarkdown(label) + '</a>');
            });

            // Escape HTML sebelum sintaks markdown diubah menjadi tag.
            s = htmlAman(s);
            s = s.replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>');
            s = s.replace(/__([^_\n]+)__/g, '<strong>$1</strong>');
            s = s.replace(/~~([^~\n]+)~~/g, '<del>$1</del>');
            s = s.replace(/(^|[^*])\*([^*\n]+)\*/g, '$1<em>$2</em>');
            s = s.replace(/(^|[^\w_])_([^_\n]+)_(?!\w)/g, '$1<em>$2</em>');

            return s.replace(/\u0000(\d+)\u0000/g, (_, i) => simpan[Number(i)] ?? '');
        }

        function markdownKeHtml(markdown) {
            const baris = String(markdown ?? '').replace(/\r\n?/g, '\n').split('\n');
            const hasil = [];

            const polaDaftar = (line) => {
                const u = line.match(/^\s{0,3}[-*+]\s+(.+)$/);
                if (u) return { jenis: 'ul', isi: u[1] };
                const o = line.match(/^\s{0,3}\d+[.)]\s+(.+)$/);
                if (o) return { jenis: 'ol', isi: o[1] };
                return null;
            };
            const garisPemisah = (line) => /^\s{0,3}([-*_])(?:\s*\1){2,}\s*$/.test(line);
            const blokBaru = (line) => /^\s{0,3}(```|#{1,6}\s|>\s?)/.test(line) || garisPemisah(line) || polaDaftar(line) !== null;

            let i = 0;
            while (i < baris.length) {
                const line = baris[i];
                if (/^\s*$/.test(line)) {
                    i++;
                    continue;
                }

                const pagar = line.match(/^\s{0,3}```\s*([\w+-]*)\s*$/);
                if (pagar) {
                    const bahasa = pagar[1];
                    const kode = [];
                    i++;
                    while (i < baris.length && !/^\s{0,3}```\s*$/.test(baris[i])) {
                        kode.push(baris[i]);
                        i++;
                    }
                    if (i < baris.length) i++;
                    hasil.push('<pre><code' + (bahasa ? ' class="language-' + htmlAman(bahasa) + '"' : '') + '>' + htmlAman(kode.join('\n')) + '</code></pre>');
                    continue;
                }

                const judul = line.match(/^\s{0,3}(#{1,6})\s+(.+?)\s*#*\s*$/);
                if (judul) {
                    const tingkat = judul[1].length;
                    hasil.push('<h' + tingkat + '>' + inlineMarkdown(judul[2]) + '</h' + tingkat + '>');
                    i++;
                    continue;
                }

                if (garisPemisah(line)) {
                    hasil.push('<hr>');
                    i++;
                    continue;
                }

                if (/^\s{0,3}>\s?/.test(line)) {
                    const kutipan = [];
                    while (i < baris.length && /^\s{0,3}>\s?/.test(baris[i])) {
                        kutipan.push(baris[i].replace(/^\s{0,3}>\s?/, ''));
                        i++;
                    }
                    hasil.push('<blockquote>' + markdownKeHtml(kutipan.join('\n')) + '</blockquote>');
                    continue;
                }

                const daftar = polaDaftar(line);
                if (daftar) {
                    const jenis = daftar.jenis;
                    const items = [];
                    while (i < baris.length) {
                        const item = polaDaftar(baris[i]);
                        if (!item || item.jenis !== jenis) break;
                        let isi = item.isi;
                        i++;
                        while (i < baris.length && /^\s{2,}\S/.test(baris[i]) && !polaDaftar(baris[i])) {
                            isi += '\n' + baris[i].trim();
                            i++;
                        }
                        items.push('<li>' + inlineMarkdown(isi).replace(/\n/g, '<br>') + '</li>');
                    }
                    hasil.push('<' + jenis + '>' + items.join('') + '</' + jenis + '>');
                    continue;
                }

                const paragraf = [line.trim()];
                i++;
                while (i < baris.length && !/^\s*$/.test(baris[i]) && !blokBaru(baris[i])) {
                    paragraf.push(baris[i].trim());
                    i++;
                }
                hasil.push('<p>' + paragraf.map(inlineMarkdown).join('<br>') + '</p>');
            }

            return hasil.join('');
        }

        function tampilkanMarkdown(el, teks) {
            el.innerHTML = markdownKeHtml(teks);
            el.classList.add('md');
            box.scrollTop = box.scrollHeight;
        }

        // Riwayat dari server tetap di-escape Blade; markdown baru diproses di sini.
        document.querySelectorAll('.pesan[data-markdown]').forEach((el) => {
            tampilkanMarkdown(el, el.textContent);
        });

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
                tampilkanMarkdown(tunggu, (await res.json()).reply);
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
