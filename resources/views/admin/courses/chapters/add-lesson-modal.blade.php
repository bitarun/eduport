<!-- Popup modal for add topic START -->
<div class="modal fade" id="addTopic" tabindex="-1" aria-labelledby="addTopicLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-white" id="addTopicLabel">افزودن دوره</h5>
                <button type="button" class="btn btn-sm btn-light mb-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <form class="row text-start g-3">
                    <!-- Topic name -->
                    <div class="col-md-6">
                        <label class="form-label">نام دوره</label>
                        <input class="form-control" type="text" placeholder="نام دوره">
                    </div>
                    <!-- Video link -->
                    <div class="col-md-6">
                        <label class="form-label">لینک ویدیو</label>
                        <input class="form-control" type="text" placeholder="لینک ویدیو">
                    </div>
                    <!-- Description -->
                    <div class="col-12 mt-3">
                        <label class="form-label">توضیحات</label>
                        <textarea class="form-control" rows="4" placeholder="" spellcheck="false"></textarea>
                    </div>
                    <!-- Buttons -->
                    <div class="col-6 mt-3">
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                            <!-- رایگان button -->
                            <input type="radio" class="btn-check" name="options" id="option1" checked="">
                            <label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option1">رایگان</label>
                            <!-- Premium button -->
                            <input type="radio" class="btn-check" name="options" id="option2">
                            <label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option2">پولی</label>
                        </div>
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
<!-- Popup modal for add topic END -->
