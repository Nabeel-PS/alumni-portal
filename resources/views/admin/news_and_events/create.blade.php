@extends('admin.layouts.app')
@section('content')
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="block-header">
                    <h2>News and Events - Create</h2>
                </div>
                <!-- Body Copy -->
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            {{--<div class="panel-heading">Add</div>--}}
                    <div class="panel-body">
                        <a href="{{ route('admin.events') }}" title="Back"><button class="btn btn-warning btn-xs"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
                        <br />
                        <br />

                        @if ($errors->any())
                            <ul class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <form method="POST" action="{{ route('admin.events.store') }}" class="form-horizontal" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        @include ('admin.news_and_events.form')

                        </form>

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

