<div class="tab-pane" id="tab-6">
    <div class="card shadow">

        <!-- Card header -->
        <div class="card-header border-bottom">
            <h5 class="card-header-title mb-0">ایمیل</h5>
        </div>

        <!-- Card body START -->
        <div class="card-body">
            <form action="{{ route('admin.settings.email') }}" method="POST" class="row g-4">
                @csrf
                <input type="hidden" name="active_tab" value="tab-6">

                <div class="row g-4">

                    <!-- Input item -->
                    <div class="col-md-8 col-xl-3">
                        <label class="form-label">نام فرستنده (شما)</label>
                        <input type="text" class="form-control  @error('mail_from_name') is-invalid @enderror"
                               name="mail_from_name"
                               value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}">
                        <x-input-error :messages="$errors->get('mail_from_name')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-8">
                        <label class="form-label">آدرس ایمیل فرستنده (شما)</label>
                        <input type="text" class="form-control  @error('mail_from_address') is-invalid @enderror"
                               name="mail_from_address"
                               value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}">
                        <x-input-error :messages="$errors->get('mail_from_address')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-6">
                        <label class="form-label">سرویس میزبانی SMTP</label>
                        <input type="text" class="form-control @error('smtp_host') is-invalid @enderror"
                               name="smtp_host" value="{{ old('smtp_host', $settings['smtp_host'] ?? '') }}">
                        <x-input-error :messages="$errors->get('smtp_host')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label">پورت SMTP</label>
                        <input type="text" class="form-control  @error('smtp_port') is-invalid @enderror"
                               name="smtp_port" value="{{ old('smtp_port', $settings['smtp_port'] ?? '') }}">
                        <x-input-error :messages="$errors->get('smtp_port')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label">SMTP امن</label>
                        <input type="text" class="form-control  @error('smtp_encryption') is-invalid @enderror"
                               name="smtp_encryption"
                               value="{{ old('smtp_encryption', $settings['smtp_encryption'] ?? '') }}">
                        <x-input-error :messages="$errors->get('smtp_encryption')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-6">
                        <label class="form-label">نام کاربری SMTP</label>
                        <input type="text" class="form-control  @error('smtp_username') is-invalid @enderror"
                               name="smtp_username" value="{{ old('smtp_username', $settings['smtp_username'] ?? '') }}">
                        <x-input-error :messages="$errors->get('smtp_username')"/>
                    </div>

                    <!-- Input item -->
                    <div class="col-md-6">
                        <label class="form-label">رمز SMTP</label>
                        <input type="password" class="form-control @error('smtp_password') is-invalid @enderror"
                               name="smtp_password" value="{{ old('smtp_password', $settings['smtp_password'] ?? '') }}">
                        <x-input-error :messages="$errors->get('smtp_password')"/>
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">
                        ذخیره تنظیمات
                    </button>
                </div>

            </form>
            <!-- Card body END -->
        </div>
    </div>
    <!-- Email Settings content END -->

</div>
