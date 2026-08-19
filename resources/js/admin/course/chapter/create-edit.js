import {showToast} from "@/shared/showToast.js";

$(document).ready(function () {

    /* ================= CONFIG ================= */

    const createUrl = '/admin/chapters';       // POST

    const editUrl = (id) => `/admin/chapters/${id}/edit`;
    const updateUrl = (id) => `/admin/chapters/${id}`; // PUT

    /*
    const updateUrl          = (id) => `/admin/chapters/${id}`;
                    Equals to:
    const updateUrl = function (id) {
        return '/admin/chapters/' + id;
    };*/

    const idKey = 'chapter-id';

    let originalBtnHtml = '';

    /* ========================================== */

    const modal = $('#addChapter');
    const modalBtn = $('#chapter-modal-btn');
    const modalTitle = $('#addChapterLabel');
    const form = modal.find('form');

    /* ---------- helpers ---------- */

    function clearValidationErrors() {
        modal.find('.is-invalid').removeClass('is-invalid');
        modal.find('.invalid-feedback').remove();
    }

    function getFormData() {
        return new FormData(form[0]);
    }

    function showValidationErrors(errors) {
        $.each(errors, function (field, messages) {
            let input = modal.find(`[name="${field}"]`);
            input.addClass('is-invalid');
            input.after(
                `<div class="invalid-feedback d-block">${messages[0]}</div>`
            );
        });
    }

    /* ---------- submit (create / update) ---------- */

    modalBtn.on('click', function (e) {
        e.preventDefault();

        clearValidationErrors();

        const id = modal.data(idKey);

        const formData = getFormData();

        if (id) {
            formData.append('_method', 'PUT');
        }

        const originalBtnHtml = modalBtn.html();

        $.ajax({
            url: id ? updateUrl(id) : createUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend() {
                modalBtn
                    .prop('disabled', true)
                    .html(`
                <span class="spinner-border spinner-border-sm me-2"
                      role="status" aria-hidden="true"></span>
                در حال بارگذاری...
            `);
            },
            success(response) {
                modal.modal('hide');
                showToast(response);
                let chapter = response.chapter;

                if (!id) {
                    let chapterContainer = $('#accordionExample');
                    let chapterNumber = chapterContainer.find('.accordion-item').length + 1;
                    let chapterHtml = `
                       <div class="accordion-item mb-3" data-order="${chapter.order}" id="chapter-selector-${chapter.id}">
                                <h6 class="accordion-header d-flex align-items-center justify-content-between"
                                    id="heading-${chapter.id}">

                                    <div class="d-flex align-items-center gap-2 flex-grow-1">

                                      <span class="move-handle text-muted">
                                            <i class="bi bi-arrows-move"></i>
                                        </span>

                                        <button
                                            class="accordion-button fw-bold collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse-${chapter.id}"
                                            aria-expanded="false">
                                            <span class="btn btn-warning btn-round btn-sm me-2 stretched-link
                                            chapter-number position-static">${chapterNumber}</span>
                                            ${chapter.title}
                                        </button>
                                    </div>

                                    <!-- دکمه ویرایش -->
                                    <button
                                        type="button" data-id="${chapter.id}"
                                        class="btn btn-sm btn-warning ms-2 edit-chapter-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addChapter">
                                        ویرایش سرفصل
                                    </button>
                                </h6>

                                <div id="collapse-${chapter.id}"
                                     class="accordion-collapse collapse"
                                     data-bs-parent="#accordionExample">
                                    <div class="accordion-body mt-3">

                                       <div class="text-center text-orange p-4 bg-orange bg-opacity-15 border
                                            border-orange rounded-3 mb-2 chapter-description">${chapter.description}</div>

                                        <!-- Video item START -->

                                            <div class="text-center text-white p-4 bg-purple bg-opacity-15 border
                                            border-purple rounded-3 mb-2">
                                                هنوز برای این سرفصل، جلسه‌ای ایجاد نشده‌است . از طریق دکمه ی " افزودن "
                                                اولین
                                                جلسه سرفصل را ایجاد نمائید.
                                            </div>
                                        <!-- Video item END -->

                                        <!-- Add topic -->
                                        <a href="#" class="btn btn-sm btn-dark mb-0"
                                           data-bs-toggle="modal" data-bs-target="#addTopic"><i
                                                class="bi bi-plus-circle me-2"></i>افزودن</a>
                                    </div>
                                    <!-- Topic END -->
                                </div>
                            </div>
                    `;

                    chapterContainer.append(chapterHtml);
                } else {
                    let chapterSelector = $('#chapter-selector-' + chapter.id);
                    chapterSelector.find('.chapter-title').text(chapter.title);
                    chapterSelector.find('.chapter-description').text(chapter.description);
                }
            },
            error(xhr) {
                if (xhr.status === 422) {
                    showValidationErrors(xhr.responseJSON.errors);
                } else {
                    showToast({
                        message: 'خطایی رخ داده است',
                        type: 'danger'
                    });
                }
            },
            complete() {
                modalBtn
                    .prop('disabled', false)
                    .html(originalBtnHtml);
            }
        });
    });

    /* ---------- add mode ---------- */

    $(document).on('click', '.add-chapter-btn', function (e) {
        e.preventDefault();

        clearValidationErrors();

        modalTitle.text('افزودن');
        modalBtn.text('ذخیره');

        modal.find(form)[0].reset();
        modal.removeData(idKey);

    });

    /* ---------- edit mode ---------- */

    $(document).on('click', '.edit-chapter-btn', function (e) {
        e.preventDefault();

        clearValidationErrors();

        const id = $(this).data('id');

        modalTitle.text('ویرایش');
        modalBtn.text('ذخیره تغییرات');

        $.get(editUrl(id), function (data) {


            $.each(data, function (key, value) {
                const input = modal.find(`[name="${key}"]`);

                if (input.attr('type') === 'checkbox') {
                    input.prop('checked', !!value);
                } else {
                    input.val(value);
                }
            });

            modal.data(idKey, id);
        });
    });

    /* ---------- cleanup on close ---------- */

    modal.on('hidden.bs.modal', function () {
        clearValidationErrors();
    });

});
