@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <strong>Profile</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('profile_update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body card-block">

                        {{-- Name --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Name <span style="color:red">*</span></label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $profile->name) }}" required>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Email <span style="color:red">*</span></label>
                            </div>
                            <div class="col-md-9">
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $profile->email) }}" required>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Phone</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $profile->phone) }}">
                            </div>
                        </div>

                        {{-- Photo --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Profile Photo</label>
                            </div>
                            <div class="col-md-9">
                                <input type="file" name="photo" class="form-control">
                                @if ($profile->photo)
                                    <img src="{{ asset('images/logo/' . $profile->photo) }}" width="100" class="mt-2">
                                @endif
                            </div>
                        </div>

                        {{-- Old Password --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Current Password</label>
                            </div>
                            <div class="col-md-9">
                                <input type="password" name="current_password" class="form-control"
                                    placeholder="Enter current password">
                                {{-- Error message --}}
                                @error('current_password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- New Password --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">New Password</label>
                            </div>
                            <div class="col-md-9">
                                <input type="password" name="new_password" class="form-control"
                                    placeholder="Enter new password">
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="row form-group">
                            <div class="col-md-3">
                                <label class="form-control-label">Confirm New Password</label>
                            </div>
                            <div class="col-md-9">
                                <input type="password" name="new_password_confirmation" class="form-control"
                                    placeholder="Confirm new password">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-dot-circle-o"></i> Update Profile
                        </button>
                    </div>
                </form>



            </div>
        </div>
    </div>
@endsection
