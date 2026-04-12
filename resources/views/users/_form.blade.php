@if ($errors->any())
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <h5><i class="icon fas fa-ban"></i> Alert!</h5>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="firstname">First Name <span class="text-danger">*</span></label>

    {!! html()->text('firstname', null)->class('form-control')->placeholder('Enter first name')->required() !!}
    @error('firstname')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="middlename">Middle Name</label>

    {!! html()->text('middlename', null)->class('form-control')->placeholder('Enter middle name') !!}
    @error('middlename')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="lastname">Last Name <span class="text-danger">*</span></label>

    {!! html()->text('lastname')->class('form-control')->required()->placeholder('Enter last name') !!}
    @error('lastname')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email <span class="text-danger">*</span></label>

    {!! html()->email('email', null)->class('form-control')->placeholder('Enter email address')->required() !!}
    @error('email')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="mobile_no">Mobile Number</label>

    {!! html()->text('mobile_no')->class('form-control')->placeholder('Enter mobile number') !!}
    @error('mobile_no')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="password">Password <span class="text-danger">*</span></label>

    {!! html()->password('password')->class('form-control')->placeholder('Enter password')->required() !!}
    @error('password')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="role">Role <span class="text-danger">*</span></label>
    {!! html()->select('role', $roles, $defaultRole ?? null)->class('form-control')->required() !!}
    @error('role')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
            {{ old('is_active') ? 'checked' : '' }}>
        <label class="custom-control-label" for="is_active">
            Active
        </label>
    </div>
</div>
