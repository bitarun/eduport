<!-- Popup modal for add chapter START -->
<div class="modal fade" id="addChapter" tabindex="-1" aria-labelledby="addChapterLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-white" id="addChapterLabel">افزودن سرفصل</h5>
                <button type="button" class="btn btn-sm btn-light mb-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body">
                <form class="row text-start g-3">

                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label">عنوان سرفصل</label>
                        <input class="form-control" id="title" type="text" name="title" placeholder="عنوان سرفصل">
                    </div>

                    <!-- Order -->
                    <div class="col-md-6">
                        <label class="form-label">شماره فصل</label>
                        <input class="form-control" id="order" type="number" name="order" placeholder="مثلاً 1">
                    </div>

                    <!-- Description -->
                    <div class="col-12 mt-3">
                        <label class="form-label">توضیحات</label>
                        <textarea class="form-control" id="description" name="description" rows="4"
                                  placeholder="توضیحات سرفصل"></textarea>
                    </div>

                    <input type="hidden" name="course_id" value="{{ $course->id }}">

                    <!-- is_published -->
                    <div class="col-12 mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_published" id="isPublished" checked>
                            <label class="form-check-label" for="isPublished">
                                منتشر شود
                            </label>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">
                    بستن
                </button>
                <button type="button" class="btn btn-success my-0" id="chapter-modal-btn">
                    ذخیره
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Popup modal for add chapter END -->
