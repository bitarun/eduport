<div class="modal fade" id="addInstructorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">افزودن مدرس جدید</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="create-teacher-form" method="POST">

                    <input type="hidden" id="teacher_id">
                    <input type="hidden" name="_method" id="form_method" value="POST">
                    <input type="hidden" name="avatar" id="avatar" value="{{ rand(1, 60) . '.png' }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">نام</label>
                            <input id="first_name" name="first_name" value="{{ old('first_name') }}" type="text"
                                   class="form-control" placeholder="نام مدرس">
                        </div>

                        <div class="col-md-6">
                            <label for="last_name" class="form-label">نام خانوادگی *</label>
                            <input id="last_name" name="last_name" value="{{ old('last_name') }}"
                                   type="text" class="form-control" placeholder="نام خانوادگی مدرس">
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">ایمیل *</label>
                            <input id="email" name="email" value="{{ old('email') }}" type="text" class="form-control"
                                   placeholder="example@email.com">
                        </div>

                        <div class="col-md-6">
                            <label for="mobile" class="form-label">شماره همراه *</label>
                            <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}"
                                   class="form-control" placeholder="09xxxxxxxxx">
                        </div>

                        <div class="col-md-6">
                            <label for="degree" class="form-label">سِمت شغلی</label>
                            <input type="text" id="degree" name="degree" value="{{ old('degree') }}"
                                   class="form-control" placeholder="مثلاً کارشناسی کامپیوتر">
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">توضیحات / درباره من</label>
                            <textarea class="form-control" id="description" name="description" rows="4"
                                      placeholder="درباره مدرس بنویسید...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            انصراف
                        </button>
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            <span class="btn-label">ذخیره مدرس</span>
                            <i class="spinner-border spinner-border-sm text-light d-none store-spinner"></i>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
