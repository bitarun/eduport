<!-- =======================
Trending courses START -->

@if($specialCourses->isNotEmpty())

    <section class="pb-5 pt-0 pt-lg-5">
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fs-3">دوره های پیشنهادی جشنواره</h2>
                    <p class="mb-0">مشاهده دوره های جدید و 🔥 در جشنواره</p>
                </div>
            </div>
            <div class="row">
                <!-- Slider START -->
                <div class="tiny-slider arrow-round arrow-blur arrow-hover">
                    <div class="tiny-slider-inner pb-1"
                         data-dots="false" data-edge="0" data-loop="false"
                         data-rewind="true" data-autoplay="false" data-items="3"
                         data-items-lg="2" data-items-md="2" data-items-sm="1" data-items-xs="1">

                        @foreach($specialCourses as $course)

                            <!-- Card item START -->
                            <div>
                                <div class="card action-trigger-hover border bg-transparent">
                                    <!-- Image -->
                                    <img src="{{ asset('storage/courses/thumbnail/' . $course->thumbnail) }}"
                                         class="card-img-top" alt="course image">
                                    <!-- Ribbon -->
                                    <!-- Card body -->
                                    <div class="card-body pb-0">
                                        <!-- Badge and favorite -->
                                        <div class="d-flex justify-content-between mb-3">
									<span class="hstack gap-2">
										<a href="#" class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $course->category->name }}</a>
										<a href="#" class="badge text-bg-{{ $course->level_fa['color'] }}">
                                            {{ $course->level_fa['text'] }}</a>
									</span>
                                            <a href="#" class="h6 fw-light mb-0"><i class="far fa-bookmark"></i></a>
                                        </div>
                                        <!-- Title -->
                                        <h5 class="card-title fw-normal"><a href="#">{{ $course->title }}</a>
                                        </h5>
                                        <!-- Rating -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="hstack gap-2">
                                                <p class="text-warning m-0">{{ $course->averageRating }}<i
                                                        class="fas fa-star text-warning ms-1"></i>
                                                </p>
                                                <span class="small">({{ $course->reviews_count }})</span>
                                            </div>
                                            <div class="hstack gap-2">
                                                <p class="h6 fw-light mb-0 m-0">{{ $course->enrollments_count }}</p>
                                                <span class="small">(دانشجو)</span>
                                            </div>
                                        </div>
                                        <!-- Time -->
                                        <div class="hstack gap-3">
                                    <span class="h6 fw-light mb-0"><i
                                            class="far fa-clock text-danger me-2"></i>
                                        {{ $course->duration_format }}</span>
                                            <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>
                                            {{ $course->total_videos }}</span>
                                        </div>
                                    </div>
                                    <!-- Card footer -->
                                    <div class="card-footer pt-0 bg-transparent">
                                        <hr>
                                        <!-- Avatar and Price -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- Avatar -->
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm">
                                                    <img class="avatar-img rounded-1"
                                                         src="
                                                         {{ asset('uploads/images/avatars/' . $course->teacher->avatar) }}"
                                                         alt="avatar">
                                                </div>
                                                <p class="mb-0 ms-2">
                                                    <a href="#" class="h6 fw-light mb-0">
                                                        {{ $course->teacher->name }}
                                                    </a>
                                                </p>
                                            </div>
                                            <!-- Price -->
                                            <div>

                                                <span class="text-success">
                                                    با تخفیف
                                                    <span class="badge bg-orange bg-opacity-10 text-orange">
                                                        {{ $course->discount }}
                                                    </span>
                                                    درصدی
                                                </span>
                                                <h5 class="text-success mb-0 item-show mt-3">{{ number_format
                                                ($course->final_price) }}</h5>
                                                <a href="#" class="btn btn-sm btn-success-soft add-to-cart-btn
                                                item-show-hover" data-course-id="{{ $course->id }}"><i
                                                        class="fas fa-shopping-cart me-2"></i>افزودن به سبد</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->

                        @endforeach

                    </div>
                </div>
                <!-- Slider END -->
            </div>
        </div>

    </section>

@endif
<!-- =======================
Trending courses END -->
