<div class="form-group {{ $errors->has('name') ? 'has-error' : ''}}">
    {!! Form::label('name', 'Title', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::text('name', null, ['class' => 'form-control input-num', 'required' => 'required']) !!}
        {!! $errors->first('name', '<p class="help-block">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('short_description') ? 'has-error' : ''}}">
    {!! Form::label('short_description', 'Short description', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::text('short_description', null, ['class' => 'form-control input-num', 'required' => 'required']) !!}
        {!! $errors->first('short_description', '<p class="help-block">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('long_description') ? 'has-error' : ''}}">
    {!! Form::label('long_description', 'Long description', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::textarea('long_description', null, ['class' => 'form-control', 'id' => 'editor1', 'required' => 'required']) !!}
        {{--<textarea cols="80" id="editor1" class="form-control ckeditor" name="message" required></textarea>--}}
        {!! $errors->first('long_description', '<p class="help-block">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('image') ? 'has-error' : ''}}">
    {!! Form::label('image', 'Image 1', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::file('image', null, ['class' => 'form-control']) !!}
        {!! $errors->first('image', '<p class="help-block">:message</p>') !!}
        @if(isset($newsAndEvents) && $newsAndEvents->image != null)
            <img class="d-flex mr-3" src="{{ asset('events/'.$newsAndEvents->image) }}" alt="Generic placeholder image" height="36">
        @endif
    </div>
</div>
<div class="form-group {{ $errors->has('image') ? 'has-error' : ''}}">
    {!! Form::label('image2', 'Image 2', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::file('image2', null, ['class' => 'form-control']) !!}
        {!! $errors->first('image2', '<p class="help-block">:message</p>') !!}
        @if(isset($newsAndEvents) && $newsAndEvents->image2 != null)
            <img class="d-flex mr-3" src="{{ asset('events/'.$newsAndEvents->image2) }}" alt="Generic placeholder image" height="36">
        @endif
    </div>
</div>
<div class="form-group {{ $errors->has('image3') ? 'has-error' : ''}}">
    {!! Form::label('image3', 'Image 3', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::file('image3', null, ['class' => 'form-control']) !!}
        {!! $errors->first('image3', '<p class="help-block">:message</p>') !!}
        @if(isset($newsAndEvents) && $newsAndEvents->image3 != null)
            <img class="d-flex mr-3" src="{{ asset('events/'.$newsAndEvents->image3) }}" alt="Generic placeholder image" height="36">
        @endif
    </div>
</div>
<div class="form-group {{ $errors->has('sort_order') ? 'has-error' : ''}}">
    {!! Form::label('sort_order', 'Sort Order', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        {!! Form::number('sort_order', 1, ['class' => 'form-control']) !!}
        {!! $errors->first('sort_order', '<p class="help-block">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('status') ? 'has-error' : ''}}">
    {!! Form::label('status', 'Status', ['class' => 'col-md-4 control-label']) !!}
    <div class="col-md-12">
        <input type="radio" required value="1" {{ (isset($newsAndEvents) && $newsAndEvents->status==1)?'checked':'' }} name="status" id="active-radio"><label class="control-label" for="active-radio">Active</label>
        <input type="radio" required value="0" {{ (isset($newsAndEvents) && $newsAndEvents->status==0)?'checked':'' }} name="status" id="inactive-radio"><label class="control-label" for="inactive-radio">Inactive</label>
        {!! $errors->first('status', '<p class="help-block">:message</p>') !!}
    </div>
</div>
<div class="form-group">
    <div class="col-md-offset-4 col-md-4">
        {!! Form::submit(isset($submitButtonText) ? $submitButtonText : 'Create', ['class' => 'btn btn-primary']) !!}
    </div>
</div>

