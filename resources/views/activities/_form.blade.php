<div class="row">
    <div class="col-md-6">
        <label for="activity_type">Activity Type</label>

        {!! html()->select('activity_type_id', $activityTypes->pluck('name', 'id'), null)->class('form-control')->required() !!}

    </div>
    <div class="col-md-6">
        <label for="title">Title</label>
        {!! html()->text('title', null)->class('form-control')->required()->placeholder('Enter event title') !!}
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        {!! html()->label('Description', 'description') !!}
        {!! html()->textarea('description', null)->class('form-control')->rows(4)->placeholder('Enter event description') !!}
    </div>
    <div class="col-md-6">
        {!! html()->label('Start Date & Time', 'start_datetime') !!}
        {!! html()->datetime('start_datetime', null)->class('form-control')->required() !!}

        {!! html()->label('End Date & Time', 'end_datetime') !!}
        {!! html()->datetime('end_datetime', null)->class('form-control') !!}
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        {!! html()->label('Venue', 'venue') !!}
        {!! html()->text('venue', null)->class('form-control')->placeholder('Enter venue') !!}
    </div>
    <div class="col-md-6">
        {!! html()->label('Training Provider', 'training_provider') !!}
        {!! html()->text('training_provider', null)->class('form-control')->placeholder('Enter training provider') !!}
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        {!! html()->label('Registration Fee', 'registration_fee') !!}
        {!! html()->number('registration_fee', null)->class('form-control')->placeholder('0.00') !!}</div>
    <div class="col-md-6">
        {!! html()->label('Budget Amount', 'budget_amount') !!}
        {!! html()->number('budget_amount')->class('form-control')->placeholder('0.00') !!}
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        {!! html()->label('Max Participants', 'max_participants') !!}
        {!! html()->number('max_participants', null, 1)->class('form-control')->placeholder('Enter max participants') !!}
        <label for="status">Event Status</label>
        {!! html()->select('activity_status_id', $activityStatus, null)->class('form-control') !!}
    </div>
    <div class="col-md-2">
        <label for="">Select Options</label>
        <div class="checkbox">
            <label>
                {!! html()->checkbox('requires_evaluation', null, false) !!} Requires Evaluation
            </label>
        </div>
        <div class="checkbox">
            <label>
                {!! html()->checkbox('certificate_enabled', null, false) !!} Certificate Enabled
            </label>
        </div>

    </div>
    <div class="col-md-4">
        {!! html()->label('Notes', 'notes') !!}
        {!! html()->textarea('notes', null)->class('form-control')->rows(3)->placeholder('Additional notes') !!}
    </div>
</div>
