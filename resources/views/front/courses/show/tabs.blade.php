<div class="col-12">
    <!-- Tabs START -->
    <ul class="nav nav-pills nav-pills-bg-soft px-3" id="course-pills-tab" role="tablist">
        <!-- Tab item -->
        <li class="nav-item me-2 me-sm-4" role="presentation">
            <button class="nav-link mb-0 active" id="course-pills-tab-1"
                    data-bs-toggle="pill" data-bs-target="#course-pills-1" type="button"
                    role="tab" aria-controls="course-pills-1" aria-selected="true">توضیحات
            </button>
        </li>
        <!-- Tab item -->
        <li class="nav-item me-2 me-sm-4" role="presentation">
            <button class="nav-link mb-0" id="course-pills-tab-2" data-bs-toggle="pill"
                    data-bs-target="#course-pills-2" type="button" role="tab"
                    aria-controls="course-pills-2" aria-selected="false">دیدگاه
            </button>
        </li>
        <!-- Tab item -->
        <li class="nav-item me-2 me-sm-4" role="presentation">
            <button class="nav-link mb-0" id="course-pills-tab-3" data-bs-toggle="pill"
                    data-bs-target="#course-pills-3" type="button" role="tab"
                    aria-controls="course-pills-3" aria-selected="false">سواالات متداول
            </button>
        </li>
        <!-- Tab item -->
        <li class="nav-item me-2 me-sm-4" role="presentation">
            <button class="nav-link mb-0" id="course-pills-tab-4" data-bs-toggle="pill"
                    data-bs-target="#course-pills-4" type="button" role="tab"
                    aria-controls="course-pills-4" aria-selected="false">پرسش و پاسخ
            </button>
        </li>
    </ul>
    <!-- Tabs END -->

    <!-- Tab contents START -->
    <div class="tab-content pt-4 px-3" id="course-pills-tabContent">

        @include('front.courses.show.tabs.description')
        @include('front.courses.show.tabs.reviews')
        @include('front.courses.show.tabs.faq')
        @include('front.courses.show.tabs.qa')

    </div>
    <!-- Tab contents END -->
</div>
