@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-6 offset-lg-3">

        <div class="card">
            <div class="card-header">
                <strong>Subcategory</strong> Add
            </div>
                <form action="{{ route('subcategory_store') }}" method="post" class="form-horizontal">
                @csrf
                <div class="card-body card-block">
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="select" class="form-control-label">Subcategory Select<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <select name="cat_id" class="form-control select2">
                                <option disabled selected>-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="hf-email" class=" form-control-label">Sub Category<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="category" name="subcategory" placeholder="Enter Category..."
                                class="form-control" required>
                            <span class="help-block">Enter Subcategory name</span>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="hf-password" class=" form-control-label">Slug</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="slug" name="slug" placeholder="Slug" class="form-control"
                                readonly>
                            <span class="help-block">Auto slug generator</span>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="select" class=" form-control-label">Display Show</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <select name="status" id="select" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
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




