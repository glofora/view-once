<style>
    #onceMedia:not(:empty) { width:min(330px,65vw); max-width:100%; margin:6px 0; }
    .once-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:3px; border-radius:12px; overflow:hidden; aspect-ratio:1; }
    .once-grid[data-count="1"] { grid-template-columns:1fr; }
    .once-grid[data-count="2"] { aspect-ratio:1.5; }
    .once-grid:not([data-count="1"]):not([data-count="2"]) { grid-template-rows:repeat(2,minmax(0,1fr)); }
    .once-grid[data-count="3"] button:first-child { grid-row:span 2; }
    .once-grid button { position:relative; background:#12242c; color:#89e2ce; min-height:0; overflow:hidden; }
    .once-grid img, .once-grid span { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
    .once-grid span { display:grid; place-items:center; background:#0008; color:white; font-size:28px; }
    #onceMedia .wa-voice-bubble { margin-top:8px; max-width:100%; }
    #onceMedia .wa-waveform { min-width:0; gap:2px; }
    #onceMedia .wa-bar { flex:1 1 0; }
    #onceMedia a, #onceViewer a { color:#5ee5be; font-size:14px; }
    #onceViewer { margin:0; width:100%; height:100%; max-width:none; max-height:none; background:#081015fa; color:white; padding:0; border:none; }
    #onceViewer[open] { display:flex; flex-direction:column; }
    #onceViewer header { display:flex; align-items:center; gap:16px; padding:12px 18px; }
    #onceViewer strong { flex:1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-size:14px; }
    #onceViewer button { width:44px; height:44px; background:#23343ecc; border-radius:50%; font-size:24px; color:white; }
    #onceViewer section { flex:1; min-height:0; display:grid; place-items:center; position:relative; touch-action:pan-y pinch-zoom; }
    #onceViewer section button { position:absolute; top:50%; transform:translateY(-50%); }
    #onceViewer section img { position:absolute; width:100%; height:100%; object-fit:contain; }
</style>
<dialog id="onceViewer" aria-label="Photo viewer">
    <header>
        <strong></strong><span aria-live="polite"></span><a download>Download</a>
        <button type="button" aria-label="Close viewer">×</button>
    </header>
    <section>
        <p role="status"></p>
        <img alt="" hidden>
        <button type="button" style="left:10px" aria-label="Previous photo">‹</button>
        <button type="button" style="right:10px" aria-label="Next photo">›</button>
    </section>
</dialog>
<script>
    function renderOnceMedia(files) {
        const host = document.getElementById('onceMedia');
        const viewer = document.getElementById('onceViewer');
        const photos = files.filter(file => file.mime.startsWith('image/'));
        const stage = viewer.querySelector('section');
        const image = stage.querySelector('img');
        const status = stage.querySelector('p');
        const link = viewer.querySelector('a');
        const [close, previous, next] = viewer.querySelectorAll('button');
        let index = 0;
        host.replaceChildren();

        function openPhoto(position) {
            index = (position + photos.length) % photos.length;
            const photo = photos[index];
            viewer.querySelector('strong').textContent = photo.name;
            viewer.querySelector('span').textContent = (index + 1) + ' / ' + photos.length;
            link.href = photo.url;
            link.download = photo.name;
            status.textContent = 'Loading photo…';
            image.hidden = true;
            image.onload = () => { status.textContent = ''; image.hidden = false; };
            image.onerror = () => { status.textContent = 'Photo unavailable'; };
            image.alt = photo.name;
            image.src = photo.url + '?preview=1';
            if (!viewer.open) viewer.showModal();
        }

        close.onclick = () => viewer.close();
        viewer.onclose = () => {
            image.removeAttribute('src');
            link.removeAttribute('href');
        };
        previous.hidden = next.hidden = photos.length < 2;
        previous.onclick = () => openPhoto(index - 1);
        next.onclick = () => openPhoto(index + 1);
        viewer.onkeydown = event => {
            if (photos.length < 2) return;
            if (event.key === 'ArrowLeft') previous.click();
            if (event.key === 'ArrowRight') next.click();
        };
        let start;
        stage.ontouchstart = event => { start = event.touches.length === 1 ? event.touches[0] : null; };
        stage.ontouchend = event => {
            if (!start || photos.length < 2) return;
            const end = event.changedTouches[0];
            const dx = end.clientX - start.clientX;
            if (Math.abs(dx) > Math.max(45, Math.abs(end.clientY - start.clientY) * 1.5)) {
                openPhoto(index + (dx < 0 ? 1 : -1));
            }
            start = null;
        };

        if (photos.length) {
            const grid = document.createElement('div');
            grid.className = 'once-grid';
            grid.dataset.count = photos.length;
            photos.slice(0, 4).forEach((photo, i) => {
                const tile = document.createElement('button');
                tile.type = 'button';
                tile.setAttribute('aria-label', 'Open photo ' + (i + 1) + ' of ' + photos.length);
                tile.onclick = () => openPhoto(i);
                if (photo.thumbnail) {
                    const preview = new Image();
                    preview.alt = '';
                    preview.src = photo.thumbnail;
                    tile.append(preview);
                } else {
                    tile.textContent = 'Open photo ' + (i + 1);
                }
                if (i === 3 && photos.length > 4) {
                    if (!photo.thumbnail) tile.textContent = '';
                    const badge = document.createElement('span');
                    badge.textContent = '+' + (photos.length - 3);
                    tile.append(badge);
                }
                grid.append(tile);
            });
            host.append(grid);
        }
        files.filter(file => file.mime.startsWith('audio/')).forEach((file, i) => {
            const id = 'once_' + i;
            host.insertAdjacentHTML('beforeend', createWaVoicePlayerHtml(file.url + '?preview=1', '', id, false));
            const player = document.getElementById('wa_player_' + id);
            player.querySelector('.wa-btn').setAttribute('aria-label', 'Play or pause voice note');
            const download = player.querySelector('a');
            download.href = file.url;
            download.download = file.name;
            download.setAttribute('aria-label', 'Download voice note');
        });
    }
</script>
