<!-- Content START -->
<div class="tab-pane fade" id="course-pills-3" role="tabpanel" aria-labelledby="course-pills-tab-3">
    <!-- Title -->
    @forelse($course->faqs as $faq)
        <!-- FAQ item -->
        <div class="mt-4">
            <h6>{{ $faq->question }}</h6>
            <p class="mb-0">{{ $faq->answer }}</p>
            <br>
        </div>
    @empty
        <div class="text-center text-info p-4 bg-info bg-opacity-15 border border-info rounded-3">
            هنوز سوالی در رابطه با این دوره متداول نشده‌است.
        </div>
    @endforelse

</div>
<!-- Content END -->
