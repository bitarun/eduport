import {showToast} from "@/shared/showToast.js";

$(document).ready(function () {

    $('.approve-course').on('click', function (e) {
        e.preventDefault();

        let approveBtn = $(this);
        let courseID = approveBtn.data('id');

        $.ajax({
            url: `/admin/courses/${courseID}/approve`,
            method: 'POST',
            data: {_method: 'PUT'},
            success: function (response) {
                showToast(response);
                $(`#course-actions-${courseID}`).html(`
                   <a href="/admin/courses/${courseID}/edit" class="btn btn-sm btn-dark me-1 mb-1
                                mb-md-0">ویرایش</a>
                                <button class="btn btn-sm btn-danger me-1 mb-1 delete-course mb-md-0"
                                        data-id="${courseID}">
                                        حذف  </button>`);
            },
            error: function (xhr) {
                showToast({'message': 'خطایی رخ داد!', 'type': 'danger'});
            },
        });

    });

});
