{{-- Fields of a team member. $member is null when adding. --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">{{ trans('main.name') }}</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $member->name ?? '') }}" maxlength="100" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">{{ trans('main.email') }}</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $member->email ?? '') }}" maxlength="150" dir="ltr" autocomplete="off" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="phone">{{ trans('main.phone') }}</label>
        <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $member->phone ?? '') }}" maxlength="30" dir="ltr" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="password">{{ trans('main.password') }}</label>
        <input type="password" id="password" name="password" class="form-control" minlength="8" maxlength="100" dir="ltr" autocomplete="new-password" {{ $member ? '' : 'required' }}>
        <small class="text-muted">{{ trans($member ? 'main.password_keep' : 'main.password_hint') }}</small>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="position_id">{{ trans('main.position') }}</label>
        <select id="position_id" name="position_id" class="form-select" required>
            <option value="">—</option>
            @foreach($positions as $position)
                <option value="{{ $position->id }}" {{ old('position_id', $member->position_id ?? '') == $position->id ? 'selected' : '' }}>{{ $position->localName() }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="gender">{{ trans('main.gender') }}</label>
        <select id="gender" name="gender" class="form-select" required>
            <option value="">—</option>
            @foreach(['male', 'female'] as $gender)
                <option value="{{ $gender }}" {{ old('gender', $member->gender ?? '') === $gender ? 'selected' : '' }}>{{ trans('main.' . $gender) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="salary">{{ trans('main.salary') }}</label>
        <input type="number" id="salary" name="salary" class="form-control" value="{{ old('salary', $member->salary ?? '') }}" min="0" step="0.01" dir="ltr" required>
    </div>
    <div class="col-12">
        <label class="form-label" for="image">{{ trans('main.image') }}</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>
</div>
<div class="vv-actions justify-content-end mt-3">
    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
</div>
