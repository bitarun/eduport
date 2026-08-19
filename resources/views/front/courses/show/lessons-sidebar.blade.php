<div class="col-lg-4">
    <!-- Responsive offcanvas body START -->
    <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar"
         aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header bg-dark">
            <h5 class="offcanvas-title text-white" id="offcanvasSidebarLabel">ویدیوهای دوره</h5>
            <button type="button" class="btn btn-sm btn-light mb-0" data-bs-dismiss="offcanvas"
                    data-bs-target="#offcanvasSidebar" aria-label="Close"><i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="offcanvas-body p-3 p-lg-0">
            <div class="col-12">
                <!-- Accordion START -->
                <div class="accordion accordion-icon accordion-bg-light" id="accordionExample2">
                    <!-- Item -->
                    @forelse($course->chapters as $chapter)
                        <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-{{ $chapter->id }}">
                                <a class="accordion-button fw-bold rounded collapsed d-block"
                                   href="#collapse-{{ $chapter->id }}" data-bs-toggle="collapse"
                                   data-bs-target="#collapse-{{ $chapter->id }}" aria-expanded="true"
                                   aria-controls="collapse-1">
                                    <span class="mb-0">{{ $chapter->title }}</span>
                                    <span class="small d-block mt-1">({{ $chapter->lessons_count }} ویدیو)</span>
                                </a>
                            </h6>
                            <div id="collapse-{{ $chapter->id }}" class="accordion-collapse collapse show"
                                 aria-labelledby="heading-{{ $chapter->id }}" data-bs-parent="#accordionExample2">
                                <div class="accordion-body mt-3">
                                    <div class="vstack gap-3">

                                        <!-- Progress bar -->
                                        <div class="overflow-hidden">
                                            <div class="d-flex justify-content-between">
                                                <p class="mb-1">1/3 تکمیل شده</p>
                                                <h6 class="mb-1 text-end">30%</h6>
                                            </div>
                                            <div class="progress progress-sm bg-primary bg-opacity-10">
                                                <div class="progress-bar bg-primary aos"
                                                     role="progressbar" data-aos="slide-left"
                                                     data-aos-delay="200" data-aos-duration="1000"
                                                     data-aos-easing="ease-in-out" style="width: 30%"
                                                     aria-valuenow="30" aria-valuemin="0"
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </div>

                                        @forelse($chapter->lessons as $lesson)
                                            <!-- Course lecture -->
                                            <div class="d-flex justify-content-between align-items-center"
                                                 data-id="{{ $lesson->id }}">
                                                <div class="position-relative d-flex align-items-center">
                                                    @if($lesson->is_free || $course->isEnrolled)
                                                        <a href="javascript:void(0)"
                                                           class="btn btn-success-soft btn-round btn-sm mb-0 play-lesson"
                                                           data-bs-toggle="modal"
                                                           data-bs-target="#lessonVideoModal"
                                                           data-video="{{ $lesson->video }}"
                                                           data-title="{{ $lesson->title }}">
                                                            <i class="fas fa-play me-0"></i>
                                                        </a>
                                                    @else
                                                        <span class="btn btn-danger-soft btn-round btn-sm mb-0">
                                                            <i class="fas fa-lock me-0"></i>
                                                        </span>
                                                    @endif
                                                    <span
                                                        class="d-inline-block text-truncate ms-2 mb-0 h6 fw-light
                                                        w-200px">{{ $lesson->title }}</span>
                                                </div>
                                                <p class="mb-0 text-truncate d-flex align-items-center gap-3">

                                                    {{ $lesson->formatted_duration }}

                                                    <!-- Download Video -->
                                                    @if($lesson->is_free || $course->isEnrolled)
                                                        <a href="https://www.aparat.com/video/video/embed/videohash/{{ $lesson->video }}/vt/frame"
                                                           class="text-secondary"
                                                           title="دانلود ویدیو">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    @endif

                                                    <!-- Download Attachment -->
                                                    @if($course->isEnrolled)
                                                        @if($lesson->attachment)
                                                            <a href="{{ $lesson->attachment }}"
                                                               class="text-secondary"
                                                               title="دانلود فایل ضمیمه">
                                                                <i class="fas fa-file-download"></i>
                                                            </a>
                                                        @endif
                                                    @endif

                                                </p>

                                            </div>
                                        @empty
                                            <div class="text-center text-success p-4 bg-success bg-opacity-15 border
                                            border-success rounded-3">در حال ضبط...
                                            </div>
                                        @endforelse

                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty

                        <div class="text-center text-primary p-4 bg-primary bg-opacity-15 border border-primary
                        rounded-3">در حال تهیه‌ی سرفصل‌های این دوره
                            می‌باشیم...
                        </div>
                    @endforelse
                </div>
                <!-- Accordion END -->
            </div>
        </div>
    </div>
    <!-- Responsive offcanvas body END -->

    <!-- Tags START -->
    <div class="mt-4">
        <h4 class="mb-3 fs-5">برچسب ها</h4>
        <ul class="list-inline mb-0">
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">PHP</a>
            </li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">استارت
                    آپ</a></li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">HTML</a>
            </li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm"
                                            href="#">bootstrap</a></li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">بانک
                    اطلاعات</a></li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">طراحی
                    وب</a></li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">برنامه
                    نویسی</a></li>
            <li class="list-inline-item"><a class="btn btn-outline-light btn-sm" href="#">داده
                    کاوی</a></li>
        </ul>
    </div>
    <!-- Tags END -->
</div>
