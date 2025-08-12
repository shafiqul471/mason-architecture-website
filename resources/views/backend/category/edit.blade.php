@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-6 offset-lg-3">
        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="form-horizontal">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header">
                    <strong>Category</strong> Edit
                </div>
                <div class="card-body card-block">
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="category" class="form-control-label">Category<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="category" name="category" value="{{ $category->name }}"
                                class="form-control" required>
                            <span class="help-block">Enter Category name</span>
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="slug" class="form-control-label">Slug</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="slug" name="slug" value="{{ $category->slug }}"
                                class="form-control" readonly>
                            <span class="help-block">Auto slug generator</span>
                            <span class="help-block">
                                @error('slug')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa fa-dot-circle-o"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
