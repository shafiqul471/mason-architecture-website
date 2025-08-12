@extends('backend.layouts.master')
@section('main-content')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row m-t-3">
                <div class="col-lg-12">
                    <h2 class="title-1 m-b-25">sociallink Manage</h2>
                    <div class="mb-3">
                        <a href="{{ route('sociallink_create') }}" class="au-btn au-btn-icon au-btn--green au-btn--small">
                            <i class="zmdi zmdi-plus"></i> Add Item
                        </a>
                    </div>
                    <div class="table-responsive table--no-card m-b-40">
                        <table class="table table-borderless table-striped table-earning">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Name</th>
                                    <th>Icon</th>
                                    <th>Url</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sociallinks as $sociallink)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $sociallink->title ?? 'N/A' }}</td>
                                        <td>{{ $sociallink->icon ?? 'N/A' }}</td>                                  
                                        <td>{{ $sociallink->link ?? 'N/A' }}</td>                                  
                                        <td>
                                             @if ($sociallink->status == 1)
                                                <a href="{{ route('sociallink.status.toggle', $sociallink->id) }}"
                                                    class="badge badge-success"
                                                    onclick="return confirm('Are you sure you want to change status?')">Active</a>
                                            @else
                                                <a href="{{ route('sociallink.status.toggle', $sociallink->id) }}"
                                                    class="badge badge-danger"
                                                    onclick="return confirm('Are you sure you want to change status?')">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-data-feature">
                                                <a class="item" href="{{route('sociallink.edit',  $sociallink->id)}}" data-toggle="tooltip" title="Edit"><i
                                                        class="zmdi zmdi-edit"></i></a>
                                                <form action="{{ route('sociallinks_destroy', $sociallink->id) }}" method="POST" style="display:inline;"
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
