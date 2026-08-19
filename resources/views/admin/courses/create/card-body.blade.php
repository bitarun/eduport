<!-- Card body START -->
<div class="card-body">
    <!-- Step content START -->
    <div class="bs-stepper-content">
        <form id="create-course-form" onsubmit="return false;" enctype="multipart/form-data">

        <!-- Step 1 content START -->
        @include('admin.courses.create.steps.course-details')
        <!-- Step 1 content END -->

        <!-- Step 2 content START -->
        @include('admin.courses.create.steps.videos')
        <!-- Step 2 content END -->

        <!-- Step 3 content START -->
        @include('admin.courses.create.steps.faq')
        <!-- Step 3 content END -->

        <!-- Step 4 content START -->
        {{--@include('admin.courses.create.steps.lectures')--}}
        <!-- Step 4 content END -->

        </form>
    </div>
</div>
<!-- Card body END -->
