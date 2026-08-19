@extends('layouts.dashboard')
@section('content')

    <!-- Main content START -->
    <div class="col-xl-9">
        <!-- Edit profile START -->
        <div class="card bg-transparent border rounded-3">
            <!-- Card header -->
            <div class="card-header bg-transparent border-bottom">
                <h3 class="card-header-title mb-0 ff-vb fs-5">ویرایش پروفایل</h3>
            </div>
            <!-- Card body START -->
            <div class="card-body">
                <!-- Form -->
                <form class="row g-4">

                    <!-- Profile picture -->
                    <div class="col-12 justify-content-center align-items-center">
                        <label class="form-label">تصویر</label>
                        <div class="d-flex align-items-center">
                            <label class="position-relative me-4" for="uploadfile-1"
                                   title="Replace this pic">
                                <!-- Avatar place holder -->
                                <span class="avatar avatar-xl">
											<img id="uploadfile-1-preview"
                                                 class="avatar-img rounded-circle border border-white border-3 shadow"
                                                 src="{{ Vite::asset('resources/assets/images/avatar/07.jpg') }}" alt="">
										</span>
                                <!-- Remove btn -->
                                <button type="button" class="uploadremove"><i
                                        class="bi bi-x text-white"></i></button>
                            </label>
                            <!-- Upload button -->
                            <label class="btn btn-primary-soft mb-0" for="uploadfile-1">تغییر</label>
                            <input id="uploadfile-1" class="form-control d-none" type="file">
                        </div>
                    </div>

                    <!-- Full name -->
                    <div class="col-12">
                        <label class="form-label">نام</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="علی" placeholder="نام">
                            <input type="text" class="form-control" value="محمدی"
                                   placeholder="نام خانوادگی">
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="col-md-6">
                        <label class="form-label">نام کاربری</label>
                        <div class="input-group">
                            <span class="input-group-text">rtl-theme.com</span>
                            <input type="text" class="form-control" value="rtltheme">
                        </div>
                    </div>

                    <!-- Email id -->
                    <div class="col-md-6">
                        <label class="form-label">ایمیل</label>
                        <input class="form-control" type="email" value="example@gmail.com"
                               placeholder="ایمیل">
                    </div>

                    <!-- Phone number -->
                    <div class="col-md-6">
                        <label class="form-label">شماره تماس</label>
                        <input type="text" class="form-control" value="1234567890" placeholder="شماره تماس">
                    </div>

                    <!-- Location -->
                    <div class="col-md-6">
                        <label class="form-label">آدرس</label>
                        <input class="form-control" type="text" value="تهران">
                    </div>

                    <!-- About me -->
                    <div class="col-12">
                        <label class="form-label">درباره من</label>
                        <textarea class="form-control" rows="3">من راهی برای دریافت پول برای سرگرمی مورد علاقه‌ام پیدا کرده‌ام و این کار را در حالی انجام می‌دهم که رویای سفر به دور دنیا را دنبال می‌کنم.</textarea>
                        <div class="form-text">توضیحات مختصری برای پروفایل شما</div>
                    </div>

                    <!-- Education -->
                    <div class="col-12">
                        <label class="form-label">تحصیلات</label>
                        <input class="form-control mb-2" type="text" value="لیسانس گرافیک کامپیوتری">
                        <input class="form-control mb-2" type="text" value="کارشناسی ارشد گرافیک کامپیوتری">
                        <button class="btn btn-sm btn-light mb-0"><i class="bi bi-plus me-1"></i>افزودن
                        </button>
                    </div>

                    <!-- Save button -->
                    <div class="d-sm-flex justify-content-end">
                        <button type="button" class="btn btn-primary mb-0">ذخیره</button>
                    </div>
                </form>
            </div>
            <!-- Card body END -->
        </div>
        <!-- Edit profile END -->

        <div class="row g-4 mt-3">
            <!-- Linked account START -->
            <div class="col-lg-6">
                <div class="card bg-transparent border rounded-3">
                    <!-- Card header -->
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-header-title mb-0">اکانت های فعال</h5>
                    </div>
                    <!-- Card body START -->
                    <div class="card-body pb-0">
                        <!-- Google -->
                        <div
                            class="position-relative mb-4 d-sm-flex bg-success bg-opacity-10 border border-success p-3 rounded">
                            <!-- Title and content -->
                            <h2 class="fs-1 mb-0 me-3"><i class="fab fa-google text-google-icon"></i></h2>
                            <div>
                                <div
                                    class="position-absolute top-0 start-100 translate-middle bg-white rounded-circle lh-1 h-20px">
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                </div>
                                <h6 class="mb-1">Google</h6>
                                <p class="mb-1 small">شما با موفقیت به حساب Google خود متصل شده اید</p>
                                <!-- Button -->
                                <button type="button" class="btn btn-sm btn-danger mb-0">خروج</button>
                                <a href="#" class="btn btn-sm btn-link text-body mb-0">بیشتر </a>
                            </div>
                        </div>

                        <!-- Linkedin -->
                        <div class="mb-4 d-sm-flex border p-3 rounded">
                            <!-- Title and content -->
                            <h2 class="fs-1 mb-0 me-3"><i class="fab fa-linkedin-in text-linkedin"></i></h2>
                            <div>
                                <h6 class="mb-1">Linkedin</h6>
                                <p class="mb-1 small">ورود به حساب Linkedin</p>
                                <!-- Button -->
                                <button type="button" class="btn btn-sm btn-primary mb-0">ورود</button>
                                <a href="#" class="btn btn-sm btn-link text-body mb-0">بیشتر بدانید</a>
                            </div>
                        </div>

                        <!-- Facebook -->
                        <div class="mb-4 d-sm-flex border p-3 rounded">
                            <!-- Title and content -->
                            <h2 class="fs-1 mb-0 me-3"><i class="fab fa-facebook text-facebook"></i></h2>
                            <div>
                                <h6 class="mb-1">Facebook</h6>
                                <p class="mb-1 small">ورود به حساب Facebook</p>
                                <!-- Button -->
                                <button type="button" class="btn btn-sm btn-primary mb-0">ورود</button>
                                <a href="#" class="btn btn-sm btn-link text-body mb-0">بیشتر بدانید</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
            <!-- Linked account end -->

            <!-- Social media profile START -->
            <div class="col-lg-6">
                <div class="card bg-transparent border rounded-3">
                    <!-- Card header -->
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-header-title mb-0">شبکه های اجتماعی</h5>
                    </div>
                    <!-- Card body START -->
                    <div class="card-body">
                        <!-- Facebook username -->
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-facebook text-facebook me-2"></i>نام
                                کاربری facebook</label>
                            <input class="form-control" type="text" value="rtltheme"
                                   placeholder="نام کاربری">
                        </div>

                        <!-- Twitter username -->
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-twitter text-twitter me-2"></i>نام
                                کاربری twitter</label>
                            <input class="form-control" type="text" value="rtltheme"
                                   placeholder="نام کاربری">
                        </div>

                        <!-- Instagram username -->
                        <div class="mb-3">
                            <label class="form-label"><i
                                    class="fab fa-instagram text-instagram-gradient me-2"></i>نام کاربری
                                instagram</label>
                            <input class="form-control" type="text" value="rtltheme"
                                   placeholder="نام کاربری">
                        </div>

                        <!-- Youtube -->
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-youtube text-youtube me-2"></i>آدرس
                                youtube</label>
                            <input class="form-control" type="text"
                                   value="https://www.aparat.com/video/video/embed/videohash/TyGZt/vt/frame"
                                   placeholder="نام کاربری">
                        </div>

                        <!-- Button -->
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-primary mb-0">ذخیره</button>
                        </div>
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
            <!-- Social media profile END -->

            <!-- EMail change START -->
            <div class="col-lg-6">
                <div class="card bg-transparent border rounded-3">
                    <!-- Card header -->
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-header-title mb-0">تغییر ایمیل</h5>
                    </div>
                    <!-- Card body -->
                    <div class="card-body">
                        <p>آدرس ایمیل فعلی شما <span class="text-primary">example@gmail.com</span> است</p>
                        <!-- Email -->
                        <form>
                            <label class="form-label">ایمیل جدید خود را وارد کنید</label>
                            <input class="form-control" type="email" placeholder="ایمیل جدید">
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary mb-0">تغییر ایمیل</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- EMail change end -->

            <!-- Password change START -->
            <div class="col-lg-6">
                <div class="card border bg-transparent rounded-3">
                    <!-- Card header -->
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-header-title mb-0">تغییر رمز عبور</h5>
                    </div>
                    <!-- Card body START -->
                    <div class="card-body">
                        <!-- Current password -->
                        <div class="mb-3">
                            <label class="form-label">رمز فعلی</label>
                            <input class="form-control" type="password" placeholder="********">
                        </div>
                        <!-- New password -->
                        <div class="mb-3">
                            <label class="form-label"> رمز جدید</label>
                            <div class="input-group">
                                <input class="form-control" type="password" placeholder="********">
                                <span class="input-group-text p-0 bg-transparent">
											<i class="far fa-eye cursor-pointer p-2 w-40px"></i>
										</span>
                            </div>
                            <div class="rounded mt-1" id="psw-strength"></div>
                        </div>
                        <!-- Confirm password -->
                        <div>
                            <label class="form-label">تایید رمز جدید</label>
                            <input class="form-control" type="password" placeholder="********">
                        </div>
                        <!-- Button -->
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-primary mb-0">تغییر رمز</button>
                        </div>
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
            <!-- Password change end -->
        </div>
    </div>
    <!-- Main content END -->

@endsection
