@extends('layouts.admin')
@section('content')

    @include('admin.courses.create.banner')

    <!-- =======================
    Steps START -->
    <section>
        <div class="container">
            <div class="card bg-transparent border rounded-3 mb-5">
                <div id="stepper" class="bs-stepper stepper-outline">

                    @include('admin.courses.create.card-header')
                    @include('admin.courses.create.card-body')

                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Steps END -->

    @include('admin.courses.create.add-video-modal')
    @include('admin.courses.create.add-faq-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            function bindUpload(button, input, nameInput, previewImg = null) {
                if (!button || !input || !nameInput) return;

                button.addEventListener('click', function () {
                    input.click();
                });

                input.addEventListener('change', function (e) {
                    if (e.target.files.length > 0) {
                        const file = e.target.files[0];
                        nameInput.value = file.name;

                        // Preview (استفاده برای thumbnail)
                        if (previewImg) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                previewImg.src = e.target.result;
                            };
                            reader.readAsDataURL(file);
                        }
                    }
                });
            }

            bindUpload(
                document.querySelector('.upload-button'),
                document.querySelector('.hidden-upload'),
                document.querySelector('.upload-name')
            );

            bindUpload(
                document.querySelector('.upload-button-mp4'),
                document.querySelector('.hidden-upload-mp4'),
                document.querySelector('.upload-name-mp4')
            );

            bindUpload(
                document.querySelector('.upload-button-web'),
                document.querySelector('.hidden-upload-web'),
                document.querySelector('.upload-name-web')
            );

            bindUpload(
                document.querySelector('.upload-button-ogg'),
                document.querySelector('.hidden-upload-ogg'),
                document.querySelector('.upload-name-ogg')
            );

            bindUpload(
                document.querySelector('.upload-button-thumbnail'),
                document.querySelector('.hidden-upload-thumbnail'),
                document.querySelector('.upload-name-thumbnail'),
                document.getElementById('thumbnailPreview')
            );

        });
    </script>

@endsection
