import {showToast} from "@/shared/showToast.js";

$(document).ready(function () {

    let stepper = new Stepper($('#stepper')[0]);
    let currentStep = 1;

    $('.next-btn').off('click').on('click', function (e) {
        e.preventDefault();

        /*let stepContainer = $(this).closest('.content');*/
        /*let stepLevel = parseInt(stepContainer.attr('id').replace('step-', ''), 10);*/

        let stepContainer = $('#step-' + currentStep);

        tinymce.triggerSave();

        let formData = new FormData();
        let stepInputs = stepContainer.find('input, textarea, select');

        stepInputs.each(function () {
            let input = this;
            let name = input.name;

            if (!name) return;

            if (input.type === 'file') {
                if (input.files && input.files.length > 0) {
                    formData.append(name, input.files[0]);
                }
                return;
            }

            if (input.type === 'checkbox') {
                formData.append(name, input.checked ? 1 : 0);
                return;
            }

            if (input.type === 'radio') {
                if (input.checked) {
                    formData.append(name, input.value);
                }
                return;
            }

            formData.append(name, $(input).val());
        });

        formData.append('step', currentStep);

        stepContainer.find('.is-invalid').removeClass('is-invalid');
        stepContainer.find('.invalid-feedback').remove();

        let nextBtn = $(this);
        nextBtn.prop('disabled', true).text('در حال بررسی...');
        $.ajax({
            url: '/admin/courses/validate-steps',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
                if (currentStep < $('.content').length) {
                    currentStep++;
                    stepper.to(currentStep);
                }
                showToast(response);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors;
                    showToast(xhr.responseJSON);

                    if (errors) {
                        $.each(errors, function (field, messages) {
                            let input = stepContainer.find('[name="' + field + '"]');
                            input.addClass('is-invalid');
                            input.after(
                                '<div class="invalid-feedback d-block">' +
                                messages[0] +
                                '</div>'
                            );
                        });
                    }
                } else {
                    showToast(xhr.responseJSON?.errors || {'message': 'خطایی رخ داده‌ است !', 'type': 'danger'});
                }
            },

            complete: function () {
                nextBtn.prop('disabled', false).text('مرحله بعد');
            }
        });
    });


    $('.prev-btn').off('click').on('click', function (e) {
        e.preventDefault();
        if (currentStep > 1) {
            currentStep--;
            stepper.to(currentStep);
        }
    });

    $('#submit-btn').on('click', function (e) {
        e.preventDefault();

        $.ajax({
            url: window.route,
            method: window.method,
            success: function (response) {
                showToast(response);
                if (response.redirect_route) {
                    setTimeout(function () {
                        window.location.href = response.redirect_route;
                    }, 1000); // برای اینکه Toast کامل نمایش داده شود
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    showToast(xhr.responseJSON);
                } else {
                    showToast({'message': 'خطایی رخ داده‌ است !', 'type': 'danger'});
                }
            },
        });
    });

});
