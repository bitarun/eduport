<div id="step-2" role="tabpanel" class="content fade" aria-labelledby="steppertrigger2">
    <!-- Title -->
    <h4 class="fs-5 ff-vb">رسانه</h4>

    <hr> <!-- Divider -->

    <div class="row">

        <!-- Upload video START -->
        <div class="col-12">

            <!-- Upload thumbnail START -->
            <div class="col-12 mt-5">

                <h5>آپلود تصویر شاخص</h5>

                <div class="col-12">
                    <label class="form-label">انتخاب تصویر</label>
                    @if($course)
                        <div class="badge bg-purple bg-opacity-25 text-warning">در صورت عدم انتخاب تصویر جدید، تصویر
                            قبلی (در صورت وجود) به عنوان تصویر شاخص استفاده خواهد شد.
                        </div>
                    @endif

                    <div class="input-group mb-3">
                        <label class="input-group-text" dir="ltr">.jpg / .png</label>
                        <input type="text"
                               class="form-control upload-name-thumbnail border-end-0"
                               placeholder="انتخاب فایل تصویر..."
                               readonly/>

                        <span
                            class="btn btn-secondary-soft cursor-pointer upload-button-thumbnail border-start-0">
                                  آپلود تصویر
                        </span>
                    </div>

                    <input type="file"
                           class="d-none hidden-upload-thumbnail"
                           name="thumbnail"
                           accept="image/*"/>
                </div>
            </div>
            <!-- Upload thumbnail END -->


            <h5>آپلود ویدیو</h5>
            <!-- Input -->
            <div class="col-12 mt-4 mb-5">
                <label class="form-label">آدرس ویدیو</label>
                <input class="form-control" type="text" name="video_link" value="{{ $course->video_link ?? '' }}"
                       placeholder="https://www.aparat.com/video/video/embed/videohash/TyGZt/vt/frame">
            </div>
            <div class="position-relative my-4">
                <hr>
                <p class="small position-absolute top-50 start-50 translate-middle bg-body px-3 mb-0">
                    یـا</p>
            </div>

            <div class="col-12">
                <label class="form-label">آپلود ویدیو</label>

                @if($course)
                    <div class="badge bg-purple bg-opacity-25 text-warning">در صورت عدم انتخاب ویدئوی جدید، ویدئوی قبلی (در صورت
                        وجود) به
                        عنوان دمو
                        استفاده خواهد شد.
                    </div>
                @endif

                <div class="input-group mb-3">
                    <label class="input-group-text" dir="ltr">.mp4</label>
                    <input type="text" class="form-control upload-name-mp4 border-end-0"
                           id="inputGroupFile01"/>
                    <span
                        class="btn btn btn-secondary-soft cursor-pointer upload-button-mp4 border-start-0">آپلود فایل</span>

                </div>
                <input type="file" class="d-none hidden-upload-mp4" name="demo"/>

            </div>

            <!-- Preview -->
            <h5 class="mt-4">پیش نمایش ویدیو</h5>
            <div class="position-relative">
                <!-- Image -->
                <img src="{{ Vite::asset('resources/assets/images/about/04.jpg') }}" class="rounded-4" alt="">
                <div class="position-absolute top-50 start-50 translate-middle">
                    <!-- Video link -->
                    <a href="https://www.aparat.com/video/video/embed/videohash/31hor/vt/frame"
                       class="btn btn-lg text-danger btn-round btn-white-shadow mb-0"
                       data-glightbox="" data-gallery="video-tour">
                        <i class="fas fa-play"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- Upload video END -->
        <!-- Step 2 button -->
        <div class="d-flex justify-content-between mt-3">
            <button class="btn btn-secondary prev-btn mb-0">مرحله قبل</button>
            <button class="btn btn-primary next-btn mb-0" type="button">مرحله بعد</button>
        </div>
    </div>
</div>
