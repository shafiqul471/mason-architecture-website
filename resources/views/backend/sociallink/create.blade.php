@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Social Link Create Form</strong>
            </div>
            <form action="{{ route('sociallink_store') }}" method="POST">
                @csrf
                <div class="card-body card-block">

                    {{-- Title --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Title <span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="title" class="form-control"
                                placeholder="Enter social platform name (e.g. Facebook)" required>
                        </div>
                    </div>

                    {{-- Icon --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Icon Class<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="icon" class="form-control" placeholder="e.g. fa fa-facebook" required>
                            <small class="text-muted">Use FontAwesome or other icon class names</small>
                        </div>
                    </div>

                    {{-- Link --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Profile Link<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="link" class="form-control"
                                placeholder="https://facebook.com/yourpage" required>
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
