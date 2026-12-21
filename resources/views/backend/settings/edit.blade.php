@extends('layout.backend')

@section('content')
    <h1 class="h3 mb-3">Website Settings</h1>
    <x-admin.card>
        <form action="{{ route('backend.settings.update') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-12">
                <div class="form-section-card">
                    <div class="form-section-title">SEO (site-wide)</div>
                    <div class="form-section-body row g-3">
                        <div class="col-12">
                            <label class="form-label">Meta Keywords</label>
                            <textarea name="meta_keywords" class="form-control" rows="2" placeholder="Comma-separated keywords">{{ old('meta_keywords', $setting->meta_keywords) }}</textarea>
                            <div class="form-text">Default <code>meta keywords</code> when a view does not set its own.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3" placeholder="Short summary for search engines (~150–160 characters)">{{ old('meta_description', $setting->meta_description) }}</textarea>
                            <div class="form-text">Default description for search and social previews.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Site Title</label>
                            <input name="site_title" class="form-control" placeholder="Default browser title" value="{{ old('site_title', $setting->site_title) }}">
                            <div class="form-text">Default browser title. Use Pages to set a page-specific title.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-section-card">
                    <div class="form-section-title">Company Information</div>
                    <div class="form-section-body row g-3">
                        <div class="col-md-6"><label class="form-label">Company Name</label><input type="text" name="company_name"
                                class="form-control" placeholder="Company name"
                                value="{{ old('company_name', $setting->company_name) }}"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email"
                                class="form-control" placeholder="Email address"
                                value="{{ old('email', $setting->email) }}"></div>
                        <div class="col-md-6"><label class="form-label">Mobile</label><input type="tel" name="mobile" class="form-control" placeholder="Phone number with country code" value="{{ old('mobile', $setting->mobile) }}"></div>
                        <div class="col-md-6"><label class="form-label">Website</label><input type="url" name="website"
                                class="form-control" placeholder="https://example.com"
                                value="{{ old('website', $setting->website) }}"></div>
                        <div class="col-12"><label class="form-label">Address</label>
                            <textarea type="text" name="address" class="form-control" placeholder="Office address">{{ old('address', $setting->address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-section-card">
                    <div class="form-section-title">Maintenance</div>
                    <div class="form-section-body row g-3">
                        <div class="col-12 form-check ms-2">
                            <input type="checkbox" class="form-check-input" name="maintenance_mode" value="1"
                                id="maintenance_mode" @checked(old('maintenance_mode', $setting->maintenance_mode))>
                            <label class="form-check-label" for="maintenance_mode">Enable Maintenance Mode</label>
                        </div>
                        <div class="col-12"><label class="form-label">Maintenance Message</label>
                            <textarea name="maintenance_message" class="form-control" placeholder="Maintenance message">{{ old('maintenance_message', $setting->maintenance_message) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-section-card">
                    <div class="form-section-title">Social Links</div>
                    <div class="form-section-body row g-3">
                        <div class="col-md-4"><label class="form-label">Facebook</label><input name="facebook"
                                class="form-control" placeholder="Facebook URL"
                                value="{{ old('facebook', $setting->facebook) }}"></div>
                        <div class="col-md-4"><label class="form-label">Instagram</label><input name="instagram"
                                class="form-control" placeholder="Instagram URL"
                                value="{{ old('instagram', $setting->instagram) }}"></div>
                        <div class="col-md-4"><label class="form-label">YouTube</label><input name="youtube"
                                class="form-control" placeholder="YouTube URL"
                                value="{{ old('youtube', $setting->youtube) }}"></div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-admin-primary">Save Settings</button>
            </div>
        </form>
    </x-admin.card>
    <p class="small text-muted mt-3 mb-0">Sitemap is generated dynamically at <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener">/sitemap.xml</a> (no manual build needed).</p>
@endsection
