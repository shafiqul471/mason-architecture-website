@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <strong>Web Site Setting</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('site.setting.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body card-block">

                        {{-- Site Name --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Site Name <span style="color:red">*</span></label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="site_name" class="form-control" placeholder="Site name" required
                                    value="{{ old('site_name', $setting->site_name) }}">
                            </div>
                        </div>

                        {{-- Contact Email --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Contact Email</label>
                            </div>
                            <div class="col-md-9">
                                <input type="email" name="contact_email" class="form-control" placeholder="Email"
                                    value="{{ old('contact_email', $setting->contact_email) }}">
                            </div>
                        </div>

                        {{-- Contact Phone --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Contact Phone</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="contact_phone" class="form-control" placeholder="Phone number"
                                    value="{{ old('contact_phone', $setting->contact_phone) }}">
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Address</label>
                            </div>
                            <div class="col-md-9">
                                <textarea name="address" class="form-control" rows="3" placeholder="Physical address">{{ old('address', $setting->address) }}</textarea>
                            </div>
                        </div>

                        {{-- Site Logo --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Site Logo</label>
                            </div>
                            <div class="col-md-9">
                                <input type="file" name="site_logo" class="form-control-file" accept="image/*">
                                @if ($setting->site_logo)
                                    <img src="{{ asset('images/logo/' . $setting->site_logo) }}" alt="Site Logo"
                                        width="80" class="mt-2">
                                @endif
                            </div>
                        </div>

                        {{-- Favicon --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Favicon</label>
                            </div>
                            <div class="col-md-9">
                                <input type="file" name="favicon" class="form-control-file" accept="image/*">
                                @if ($setting->favicon)
                                    <img src="{{ asset('images/logo/' . $setting->favicon) }}" alt="Favicon" width="40"
                                        class="mt-2">
                                @endif
                            </div>
                        </div>

                        {{-- About Us --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">About Us</label>
                            </div>
                            <div class="col-md-9">
                                <textarea name="about_us" class="form-control" rows="5" placeholder="About the website">{{ old('about_us', $setting->about_us) }}</textarea>
                            </div>
                        </div>

                        {{-- Copyright Text --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Copyright Text</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="copyright_text" class="form-control"
                                    placeholder="Copyright © 2025"
                                    value="{{ old('copyright_text', $setting->copyright_text) }}">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-dot-circle-o"></i> Update Settings
                        </button>
                    </div>
                </form>


            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <strong>Web Site Setting</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('meta.tag.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body card-block">
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Meta Title</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="meta_title" class="form-control" placeholder="SEO title"
                                    value="{{ old('meta_title', $setting->meta_title) }}">
                            </div>
                        </div>


                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Meta Description</label>
                            </div>
                            <div class="col-md-9">
                                <textarea name="meta_description" class="form-control" rows="3" placeholder="Meta description for SEO">{{ old('meta_description', $setting->meta_description) }}</textarea>
                            </div>
                        </div>


                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Meta Keywords</label>
                            </div>
                            <div class="col-md-9">
                                <textarea name="meta_keywords" class="form-control" rows="2" placeholder="Comma-separated keywords">{{ old('meta_keywords', $setting->meta_keywords) }}</textarea>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-dot-circle-o"></i> Seo Update
                        </button>
                    </div>
                </form>


            </div>
        </div>
    </div>
@endsection
