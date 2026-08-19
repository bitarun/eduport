import Sortable from 'sortablejs';
import {showToast} from "@/shared/showToast.js";

$(document).ready(function () {

    let $chapterContainer = $('#accordionExample');

    let sortable = new Sortable($chapterContainer[0], {

        handle: '.move-handle',
        animation: 200,
        swapThreshold: 0.5,
        onEnd: function (evt) {

            let orderPayload = [];

            $chapterContainer.children('.accordion-item').each(function (index) {

                let newOrder = index + 1;
                let chapterID = $(this).attr('id').replace('chapter-selector-', '');

                $(this).find('.chapter-number').text(newOrder);

                $(this).attr('data-order', newOrder);

                orderPayload.push({
                    'id': chapterID,
                    'order': newOrder,
                });
            });

            $.ajax({
                url: '/admin/chapters/update-order',
                method: 'POST',
                data: {chapters: orderPayload},
                success: function (response) {
                    showToast(response)
                },
                error: function (xhr) {
                    showToast(xhr.responseJSON);
                }
            });

            /*const orderPayload = chapterSelector.map(function (index) {

                let chapterOrder = $(this).data('order');

                return {
                    chapterOrder: chapterOrder,
                    newOrder: index + 1,
                };
            }).get();*/
        },
    });
});
