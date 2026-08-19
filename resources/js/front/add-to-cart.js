import {showToast} from '../shared/showToast.js';

$(document).on('click', '.add-to-cart-btn', function (e) {

    e.preventDefault();
    let courseID = $(this).data('course-id');

    $.ajax({

        url: '/cart/add',
        method: 'POST',
        data: {
            course_id: courseID,
        },
        success: function (response) {
            showToast(response);
            $('#cart-count').text(response.count);

        },
        error: function (xhr) {
            showToast(xhr.responseJSON);
        },
    });
});
