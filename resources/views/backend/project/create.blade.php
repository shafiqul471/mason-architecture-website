@extends('backend.layouts.master')
@section('main-content')
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <strong>Project Create Form</strong>
            </div>
            <form action="{{ route('project_store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body card-block">
                    {{-- Project Category  --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="select" class=" form-control-label">Select Category<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <select name="category_id" id="select" class="form-control">
                                <option value="">Please select</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- Project Subcategory  --}}
                    {{-- <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="select2" class=" form-control-label">Select Subcategory</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <select name="subcategory_id" id="select2" class="form-control">
                                <option value="">Please select</option>
                                @foreach ($subcategories as $subcategory)
                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div> --}}

                    {{-- Project Title  --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="hf-email" class=" form-control-label">Project Title<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="category" name="title" placeholder="Enter Title..."
                                class="form-control" required>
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

                    {{-- Project Short Description --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="text-input" class=" form-control-label">Project Short Description<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="text-input" name="short_description" placeholder="Short Description"
                                class="form-control" required>
                        </div>
                    </div>

                    {{-- Project Description --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="textarea-input" class=" form-control-label">Project Description<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <textarea name="description" id="textarea-input" rows="9" placeholder="Content..." class="form-control"
                                style="height: 132px;"></textarea>
                        </div>
                    </div>

                    {{-- Project Location --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Project Location</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="location" placeholder="Enter project location..."
                                class="form-control">
                        </div>
                    </div>

                    {{-- Area (in Square Feet) --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Project Area (sqft)</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="number" name="area_sqft" placeholder="Enter total area in square feet..."
                                class="form-control">
                        </div>
                    </div>

                    {{-- Project Type --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Project Type</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="project_type"
                                placeholder="Enter type of project (e.g. Residential, Commercial)..." class="form-control">
                        </div>
                    </div>

                    {{-- Completion Year --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Completion Year</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="number" name="completion_year" placeholder="Enter project completion year..."
                                class="form-control">
                        </div>
                    </div>

                    {{-- Client Name --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Client Name</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="client_name" placeholder="Enter name of the client..."
                                class="form-control">
                        </div>
                    </div>

                    {{-- Architect Name --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Architect Name</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="text" name="architect_name" placeholder="Enter name of the architect..."
                                class="form-control">
                        </div>
                    </div>

                    {{-- Project Video URL --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label class="form-control-label">Project Video URL</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="url" name="video_url"
                                placeholder="Enter video URL (YouTube, Vimeo, etc.)..." class="form-control">
                        </div>
                    </div>

                    {{-- Project thumbel File --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="file-input" class=" form-control-label">Thumbel Image<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="file" id="file-input" name="featured_image" class="form-control-file"
                                accept="image/*" required>
                        </div>
                    </div>

                    {{-- Project Multiple File --}}
                    <div class="row form-group">
                        <div class="col col-md-3">
                            <label for="file-multiple-input" class=" form-control-label">Multiple File input</label>
                        </div>
                        <div class="col-12 col-md-9">
                            <input type="file" id="file-multiple-input" name="gallery_images[]" multiple=""
                                class="form-control-file" accept="image/*">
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
