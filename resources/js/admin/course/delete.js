import {showToast} from "@/shared/showToast.js";

$(document).ready(function () {

    $(document).on('click', '.delete-course', function (e) {

        e.preventDefault();
        let deleteBtn = $(this);
        let courseID = deleteBtn.data('id');

        $.ajax({
            url: `/admin/courses/${courseID}`,
            method: 'POST',
            data: { _method: 'DELETE' },
            success: function (response) {
                deleteBtn.closest('tr').fadeOut(300);
                showToast(response);
            },
            error: function (xhr) {
                showToast({'message': 'خطایی رخ داد!', 'type': 'danger'});
            },
        });

    });

});
