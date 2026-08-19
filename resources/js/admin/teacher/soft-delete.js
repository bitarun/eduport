import {showToast} from "@/shared/showToast.js";

$('.soft-delete-icon').on('click', function (e) {

    e.preventDefault();
    let icon = $(this);
    let teacherID = icon.data('id');
    let spinnerClasses = 'spinner-border spinner-border-sm text-dark store-spinner';

    $.ajax({
        url: '/admin/teachers/' + teacherID,
        method: 'POST',
        data: {'_method': 'DELETE'},
        beforeSend: function () {
            icon.find('i')
                .removeClass('bi bi-trash')
                .addClass(spinnerClasses)
        },
        success: function (response) {
            showToast(response);
            $('.teacher-container-' + teacherID).fadeOut(300);

        },
        error: function (xhr) {
            showToast(xhr.responseJSON);
        },
        complete: function () {
            icon.find('i')
                .removeClass(spinnerClasses)
                .addClass('bi bi-trash')
        },
    });
});
