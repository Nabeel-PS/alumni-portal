@extends('admin.layouts.app')
@section('content')
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="block-header">
                    <h2>News and Events #{{ $newsAndEvents->id }}</h2>
                </div>
                <!-- Body Copy -->
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                    {{--<div class="panel-heading">News and Events #{{ $newsAndEvents->id }}</div>--}}
                    <div class="panel-body">
                        <a href="{{ url('/admin/events') }}" title="Back"><button class="btn btn-warning btn-xs"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
                        <br />
                        <br />

                        @if ($errors->any())
                            <ul class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        {!! Form::model($newsAndEvents, [
                            'method' => 'PATCH',
                            'url' => ['/admin/events', $newsAndEvents->id],
                            'class' => 'form-horizontal',
                            'files' => true
                        ]) !!}

                        @include ('admin.news_and_events.form', ['submitButtonText' => 'Update'])

                        {!! Form::close() !!}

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


