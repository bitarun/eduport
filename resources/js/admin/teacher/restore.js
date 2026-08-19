import {showToast} from "@/shared/showToast.js";

$(document).on('click', '.restore-teacher-icon', function (e) {

    e.preventDefault();

    let icon = $(this);
    let teacherID = icon.data('id');

    $.ajax({
        url: '/admin/teachers/restore/' + teacherID,
        method: 'POST',
        success: function (response) {
            showToast(response);
            $('.teacher-container-' + teacherID).fadeOut(400);
        },
        error: function (xhr) {
            showToast(xhr.responseJSON);
        },
    });

});
