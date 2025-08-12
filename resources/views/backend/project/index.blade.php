@extends('backend.layouts.master')
@section('main-content')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row m-t-3">
                <div class="col-lg-12">
                    <h2 class="title-1 m-b-25">Project Manage</h2>
                    
                    <div class="mb-3">
                        <a href="{{ route('project_create') }}" class="au-btn au-btn-icon au-btn--green au-btn--small">
                            <i class="zmdi zmdi-plus"></i> Add Item
                        </a>
                    </div>
                    <div class="table-responsive table--no-card m-b-40">
                        <table class="table table-borderless table-striped table-earning" id="project_datatable">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Project Name</th>
                                    <th>Cat_Name</th>
                                    {{-- <th>Subcat_Name</th> --}}
                                    <th>Short_Descrip</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Multiple Image</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($projects as $project)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Illuminate\Support\Str::words($project->title, 2, '...') ?? 'N/A' }}
                                        <td>{{ $project->category?->name ?? 'N/A' }}</td>
                                        {{-- <td>{{ $project->subcategory?->name ?? 'N/A' }}</td> --}}
                                        <td>{{ \Illuminate\Support\Str::words($project->short_description, 2, '...') ?? 'N/A' }}
                                        <td>{{ \Illuminate\Support\Str::words($project->description, 2, '...') ?? 'N/A' }}
                                        </td>

                                        <td>
                                            @if ($project->featured_image)
                                                <img src="{{ asset('images/projects/' . $project->featured_image) }}"
                                                    alt="Thumbnail" width="40" height="40">
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $galleryImages = json_decode($project->gallery_images, true);
                                                $totalImages = is_array($galleryImages) ? count($galleryImages) : 0;
                                            @endphp

                                            @if ($totalImages > 0)
                                                @foreach (array_slice($galleryImages, 0, 2) as $image)
                                                    <img src="{{ asset('images/projects/' . $image) }}" alt="Gallery Image"
                                                        width="40" height="40">
                                                @endforeach

                                                @if ($totalImages > 2)
                                                    <span class="text-muted">...</span>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>

                                        <td>
                                             @if ($project->status == 1)
                                                <a href="{{ route('project.status.toggle', $project->id) }}"
                                                    class="badge badge-success"
                                                    onclick="return confirm('Are you sure you want to change status?')">Active</a>
                                            @else
                                                <a href="{{ route('project.status.toggle', $project->id) }}"
                                                    class="badge badge-danger"
                                                    onclick="return confirm('Are you sure you want to change status?')">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-data-feature">
                                                <a class="item" href="{{route('project.edit',  $project->id)}}" data-toggle="tooltip" title="Edit"><i
                                                        class="zmdi zmdi-edit"></i></a>
                                                <form action="{{ route('projects_destroy', $project->id) }}" method="POST" style="display:inline;"
                                                    onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                    @csrf @method('DELETE')
                                                    <button class="item" type="submit" data-toggle="tooltip"
                                                        title="Delete"><i class="zmdi zmdi-delete"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
