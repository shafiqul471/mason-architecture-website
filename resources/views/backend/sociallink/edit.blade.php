@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Social Link Edit Form</strong>
            </div>
            <form action="{{ route('sociallink.update', $sociallink->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body card-block">

                    {{-- Title --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Title <span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $sociallink->title) }}" required>
                        </div>
                    </div>

                    {{-- Icon --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Icon Class</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="icon" class="form-control"
                                value="{{ old('icon', $sociallink->icon) }}" placeholder="e.g. fa fa-facebook">
                            <small class="text-muted">Use FontAwesome or other icon class names</small>
                        </div>
                    </div>

                    {{-- Link --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Profile Link</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="link" class="form-control"
                                value="{{ old('link', $sociallink->link) }}" placeholder="https://your-profile.com">
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa fa-check-circle"></i> Update
                    </button>
                    <a href="{{ route('sociallink_index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection
