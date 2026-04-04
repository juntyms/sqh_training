<div class="form-group">
    {!! html()->label('Full Name', 'fullname')->class('control-label') !!}
    {!! html()->text('fullname', $speaker->fullname ?? null)->class('form-control')->required()->placeholder('Enter full name') !!}
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! html()->label('Email', 'email')->class('control-label') !!}
            {!! html()->email('email', $speaker->email ?? null)->class('form-control')->placeholder('Enter email') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! html()->label('Mobile', 'mobile_no')->class('control-label') !!}
            {!! html()->text('mobile_no', $speaker->mobile_no ?? null)->class('form-control')->placeholder('Enter phone number') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! html()->label('Organization', 'organization')->class('control-label') !!}
            {!! html()->text('organization', $speaker->organization ?? null)->class('form-control')->placeholder('Enter organization') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! html()->label('Designation', 'designation')->class('control-label') !!}
            {!! html()->text('designation', $speaker->designation ?? null)->class('form-control')->placeholder('Enter designation') !!}
        </div>
    </div>
</div>

<div class="form-group">
    {!! html()->label('Bio', 'bio')->class('control-label') !!}
    {!! html()->textarea('bio', $speaker->bio ?? null)->class('form-control')->rows(4)->placeholder('Enter brief bio') !!}
</div>
