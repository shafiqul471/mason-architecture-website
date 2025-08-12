@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Team Member Update Form</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body card-block">

                        {{-- Name --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Name<span style="color: red;">*</span></label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="text" name="name" class="form-control" placeholder="Enter name" required
                                    value="{{ old('name', $team->name) }}">
                            </div>
                        </div>

                        {{-- Designation --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Designation<span style="color: red;">*</span></label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="text" name="designation" class="form-control"
                                    placeholder="Enter designation" required
                                    value="{{ old('designation', $team->designation) }}">
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Bio</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <textarea name="bio" rows="5" class="form-control" placeholder="Short bio...">{{ old('bio', $team->bio) }}</textarea>
                            </div>
                        </div>

                        {{-- Photo --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Photo</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="file" name="photo" class="form-control-file" accept="image/*">
                                @if ($team->photo)
                                    <img src="{{ asset('images/teams/' . $team->photo) }}" alt="team" width="60"
                                        height="50">
                                @endif
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Email</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="email" name="email" class="form-control" placeholder="Email address"
                                    value="{{ old('email', $team->email) }}">
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Phone</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="text" name="phone" class="form-control" placeholder="Phone number"
                                    value="{{ old('phone', $team->phone) }}">
                            </div>
                        </div>

                        {{-- Facebook --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Facebook Link</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="url" name="facebook_link" class="form-control"
                                    value="{{ old('facebook_link', $team->facebook_link) }}">
                            </div>
                        </div>

                        {{-- LinkedIn --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">LinkedIn Link</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="url" name="linkedin_link" class="form-control"
                                    value="{{ old('linkedin_link', $team->linkedin_link) }}">
                            </div>
                        </div>

                        {{-- Twitter --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Twitter Link</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="url" name="twitter_link" class="form-control"
                                    value="{{ old('twitter_link', $team->twitter_link) }}">
                            </div>
                        </div>

                        {{-- Instagram --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">Instagram Link</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="url" name="instra_link" class="form-control"
                                    value="{{ old('instra_link', $team->instra_link) }}">
                            </div>
                        </div>

                        {{-- GitHub --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label class="form-control-label">GitHub Link</label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input type="url" name="github_link" class="form-control"
                                    value="{{ old('github_link', $team->github_link) }}">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-dot-circle-o"></i> Update
                        </button>
                        <a href="{{ route('team_index') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
