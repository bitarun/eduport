import {showToast} from '../../shared/showToast.js';

$(document).ready(function () {

    $('#create-teacher-form').on('submit', function (e) {

        e.preventDefault();

        let form = $(this);

        let teacherId = $('#teacher_id').val();
        let method = $('#form_method').val();
        let url = '/admin/teachers';

        if (method === 'PUT') {
            url = `/admin/teachers/${teacherId}`;
        }

        form.find('.invalid-feedback').remove();
        form.find('.is-invalid').removeClass('is-invalid');

        $.ajax({
            url: url,
            method: 'POST',
            data: form.serialize(),
            beforeSend: function () {
                $('.store-spinner').removeClass('d-none');
            },
            success: function (response) {

                if (response.mode === 'create') {

                    let gridItem = `
              <div class="col-md-6 col-xxl-4 teacher-item" data-teacher-id="${response.teacher['id']}">
               <div class="card bg-transparent border h-100">
                <div
                    class="card-header bg-transparent border-bottom d-flex align-items-sm-center justify-content-between">
                    <div class="d-sm-flex align-items-center">
                        <div class="avatar avatar-md flex-shrink-0">
                        <!--TODO put gravatar in image src -->
                            <img class="avatar-img rounded-circle" src="${window.avatarPath + '/' + response.avatar}"
                                 alt="avatar">
                        </div>
                        <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                            <h5 class="mb-0"><a class="teacher-name" href="#">
                              ${(response.teacher['first_name'] ?? '') + ' ' + response.teacher['last_name']}</a></h5>
                            <p class="mb-0 small teacher-degree">${response.teacher['degree'] ?? ''}</p>
                        </div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="btn btn-sm btn-light btn-round small mb-0" role="button"
                           id="dropdownShare4" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots fa-fw"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded"
                            aria-labelledby="dropdownShare4">
                            <li><a class="dropdown-item edit-teacher" href="#" data-id="${response.teacher['id']}"><i
                                        class="bi bi-pencil-square fa-fw me-2"></i>ویرایش</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-trash fa-fw me-2"></i>حذف</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div
                                class="icon-md bg-orange bg-opacity-10 text-orange rounded-circle flex-shrink-0">
                                <i class="fas fa-user-graduate fa-fw"></i></div>
                            <h6 class="mb-0 ms-2 fw-light">دانشجویان</h6>
                        </div>
                        <span class="mb-0 fw-bold">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div
                                class="icon-md bg-purple bg-opacity-10 text-purple rounded-circle flex-shrink-0">
                                <i class="fas fa-book fa-fw"></i></div>
                            <h6 class="mb-0 ms-2 fw-light">دوره ها</h6>
                        </div>
                        <span class="mb-0 fw-bold">0</span>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item me-0 small"><i
                                    class="fas fa-star text-warning"></i></li>
                            <li class="list-inline-item me-0 small"><i
                                    class="fas fa-star text-warning"></i></li>
                            <li class="list-inline-item me-0 small"><i
                                    class="fas fa-star text-warning"></i></li>
                            <li class="list-inline-item me-0 small"><i
                                    class="fas fa-star-half-alt text-warning"></i></li>
                            <li class="list-inline-item me-0 small"><i
                                    class="far fa-star text-warning"></i></li>
                        </ul>
                        <a href="#" class="btn btn-link text-body p-0 mb-0" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="" data-bs-original-title="ارسال پیام"
                           aria-label="Message">
                            <i class="bi bi-envelope-fill"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
                `;

                    let listItem = `
            <tr data-teacher-id="${response.teacher['id']}" class="teacher-item">
                <td>
                    <div class="d-flex align-items-center position-relative">
                        <div class="avatar avatar-md">
                        <!--TODO put gravatar in image src -->
                            <img src="${window.avatarPath + '/' +response.avatar}" class="rounded-circle"
                                 alt="">
                        </div>

                        <div class="mb-0 ms-2">
                            <h6 class="mb-0"><a href="#" class="stretched-link teacher-name">
                              ${(response.teacher['first_name'] ?? '') + ' ' + response.teacher['last_name']}</a></h6>
                        </div>
                    </div>
                </td>
                <td class="text-center text-sm-start">
                    <h6 class="mb-0 fw-normal teacher-degree">${response.teacher['degree'] ?? ''}</h6>
                </td>
                <td>0</td>
                <td>0</td>
                <td>
                    <a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                       data-bs-toggle="tooltip" data-bs-placement="top" title="ارسال پیام">
                        <i class="bi bi-envelope"></i>
                    </a>
                    <a href="#"
                           class="btn btn-success-soft btn-round edit-teacher"
                           data-id="${response.teacher['id']}">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                            data-bs-placement="top" title="حذف">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
                `;

                    $('#grid-item-container').prepend(gridItem);
                    $('#nav-html-tab-1 tbody').prepend(listItem);
                } else if (response.mode === 'edit') {

                    const teacher = response.teacher;

                    $(`.teacher-item[data-teacher-id="${teacher.id}"]`).each(function () {
                        updateTeacherUI($(this), teacher);
                    });
                }

                $('#addInstructorModal').modal('hide');
                showToast(response);

                form[0].reset();

                form.find('.invalid-feedback').remove();
                form.find('.is-invalid').removeClass('is-invalid');
                resetModal();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, message) {

                        let input = form.find(`[name=${field}]`);
                        input.addClass('is-invalid');
                        input.after(`<div class="invalid-feedback">${message[0]}</div>`);
                    })
                }
            },
            complete: function () {
                $('.store-spinner').addClass('d-none');
            }
        })
    });
});

function updateTeacherUI(container, teacher) {
    container.find('.teacher-name')
        .text((teacher.first_name ?? '') + ' ' + (teacher.last_name ?? ''));

    container.find('.teacher-degree')
        .text(teacher.degree ?? '');
}


function resetModal() {
    $('#teacher_id').val('');
    $('#form_method').val('POST');
    $('#modal-title').text('افزودن مدرس جدید');
    $('#submit-btn .btn-label').text('ذخیره مدرس');
    $('#create-teacher-form')[0].reset();
}

$('#addInstructorModal').on('hidden.bs.modal', function () {
    resetModal();
});

//TODO gravatar
/*function get_gravatar_image(email, size = 80) {
    const address = email.trim().toLowerCase();
    const hash = CryptoJS.SHA256(address).toString();

    return `https://www.gravatar.com/avatar/${hash}?s=${size}&d=mp`;
}*/



