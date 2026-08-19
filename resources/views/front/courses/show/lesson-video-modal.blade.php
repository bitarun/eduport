<div class="modal fade" id="lessonVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="lessonVideoTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0">
                <iframe id="lessonVideoIframe"
                        width="100%"
                        height="450"
                        allowfullscreen
                        frameborder="0">
                </iframe>
            </div>

        </div>
    </div>
</div>


<script>
    $(document).ready(function () {

        const modal = $('#lessonVideoModal');
        const iframe = $('#lessonVideoIframe');
        const title = $('#lessonVideoTitle');

        modal.on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);

            const uid = button.data('video'); // اینجا فقط UID است
            const videoTitle = button.data('title');

            const embedUrl =
                `https://www.aparat.com/video/video/embed/videohash/${uid}/vt/frame`;

            iframe.attr('src', embedUrl);
            title.text(videoTitle);
        });

        modal.on('hidden.bs.modal', function () {
            iframe.attr('src', ''); // توقف ویدئو
        });

    });

</script>
