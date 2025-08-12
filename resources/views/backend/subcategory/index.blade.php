@extends('backend.layouts.master')
@section('main-content')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row m-t-3">
                <div class="col-md-12">
                    <!-- DATA TABLE-->
                    <h2 class="title-1 m-b-25">Subcategory Manage</h2>
                    <div class="mb-3">
                        <a href="{{ route('subcategory_create') }}" class="au-btn au-btn-icon au-btn--green au-btn--small">
                            <i class="zmdi zmdi-plus"></i> Add Item
                        </a>
                    </div>

                    <div class="table-responsive table--no-card m-b-40">
                        <table class="table table-borderless table-striped table-earning" id="subc_datatable">
                            <thead>
                                <tr>
                                    <th>SL#</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subcategories as $subcategory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $subcategory->category->name ?? 'N/A' }}</td>
                                        <td>{{ $subcategory->name }}</td>
                                        <td>{{ $subcategory->slug }}</td>
                                        <td>
                                            @if ($subcategory->status == 1)
                                                <a href="{{ route('subcategory.status.toggle', $subcategory->id) }}"
                                                    class="badge badge-success"
                                                    onclick="return confirm('Are you sure you want to change status?')">Active</a>
                                            @else
                                                <a href="{{ route('subcategory.status.toggle', $subcategory->id) }}"
                                                    class="badge badge-danger"
                                                    onclick="return confirm('Are you sure you want to change status?')">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-data-feature">
                                                <a class="item" href="{{ route('subcategories.edit', $subcategory->id) }}"
                                                    data-toggle="tooltip" title="Edit"><i class="zmdi zmdi-edit"></i></a>
                                                <form action="{{ route('subcategories.destroy', $subcategory->id) }}"
                                                    method="POST" style="display:inline;"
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
                    <!-- END DATA TABLE-->
                </div>
            </div>
        </div>
    </div>
@endsection
