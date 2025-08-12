@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Team Membar Create Form</strong>
            </div>
            <form action="{{route('team_store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body card-block">

                    {{-- Name --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Name<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                        </div>
                    </div>

                    {{-- Designation --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Designation<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="designation" class="form-control" placeholder="Enter designation" required>
                        </div>
                    </div>

                    {{-- Bio --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Bio</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <textarea name="bio" rows="5" class="form-control" placeholder="Short bio..."></textarea>
                        </div>
                    </div>

                    {{-- Photo --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Photo<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="file" name="photo" class="form-control-file" accept="image/*" required>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Email<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="email" name="email" class="form-control" placeholder="Email address" required>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Phone<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="phone" class="form-control" placeholder="Phone number" required>
                        </div>
                    </div>

                    {{-- Facebook --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Facebook Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="facebook_link" class="form-control"
                                placeholder="Facebook profile URL">
                        </div>
                    </div>

                    {{-- LinkedIn --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">LinkedIn Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="linkedin_link" class="form-control"
                                placeholder="LinkedIn profile URL">
                        </div>
                    </div>

                    {{-- Twitter --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Twitter Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="twitter_link" class="form-control"
                                placeholder="Twitter profile URL">
                        </div>
                    </div>

                    {{-- Instagram --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Instagram Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="instra_link" class="form-control"
                                placeholder="Instagram profile URL">
                        </div>
                    </div>

                    {{-- GitHub --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">GitHub Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="github_link" class="form-control" placeholder="GitHub profile URL">
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa fa-dot-circle-o"></i> Submit
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection
