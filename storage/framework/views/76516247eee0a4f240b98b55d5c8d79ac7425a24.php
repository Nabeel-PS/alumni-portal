<div class="form-group <?php echo e($errors->has('name') ? 'has-error' : ''); ?>">
    <?php echo Form::label('name', 'Title', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::text('name', null, ['class' => 'form-control input-num', 'required' => 'required']); ?>

        <?php echo $errors->first('name', '<p class="help-block">:message</p>'); ?>

    </div>
</div>
<div class="form-group <?php echo e($errors->has('short_description') ? 'has-error' : ''); ?>">
    <?php echo Form::label('short_description', 'Short description', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::text('short_description', null, ['class' => 'form-control input-num', 'required' => 'required']); ?>

        <?php echo $errors->first('short_description', '<p class="help-block">:message</p>'); ?>

    </div>
</div>
<div class="form-group <?php echo e($errors->has('long_description') ? 'has-error' : ''); ?>">
    <?php echo Form::label('long_description', 'Long description', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::textarea('long_description', null, ['class' => 'form-control', 'id' => 'editor1', 'required' => 'required']); ?>

        
        <?php echo $errors->first('long_description', '<p class="help-block">:message</p>'); ?>

    </div>
</div>
<div class="form-group <?php echo e($errors->has('image') ? 'has-error' : ''); ?>">
    <?php echo Form::label('image', 'Image 1', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::file('image', null, ['class' => 'form-control']); ?>

        <?php echo $errors->first('image', '<p class="help-block">:message</p>'); ?>

        <?php if(isset($newsAndEvents) && $newsAndEvents->image != null): ?>
            <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image)); ?>" alt="Generic placeholder image" height="36">
        <?php endif; ?>
    </div>
</div>
<div class="form-group <?php echo e($errors->has('image') ? 'has-error' : ''); ?>">
    <?php echo Form::label('image2', 'Image 2', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::file('image2', null, ['class' => 'form-control']); ?>

        <?php echo $errors->first('image2', '<p class="help-block">:message</p>'); ?>

        <?php if(isset($newsAndEvents) && $newsAndEvents->image2 != null): ?>
            <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image2)); ?>" alt="Generic placeholder image" height="36">
        <?php endif; ?>
    </div>
</div>
<div class="form-group <?php echo e($errors->has('image3') ? 'has-error' : ''); ?>">
    <?php echo Form::label('image3', 'Image 3', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::file('image3', null, ['class' => 'form-control']); ?>

        <?php echo $errors->first('image3', '<p class="help-block">:message</p>'); ?>

        <?php if(isset($newsAndEvents) && $newsAndEvents->image3 != null): ?>
            <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image3)); ?>" alt="Generic placeholder image" height="36">
        <?php endif; ?>
    </div>
</div>
<div class="form-group <?php echo e($errors->has('sort_order') ? 'has-error' : ''); ?>">
    <?php echo Form::label('sort_order', 'Sort Order', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <?php echo Form::number('sort_order', 1, ['class' => 'form-control']); ?>

        <?php echo $errors->first('sort_order', '<p class="help-block">:message</p>'); ?>

    </div>
</div>
<div class="form-group <?php echo e($errors->has('status') ? 'has-error' : ''); ?>">
    <?php echo Form::label('status', 'Status', ['class' => 'col-md-4 control-label']); ?>

    <div class="col-md-12">
        <input type="radio" required value="1" <?php echo e((isset($newsAndEvents) && $newsAndEvents->status==1)?'checked':''); ?> name="status" id="active-radio"><label class="control-label" for="active-radio">Active</label>
        <input type="radio" required value="0" <?php echo e((isset($newsAndEvents) && $newsAndEvents->status==0)?'checked':''); ?> name="status" id="inactive-radio"><label class="control-label" for="inactive-radio">Inactive</label>
        <?php echo $errors->first('status', '<p class="help-block">:message</p>'); ?>

    </div>
</div>
<div class="form-group">
    <div class="col-md-offset-4 col-md-4">
        <?php echo Form::submit(isset($submitButtonText) ? $submitButtonText : 'Create', ['class' => 'btn btn-primary']); ?>

    </div>
</div>

<?php /**PATH C:\xampp\htdocs\alumni\resources\views/admin/news_and_events/form.blade.php ENDPATH**/ ?>