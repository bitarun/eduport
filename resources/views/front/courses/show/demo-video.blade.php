<style>
    .video-player {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
    }

    .video-player video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<section class="py-0 pb-lg-5">
    <div class="container">
        <div class="row g-3">
            <!-- Course video START -->
            <div class="col-12">
                <div class="video-player rounded-3 overflow-hidden">
                    <video controls crossorigin="anonymous" playsinline poster="{{ asset('/storage/courses/thumbnail/' . $course->thumbnail) }}">
                        <source src="{{ Vite::asset('resources/assets/images/videos/720p.mp4') }}" type="video/mp4"
                                size="720">
                        <!-- Caption files -->
                        <track kind="captions" label="English" srclang="en"
                               src="{{ Vite::asset('resources/assets/images/videos/en.vtt') }}" default>
                        <track kind="captions" label="French" srclang="fr"
                               src="{{ Vite::asset('resources/assets/images/videos/fr.vtt') }}">
                    </video>
                </div>
            </div>
            <!-- Course video END -->

            <!-- Playlist responsive toggler START -->
            <div class="col-12 d-lg-none">
                <button class="btn btn-primary mb-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                    <i class="bi bi-camera-video me-1"></i> ویدیوهای دوره
                </button>
            </div>
            <!-- Playlist responsive toggler END -->
        </div>
    </div>
</section>
