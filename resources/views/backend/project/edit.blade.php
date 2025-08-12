@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Project Create Form</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('project.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body card-block">

                        {{-- Category --}}
                        <div class="row form-group">
                            <div class="col col-md-3">
                                <label for="select" class=" form-control-label">Select Category<span style="color: red;">*</span></label>
                            </div>
                            <div class="col-12 col-md-9">
                                <select name="category_id" id="select" class="form-control">
                                    <option value="">Please select</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Subcategory --}}
                        {{-- <div class="row form-group">
                            <div class="col col-md-3"><label for="select2">Select Subcategory</label></div>
                            <div class="col-12 col-md-9">
                                <select name="subcategory_id" id="select2" class="form-control">
                                    <option value="">Please select</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ old('subcategory_id', $project->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}

                        {{-- Title --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Project Title<span style="color: red;">*</span></label>
                            <div class="col-12 col-md-9">
                                <input type="text" id="category" name="title" class="form-control"
                                    value="{{ old('title', $project->title) }}">
                            </div>
                        </div>

                        {{-- Slug --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Slug</label>
                            <div class="col-12 col-md-9">
                                <input type="text" id="slug" name="slug" class="form-control" id="slug"
                                    value="{{ old('slug', $project->slug) }}" readonly>
                                <span class="help-block">Auto slug generator</span>
                            </div>
                        </div>

                        {{-- Short Description --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Short Description<span style="color: red;">*</span></label>
                            <div class="col-12 col-md-9">
                                <input type="text" name="short_description" class="form-control"
                                    value="{{ old('short_description', $project->short_description) }}">

                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Description</label>
                            <div class="col-12 col-md-9">
                                <textarea name="description" class="form-control" rows="9">{{ old('description', $project->description) }}</textarea>
                            </div>
                        </div>

                        {{-- Location --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Location</label>
                            <div class="col-12 col-md-9">
                                <input type="text" name="location" class="form-control"
                                    value="{{ old('location', $project->location) }}">
                            </div>
                        </div>

                        {{-- Area --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Area (sqft)</label>
                            <div class="col-12 col-md-9">
                                <input type="number" name="area_sqft" class="form-control"
                                    value="{{ old('area_sqft', $project->area_sqft) }}">

                            </div>
                        </div>

                        {{-- Project Type --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Project Type</label>
                            <div class="col-12 col-md-9">
                                <input type="text" name="project_type" class="form-control"
                                    value="{{ old('project_type', $project->project_type) }}">

                            </div>
                        </div>

                        {{-- Completion Year --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Completion Year</label>
                            <div class="col-12 col-md-9">
                                <input type="number" name="completion_year" class="form-control"
                                    value="{{ old('completion_year', $project->completion_year) }}">
                            </div>
                        </div>

                        {{-- Client Name --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Client Name</label>
                            <div class="col-12 col-md-9">
                                <input type="text" name="client_name" class="form-control"
                                    value="{{ old('client_name', $project->client_name) }}">
                            </div>
                        </div>

                        {{-- Architect Name --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Architect Name</label>
                            <div class="col-12 col-md-9">
                                <input type="text" name="architect_name" class="form-control"
                                    value="{{ old('architect_name', $project->architect_name) }}">
                            </div>
                        </div>

                        {{-- Video URL --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Video URL</label>
                            <div class="col-12 col-md-9">
                                <input type="url" name="video_url" class="form-control"
                                    value="{{ old('video_url', $project->video_url) }}">
                            </div>
                        </div>

                        {{-- Featured Image --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Thumbel Image</label>
                            <div class="col-12 col-md-9">
                                <input type="file" name="featured_image" class="form-control-file" accept="image/*">
                                @if ($project->featured_image)
                                    <img src="{{ asset('images/projects/' . $project->featured_image) }}" width="100"
                                        style="margin-top:10px;">
                                @endif
                            </div>
                        </div>

                        {{-- Gallery Images --}}
                        <div class="row form-group">
                            <label class="col col-md-3">Multiple File input</label>
                            <div class="col-12 col-md-9">
                                <input type="file" name="gallery_images[]" multiple class="form-control-file"
                                    accept="image/*">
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
    </div>
@endsection
