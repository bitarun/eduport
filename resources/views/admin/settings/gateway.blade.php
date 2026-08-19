<div class="tab-pane" id="tab-7">
    <div class="card shadow">

        <!-- Card header -->
        <div class="card-header border-bottom">
            <h5 class="card-header-title mb-0">تنظیمات درگاه پرداخت</h5>
        </div>

        <!-- Card body -->
        <div class="card-body">
            <form action="{{ route('admin.settings.gateway') }}" method="POST" class="row g-4">
                @csrf
                <input type="hidden" name="active_tab" value="tab-7">

                <!-- Payment Gateway Name -->
                <div class="col-md-6">
                    <label class="form-label">نام درگاه پرداخت</label>
                    <input type="text" placeholder="مثال: زرین پال"
                           class="form-control @error('gateway_name') is-invalid @enderror"
                           name="gateway_name" value="{{ old('gateway_name', $settings['gateway_name'] ?? '') }}">
                    <x-input-error :messages="$errors->get('gateway_name')"/>
                </div>

                <!-- Merchant ID -->
                <div class="col-md-6">
                    <label class="form-label">مرچنت ID</label>
                    <input type="text" name="gateway_merchant_id" class="form-control"
                           value="{{ old('gateway_merchant_id', $settings['gateway_merchant_id'] ?? '') }}"
                           placeholder="Merchant ID خود را وارد کنید">
                    <x-input-error :messages="$errors->get('gateway_merchant_id')"/>
                    <small class="text-danger">برای تست می‌توانید از sandbox استفاده کنید</small>
                </div>

                <!-- Callback URL -->
                <div class="col-12">
                    <label class="form-label">Callback URL</label>
                    <input type="text" name="gateway_callback_url" class="form-control"
                           value="{{ old('gateway_callback_url', $settings['gateway_callback_url'] ?? '') }}">
                    <x-input-error :messages="$errors->get('gateway_callback_url')"/>
                </div>

                <!-- SSL Toggle -->
                <div class="col-12">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="gateway_is_ssl"
                               value="active" id="sslSwitch"
                            {{ old('gateway_is_ssl', $settings['gateway_is_ssl'] ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sslSwitch">
                            فعال‌سازی SSL
                        </label>
                        <x-input-error :messages="$errors->get('gateway_is_ssl')"/>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">
                        ذخیره تنظیمات
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
