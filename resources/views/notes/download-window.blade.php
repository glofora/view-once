@include('notes.once-media')
<script>
    function startDownloadWindow(deadline, status) {
        const update = () => {
            const seconds = Math.max(0, deadline - Math.floor(Date.now() / 1000));
            if (seconds > 0) {
                status.textContent = 'Downloads ' + Math.floor(seconds / 60) + ':' + String(seconds % 60).padStart(2, '0');
                return;
            }
            clearInterval(timer);
            status.textContent = 'Downloads expired';
            document.getElementById('onceViewer').close();
            document.querySelectorAll('#onceMedia audio').forEach(audio => {
                audio.pause();
                audio.removeAttribute('src');
                audio.load();
            });
            document.getElementById('onceMedia')?.replaceChildren('Media expired');
            document.querySelectorAll('a[download][href*="/downloads/"]').forEach(link => {
                link.removeAttribute('href');
                link.setAttribute('aria-disabled', 'true');
                link.textContent = 'Expired';
            });
        };
        const timer = setInterval(update, 1000);
        update();
    }
</script>
