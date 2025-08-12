@extends('backend.layouts.master')
@section('main-content')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row m-t-3">
                <div class="col-lg-12">
                    <h2 class="title-1 m-b-25">Team Manage</h2>
                    <div class="mb-3">
                        <a href="{{ route('team_create') }}" class="au-btn au-btn-icon au-btn--green au-btn--small">
                            <i class="zmdi zmdi-plus"></i> Add Item
                        </a>
                    </div>
                    <div class="table-responsive table--no-card m-b-40">
                        <table class="table table-borderless table-striped table-earning" id="team_datatable">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Bio</th>
                                    <th>Photo</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teams as $team)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $team->name ?? 'N/A' }}</td>
                                        <td>{{ $team->designation ?? 'N/A' }}</td>
                                        <td>{{ $team->email ?? 'N/A' }}</td>
                                        <td>{{ $team->phone ?? 'N/A' }}</td>
                                        <td>{{ \Illuminate\Support\Str::words($team->bio, 3, '...') ?? 'N/A' }} </td>

                                        <td>
                                            @if ($team->photo)
                                                <img src="{{ asset('images/teams/' . $team->photo) }}"
                                                    alt="team" width="40" height="30">
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>

                                        <td>
                                             @if ($team->status == 1)
                                                <a href="{{ route('team.status.toggle', $team->id) }}"
                                                    class="badge badge-success"
                                                    onclick="return confirm('Are you sure you want to change status?')">Active</a>
                                            @else
                                                <a href="{{ route('team.status.toggle', $team->id) }}"
                                                    class="badge badge-danger"
                                                    onclick="return confirm('Are you sure you want to change status?')">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-data-feature">
                                                <a class="item" href="{{route('team.edit',  $team->id)}}" data-toggle="tooltip" title="Edit"><i
                                                        class="zmdi zmdi-edit"></i></a>
                                                <form action="{{ route('teams_destroy', $team->id) }}" method="POST" style="display:inline;"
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
