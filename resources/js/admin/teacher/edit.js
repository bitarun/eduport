$(document).on('click', '.edit-teacher', function (e) {
    e.preventDefault();

    let teacherId = $(this).data('id');

    $.get(`/admin/teachers/${teacherId}/edit`, function (response) {

        let teacher = response.teacher;

        // پر کردن فرم
        $('#teacher_id').val(teacher.id);

        Object.keys(teacher).forEach(key => {
            $('#' + key).val(teacher[key] ?? '');
        });


        // تغییر حالت مودال به Edit
        $('#modal-title').text('ویرایش مدرس');
        $('#submit-btn .btn-label').text('ذخیره تغییرات');

        $('#form_method').val('PUT');

        // نمایش مودال
        new bootstrap.Modal(document.getElementById('addInstructorModal')).show();
    });
});
