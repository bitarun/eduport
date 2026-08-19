<!-- Left sidebar START -->
<div class="col-xl-3">
    <!-- Responsive offcanvas body START -->
    <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar">
        <!-- Offcanvas header -->
        <div class="offcanvas-header bg-light">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">پروفایل من</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
        </div>
        <!-- Offcanvas body -->
        <div class="offcanvas-body p-3 p-xl-0">
            <div class="bg-dark border rounded-3 p-3 w-100">
                <!-- Dashboard menu -->
                <div class="list-group list-group-dark list-group-borderless collapse-list">
                    <a class="list-group-item active" href="{{ route('dashboard') }}"><i
                            class="bi bi-ui-checks-grid fa-fw me-2"></i>داشبورد</a>
                    <a class="list-group-item" href="student-subscription.html"><i
                            class="bi bi-card-checklist fa-fw me-2"></i>مدیریت پکیج</a>
                    <a class="list-group-item" href="student-course-list.html"><i
                            class="bi bi-basket fa-fw me-2"></i>لیست دوره ها</a>
                    <a class="list-group-item" href="student-course-resume.html"><i
                            class="far fa-fw fa-file-alt me-2"></i>توضیحات دوره</a>
                    <a class="list-group-item" href="student-quiz.html"><i
                            class="bi bi-question-diamond fa-fw me-2"></i>امتحانات</a>
                    <a class="list-group-item" href="student-payment-info.html"><i
                            class="bi bi-credit-card-2-front fa-fw me-2"></i>اطلاعات کارت</a>
                    <a class="list-group-item" href="student-bookmark.html"><i
                            class="bi bi-cart-check fa-fw me-2"></i>موردعلاقه ها</a>
                    <a class="list-group-item" href="{{ route('profile.edit') }}"><i
                            class="bi bi-pencil-square fa-fw me-2"></i>ویرایش پروفایل</a>
                    <a class="list-group-item" href="instructor-setting.html"><i
                            class="bi bi-gear fa-fw me-2"></i>تنظیمات</a>
                    <a class="list-group-item" href="instructor-delete-account.html"><i
                            class="bi bi-trash fa-fw me-2"></i>حذف پروفایل</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="list-group-item text-danger bg-danger-soft-hover" type="submit"><i
                                class="fas fa-sign-out-alt fa-fw me-2"></i>خروج
                        </button>
                    </form>
                    <!-- Collapse menu -->
                    <a class="list-group-item" data-bs-toggle="collapse" href="#collapseauthentication"
                       role="button" aria-expanded="false" aria-controls="collapseauthentication">
                        <i class="bi bi-lock fa-fw me-2"></i>زیر منو
                    </a>
                    <!-- Submenu -->
                    <ul class="nav collapse flex-column" id="collapseauthentication"
                        data-bs-parent="#navbar-sidebar">
                        <li class="nav-item"><a class="nav-link" href="#">عنوان 1</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">عنوان 2</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Responsive offcanvas body END -->
</div>
<!-- Left sidebar END -->
