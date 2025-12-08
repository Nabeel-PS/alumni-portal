@extends('admin.layouts.app')
@section('content')
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="block-header">
                    <h2>News and Events</h2>
                </div>
                <!-- Body Copy -->
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            {{--<div class="panel-heading">News and Events</div>--}}
                            <div class="panel-body">
                                <a href="{{ route('admin.events.create') }}" class="btn btn-success btn-sm" title="Create New Banner">
                                    <i class="fa fa-plus" aria-hidden="true"></i> Create New
                                </a>

                                <div class="table-responsive events-datatable">
                                    <table id="datatable-buttons-event" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>ID</th><th>Title</th><th>Image</th><th>Sort Order</th><th>Status</th><th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($news_and_events as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td><img class="d-flex mr-3" src="{{ asset('events/'.$item->image) }}" alt="Generic placeholder image" height="36"></td>
                                                <td>{{ $item->sort_order }}</td>
                                                <td>{{ $item->status==1?'Active':'In-active' }}</td>
                                                <td>
                                                    <a href="{{ route('admin.events.show', $item->id) }}" title="View Banner"><button class="btn btn-info btn-xs"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                                    <a href="{{ route('admin.events.edit', $item->id) }}" title="Edit Banner"><button class="btn btn-primary btn-xs"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
                                                    {!! Form::open([
                                                        'method'=>'DELETE',
                                                        'url' => route('admin.events.delete', $item->id),
                                                        'style' => 'display:inline'
                                                    ]) !!}
                                                        {!! Form::button('<i class="fa fa-trash-o" aria-hidden="true"></i> Delete', array(
                                                                'type' => 'submit',
                                                                'class' => 'btn btn-danger btn-xs',
                                                                'title' => 'Delete Banner',
                                                                'onclick'=>'return confirm("Confirm delete?")'
                                                        )) !!}
                                                    {!! Form::close() !!}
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
                <!-- #END# Body Copy -->
                <!-- Headings -->

                <!-- #END# Unordered List -->
            </div>
        </div>
    </div>
@endsection
@push('jscript')
    <script type="text/javascript">

        var table = $("#datatable-buttons-event").DataTable().buttons().disable();
    </script>
@endpush


