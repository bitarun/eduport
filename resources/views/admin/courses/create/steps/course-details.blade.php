<div id="step-1" role="tabpanel" class="content fade" aria-labelledby="steppertrigger1">
    <!-- Title -->
    <h4 class="fs-5 ff-vb">جزئیات دوره</h4>

    <hr> <!-- Divider -->
    <!-- Basic information START -->
    <div class="row g-4">
        <!-- Course title -->
        <div class="col-12">
            <label class="form-label">عنوان</label>
            <input class="form-control" type="text" name="title" value="{{ $course->title ?? '' }}"
                   placeholder="آموزش ساخت وب سایت خبری">
            <div class=""></div>
        </div>
        <!-- Course slug -->
        <div class="col-12">
            <label class="form-label">نامک</label>
            <input class="form-control" type="text" name="slug" value="{{ $course->slug ?? '' }}"
                   placeholder="آموزش ساخت وب سایت خبری">
        </div>

        <!-- Short description -->
        <div class="col-12">
            <label class="form-label">توضیحات کوتاه</label>
            <textarea class="form-control" rows="2" name="brief"
                      placeholder="کلمات کلیدی">{{ $course->brief ?? '' }}</textarea>
        </div>

        <!-- Course teacher -->
        <div class="col-md-6">
            <label class="form-label">مدرس</label>
            <select name="teacher_id"
                    class="form-select js-choice border-0 z-index-9 bg-transparent"
                    aria-label=".form-select-sm" data-search-enabled="true">
                {{--<option value="">انتخاب</option>--}}
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $teacher->id == $course?->teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Course category -->
        <div class="col-md-6">
            <label class="form-label">دسته بندی</label>
            <select
                class="form-select js-choice border-0 z-index-9 bg-transparent"
                aria-label=".form-select-sm" data-search-enabled="true" name="category_id">
                {{--<option value="">انتخاب</option>--}}
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $course?->category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Course level -->
        <div class="col-md-6">
            <label class="form-label">سطح دوره</label>
            <select
                class="form-select js-choice border-0 z-index-9 bg-transparent"
                aria-label=".form-select-sm" data-search-enabled="false" name="level"
                data-remove-item-button="true">
                {{--<option value="">انتخاب سطح</option>--}}
                @foreach($levels as $enName => $faName)
                    <option
                        value="{{ $enName }}" {{ $course?->level == $enName ? 'selected' : '' }}>{{ $faName }}</option>
                @endforeach
            </select>
        </div>

        <!-- Course time -->
        <div class="col-md-6">
            <label class="form-label">مدت زمان دوره (دقیقه)</label>
            <input class="form-control" type="text" placeholder="362" value="{{ $course->duration ?? '' }}"
                   name="duration">
        </div>

        <!-- Total lecture -->
        <div class="col-md-6">
            <label class="form-label">تعداد ویدیوها</label>
            <input class="form-control" type="text" placeholder="19" value="{{ $course->total_videos ?? '' }}"
                   name="total_videos">
        </div>

        <!-- Course price -->
        <div class="col-md-6">
            <label class="form-label">قیمت</label>
            <input type="text" class="form-control" placeholder="90,000" value="{{ (int)$course?->price ?? '' }}"
                   name="price">
        </div>

        <!-- Course discount -->
        <div class="col-md-6">
            <label class="form-label">تخفیف</label>
            <input class="form-control" type="text" placeholder="50" value="{{ $course->discount ?? '' }}"
                   name="discount">

            <div class="col-12 mt-1 mb-0">
                <div class="form-check small mb-0">
                    <input class="form-check-input" type="checkbox" id="checkBox1" name="has_discount"
                    {{ $course?->has_discount ? 'checked' : '' }}>
                    <label class="form-check-label" for="checkBox1">
                        فعالسازی تخفیف
                    </label>
                </div>
            </div>
        </div>

        <!-- Switch -->
        <div class="col-md-6 d-flex align-items-center justify-content-start mt-5">
            <div class="form-check form-switch form-check-md">
                <input class="form-check-input" type="checkbox" id="checkPrivacy1" name="is_special"
                    {{ $course?->is_special ? 'checked' : '' }}>
                <label class="form-check-label" for="checkPrivacy1">دوره ویژه</label>
            </div>
        </div>

        <!-- Course description -->
        <div class="col-12">
            <label class="form-label">توضیحات</label>
            <!-- Editor toolbar -->
            <textarea class="tinymce"
                      name="description">{{ $course->description ?? '' }}</textarea>
        </div>

        <!-- Step 1 button -->
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-primary mb-0 btn-next next-btn" type="button" onclick="return false;">مرحله بعد
            </button>
        </div>
    </div>

    <input type="hidden" name="course_id" value="{{ $course->id ?? '' }}">

    <script>
        window.route = @json($course ? "/admin/courses/{$course->id}" : "/admin/courses");
        window.method = @json($course ? 'PUT' : 'POST');
    </script>
    <!-- Basic information START -->
</div>
