<!-- Content START -->
<div class="tab-pane fade" id="course-pills-2" role="tabpanel" aria-labelledby="course-pills-tab-2">
    <!-- Review START -->
    <div class="row mb-4">
        <h5 class="mb-4">دیدگاه کاربران</h5>

        <!-- Rating info -->
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="text-center">
                <!-- Info -->
                <h2 class="mb-0">{{ $averageRating }}</h2>
                <!-- Star -->
                <ul class="list-inline mb-0">
                    @for($i = 1; $i <= $ratingStars['full']; $i++)
                        <li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>
                    @endfor
                    @if($ratingStars['half'])
                        <li class="list-inline-item me-0"><i class="fas fa-star-half-alt text-warning fa-flip-horizontal"></i></li>
                    @endif
                    @for($i = 1; $i <= $ratingStars['empty']; $i++)
                        <li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>
                    @endfor
                </ul>
                {{--<p class="mb-0">(بر اساس بررسی امروز)</p>--}}
            </div>
        </div>

        <!-- Progress-bar and star -->
        <div class="col-md-8">
            @foreach($ratingPercentages as $key => $rate)
                <div class="row align-items-center">
                    <!-- Progress bar and Rating -->
                    <div class="col-6 col-sm-8">
                        <!-- Progress item -->
                        <div class="progress progress-sm bg-warning bg-opacity-15">
                            <div class="progress-bar bg-warning"
                                 role="progressbar"
                                 style="width: {{ $rate }}%"
                                 aria-valuenow="{{ $rate }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-4">
                        <!-- Star item -->
                        <ul class="list-inline mb-0">
                            @for($i = 1; $i <= $key; $i++)
                                <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i>
                                </li>
                            @endfor
                            @for($i = 1; $i <= 5 - $key; $i++)
                                <li class="list-inline-item me-0 small"><i class="far fa-star text-warning"></i>
                                </li>
                            @endfor
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Review END -->

    <!-- Student review START -->
    <div class="row">
        @forelse($course->reviews as $review)
            <!-- Review item START -->
            <div class="d-md-flex my-4">
                <!-- Avatar -->
                <div class="avatar avatar-xl me-4 flex-shrink-0">
                    <img class="avatar-img rounded-circle" src="{{ asset('uploads/images/avatars/' . $review->user->avatar)
                 }}" alt="avatar">
                </div>
                <!-- Text -->
                <div>
                    <div class="d-sm-flex mt-1 mt-md-0 align-items-center">
                        <h5 class="me-3 mb-0 fw-normal">{{ $review->user->name }}</h5>
                        <!-- Review star -->
                        <ul class="list-inline mb-0">
                            @for($i = 1; $i <= 5 ; $i++)
                                <li class="list-inline-item me-0">
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                </li>
                            @endfor
                        </ul>
                    </div>
                    <!-- Info -->
                    <p class="small mb-2">2{{ humanReadableDate($review->created_at) }}</p>
                    <p class="mb-2">{{ $review->comment }}</p>
                    <!-- Like and dislike button -->
                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                        <!-- Like button -->
                        <input type="radio" class="btn-check" name="btnradio" id="btnradio1">
                        <label class="btn btn-outline-light btn-sm mb-0" for="btnradio1"><i
                                class="far fa-thumbs-up me-1"></i>25</label>
                        <!-- Dislike button -->
                        <input type="radio" class="btn-check" name="btnradio" id="btnradio2">
                        <label class="btn btn-outline-light btn-sm mb-0" for="btnradio2"> <i
                                class="far fa-thumbs-down me-1"></i>2</label>
                    </div>
                </div>
            </div>
            <!-- Review item END -->
            <!-- Divider -->
            <hr>
        @empty
            <div class="text-center text-info p-4 bg-info bg-opacity-15 border border-info rounded-3">
                هنوز دیدگاهی در رتبطه با این دوره ثبت نشده‌است.
            </div>
        @endforelse
    </div>
    <!-- Student review END -->

    <!-- Leave Review START -->

    <div class="mt-2">
        <h5 class="mb-4">ثبت دیدگاه</h5>

        <form class="row g-3" action="{{ route('course-review.store', $course) }}" method="POST">
            @csrf

            <!-- Rating -->
            <div class="col-12 bg-light-input">
                <select id="inputState2" class="form-select js-choice" name="rating" {{ $canReview ? '' : 'disabled' }}>
                    <option value="5" selected>★★★★★ (5/5)</option>
                    <option value="4">★★★★☆ (4/5)</option>
                    <option value="3">★★★☆☆ (3/5)</option>
                    <option value="2">★★☆☆☆ (2/5)</option>
                    <option value="1">★☆☆☆☆ (1/5)</option>
                </select>
            </div>
            <x-input-error :messages="$errors->get('rating')" class="mt-2"/>

            <!-- Message -->
            <div class="col-12 bg-light-input">
            <textarea class="form-control"
                      name="comment"
                      id="exampleFormControlTextarea1"
                      rows="3"
                      placeholder="{{ $canReview ? 'دیدگاه خود را بنویسید' : 'برای ثبت دیدگاه باید دانشجوی این دوره
                      باشید.' }}"
                      {{ $canReview ? '' : 'disabled' }}></textarea>
                <x-input-error :messages="$errors->get('comment')"/>
            </div>

            <!-- Button -->
            <div class="col-12">
                <button type="submit" class="btn btn-primary mb-0" {{ $canReview ? '' : 'disabled' }}>
                    ثبت دیدگاه
                </button>
            </div>
        </form>
    </div>

    <!-- Leave Review END -->

</div>
<!-- Content END -->
