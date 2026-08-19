<!-- Popup modal for add faq START -->
<div class="modal fade" id="addQuestion" tabindex="-1" aria-labelledby="addQuestionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-white" id="addQuestionLabel">افزودن سوال</h5>
                <button type="button" class="btn btn-sm btn-light mb-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <form class="row text-start g-3">
                    <!-- Question -->
                    <div class="col-12">
                        <label class="form-label">پرسش</label>
                        <input class="form-control" type="text" placeholder="پرسش خود را ثبت کنید">
                    </div>
                    <!-- Answer -->
                    <div class="col-12 mt-3">
                        <label class="form-label">پاسخ</label>
                        <textarea class="form-control" rows="4" placeholder="پاسخ خود را ثبت کنید"
                                  spellcheck="false"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">بستن</button>
                <button type="button" class="btn btn-success my-0">ذخیره</button>
            </div>
        </div>
    </div>
</div>
<!-- Popup modal for add faq END -->
