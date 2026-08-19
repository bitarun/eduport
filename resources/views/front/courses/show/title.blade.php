<div class="col-12 d-flex align-items-start">
    <div><!-- Title -->
        <h1 class="fs-3">{{ $course->title }}</h1>
        <!-- Content -->
        <ul class="list-inline mb-0">
            <li class="list-inline-item h6 me-3 mb-1 mb-sm-0"><i
                    class="fas fa-star text-warning me-2"></i>4.5/5.0
            </li>
            <li class="list-inline-item h6 me-3 mb-1 mb-sm-0"><i
                    class="fas fa-user-graduate text-orange me-2"></i>12 شرکت کننده
            </li>
            <li class="list-inline-item h6 me-3 mb-1 mb-sm-0"><i
                    class="fas fa-signal text-success me-2"></i>{{ $course->level_fa['text'] }}
            </li>
        </ul>
    </div>

    @if($course->isEnrolled)
        <div class="ms-auto">
            <div class="alert alert-success mb-0 py-2 px-3">
                <i class="fas fa-check me-2"></i>
                این دوره قبلاً توسط شما خریداری شده است
            </div>
        </div>
    @else
        <div class="ms-auto">
            <a class="btn btn-purple btn-sm mb-0 add-to-cart-btn" data-course-id="{{ $course->id }}"
               data-price="{{ $course->price }}"><i
                    class="fas
            fa-shopping-basket
             mb-0
            me-2"></i>افزودن به سبد خرید</a>
        </div>
    @endif
</div>
