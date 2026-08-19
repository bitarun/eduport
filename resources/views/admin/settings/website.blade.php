<div class="tab-pane show active" id="tab-1">
    <div class="card shadow">

        <!-- Card header -->
        <div class="card-header border-bottom">
            <h5 class="card-header-title">وبسایت</h5>
        </div>

        <!-- Card body START -->
        <div class="card-body">
            <form action="{{ route('admin.settings.website') }}" method="POST" class="row g-4 align-items-center">
                @csrf
                <input type="hidden" name="active_tab" value="tab-1">

                <!-- Input item -->
                <div class="col-lg-6">
                    <label class="form-label">نام</label>
                    <input type="text" class="form-control @error('site_name') is-invalid @enderror"
                           placeholder="rtltheme"
                           name="site_name"
                           value="{{ old('site_name', $settings['site_name'] ?? '') }}">
                    <div class="form-text">ورود نام وبسایت</div>
                    <x-input-error :messages="$errors->get('site_name')"/>
                </div>

                <!-- Input item -->
                <div class="col-lg-6">
                    <label class="form-label">کپی رایت</label>
                    <input type="text" class="form-control @error('site_copyright') is-invalid @enderror" placeholder="rtltheme" name="site_copyright"
                           value="{{ old('site_copyright', $settings['site_copyright'] ?? '') }}">
                    <div class="form-text">برای کپی رایت سایت</div>
                    <x-input-error :messages="$errors->get('site_copyright')"/>
                </div>

                <!-- Input item -->
                <div class="col-12">
                    <label class="form-label">آدرس وبسایت</label>
                    <input type="text" class="form-control @error('site_url') is-invalid @enderror" placeholder="rtl-theme.com" name="site_url"
                           value="{{ old('site_url', $settings['site_url'] ?? '') }}">
                    <div class="form-text">ورود آدرس وبسایت شرکت</div>
                    <x-input-error :messages="$errors->get('site_url')"/>
                </div>

                <!-- Textarea item -->
                <div class="col-12">
                    <label class="form-label">توضیحات</label>
                    <textarea class="form-control @error('site_description') is-invalid @enderror" rows="3"
                              name="site_description">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                    <div class="form-text">برای نوشتن شرح مختصری از شرکت یا وبسایت</div>
                    <x-input-error :messages="$errors->get('site_description')"/>
                </div>

                <!-- Input item -->
                <div class="col-lg-6">
                    <label class="form-label">شماره تماس</label>
                    <input type="text" class="form-control @error('site_phone') is-invalid @enderror" placeholder="0930000000" name="site_phone"
                           value="{{ old('site_phone', $settings['site_phone'] ?? '') }}">
                    <div class="form-text">استفاده برای تماس و پشتیبانی</div>
                    <x-input-error :messages="$errors->get('site_phone')"/>
                </div>

                <!-- Input item -->
                <div class="col-lg-6">
                    <label class="form-label">ایمیل پشتیبانی</label>
                    <input type="email" class="form-control @error('support_email') is-invalid @enderror" placeholder="xxxx@gmail.com" name="support_email"
                           value="{{ old('support_email', $settings['support_email'] ?? '') }}">
                    <div class="form-text">برای ارسال تیکت</div>
                    <x-input-error :messages="$errors->get('support_email')"/>
                </div>

                <!-- Switch item -->
                <div class="col-lg-6">
                    <label class="form-label d-block">وضعیت ثبت نام</label>
                    <div class="form-check form-switch form-check-md">
                        <input class="form-check-input" type="checkbox" name="registration_status"
                               id="registrationStatus" value="active"
                            {{ old('registration_status', $settings['registration_status'] ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="registrationStatus">
                            فعال بودن بخش ثبت نام
                        </label>
                    </div>
                    <div class="form-text">با فعال کردن این گزینه، کاربران امکان ثبت نام در وبسایت را خواهند داشت.</div>
                    <x-input-error :messages="$errors->get('registration_status')"/>
                </div>

                <!-- Textarea item -->
                <div class="col-12">
                    <label class="form-label">آدرس مرکزی</label>
                    <textarea class="form-control @error('site_address') is-invalid @enderror" rows="3" name="site_address">
                        {{ old('site_address', $settings['site_address'] ?? '') }}
                    </textarea>
                    <div class="form-text">آدرس دفتر مرکزی شرکت</div>
                    <x-input-error :messages="$errors->get('site_address')"/>
                </div>

                <!-- Save button -->
                <div class="d-sm-flex justify-content-end">
                    <button type="submit" class="btn btn-primary mb-0">ذخیره</button>
                </div>
            </form>
        </div>
        <!-- Card body END -->

    </div>
</div>
