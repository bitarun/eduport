<div class="tab-pane" id="tab-5">
    <div class="card shadow">
        <!-- Card header -->
        <div class="card-header border-bottom d-sm-flex justify-content-between align-items-center">
            <h5 class="card-header-title mb-0">شبکه های اجتماعی</h5>
            <a href="#" class="btn btn-sm btn-primary mb-0">افزودن</a>
        </div>
        <!-- Card body START -->
        <div class="card-body">
            <form action="{{ route('admin.settings.social') }}" method="POST" class="row g-4">
                @csrf
                <input type="hidden" name="active_tab" value="tab-5">

                <!-- Input item -->
                <div class="col-sm-6">
                    <label class="form-label"><i class="fab fa-instagram text-google-icon me-2"></i>Instagram</label>
                    <input class="form-control @error('instagram') is-invalid @enderror" type="text" name="instagram"
                           value="{{ old('instagram', $settings['instagram'] ?? '') }}">
                    <x-input-error :messages="$errors->get('instagram')"/>
                </div>

                <!-- Input item -->
                <div class="col-sm-6">
                    <label class="form-label"><i class="fab fa-linkedin text-google-icon me-2"></i>Linkedin</label>
                    <input class="form-control @error('linkedin') is-invalid @enderror" type="text" name="linkedin"
                           value="{{ old('linkedin', $settings['linkedin'] ?? '') }}">
                    <x-input-error :messages="$errors->get('linkedin')"/>
                </div>

                <!-- Input item -->
                <div class="col-sm-6">
                    <label class="form-label"><i class="fab fa-telegram text-facebook me-2"></i>Telegram</label>
                    <input class="form-control @error('telegram') is-invalid @enderror" type="text" name="telegram"
                           value="{{ old('telegram', $settings['telegram'] ?? '') }}">
                    <x-input-error :messages="$errors->get('telegram')"/>
                </div>

                <!-- Input item -->
                <div class="col-sm-6">
                    <label class="form-label"><i class="fab fa-x-twitter text-facebook me-2"></i>x</label>
                    <input class="form-control @error('x') is-invalid @enderror" type="text" name="x"
                           value="{{ old('x', $settings['x'] ?? '') }}">
                    <x-input-error :messages="$errors->get('x')"/>
                </div>

                <!-- Note -->
                <p class="mb-0">طراحان خلاقی و فرهنگ پیشرو در زبان فارسی ایجاد کرد: <u class="text-primary">https://app.eduport.abc/google/callback</u>
                </p>

                <!-- Button -->
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary mb-0">ذخیره</button>
                </div>
            </form>
        </div>
        <!-- Card body END -->
    </div>
</div>
