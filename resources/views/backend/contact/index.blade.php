@extends('backend.layouts.master')
@section('main-content')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row m-t-3">
                <div class="col-lg-12">
                    <h2 class="title-1 m-b-25">Client Message</h2>

                    <div class="table-responsive table--no-card m-b-40">
                        <table class="table table-borderless table-striped table-earning" id="contact_datatable">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Sent At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($contacts as $contact)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $contact->name ?? 'N/A' }}</td>
                                        <td>{{ $contact->email ?? 'N/A' }}</td>
                                        <td>{{ $contact->phone ?? 'N/A' }}</td>
                                        <td>{{ $contact->subject ?? 'N/A' }}</td>
                                        <td>{{ \Illuminate\Support\Str::words($contact->message, 5, '...') ?? 'N/A' }}</td>
                                        <td>{{ $contact->created_at ? $contact->created_at->format('d M, Y h:i A') : 'N/A' }}
                                        </td>
                                        <td>
                                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this contact?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm" type="submit" title="Delete">
                                                    <i class="zmdi zmdi-delete"></i>
                                                </button>

                                                <button type="button" class="btn btn-info btn-sm mb-1" data-toggle="modal"
                                                    data-target="#viewContact{{ $contact->id }}">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </button>
                                            </form>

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

    {{-- modal start --}}
    @foreach ($contacts as $contact)
        <div class="modal fade" id="viewContact{{ $contact->id }}" tabindex="-1" role="dialog"
            aria-labelledby="modalLabel{{ $contact->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel{{ $contact->id }}">Contact Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Name:</strong> {{ $contact->name }}</p>
                        <p><strong>Email:</strong> {{ $contact->email }}</p>
                        <p><strong>Phone:</strong> {{ $contact->phone ?? 'N/A' }}</p>
                        <p><strong>Subject:</strong> {{ $contact->subject ?? 'N/A' }}</p>

                     
                        <div class="mt-3">
                            <label><strong>Message:</strong></label>
                            <div class="border rounded p-3 bg-light text-dark" style="white-space: pre-wrap;">
                                {!! nl2br(e($contact->message)) !!}
                            </div>
                        </div>

                        <p class="mt-3"><strong>Submitted at:</strong> {{ $contact->created_at->format('d M, Y h:i A') }}
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    {{-- modal end --}}
@endsection
