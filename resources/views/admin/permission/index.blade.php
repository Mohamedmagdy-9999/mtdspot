@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.permissions') }}</h1>
            <p>{{ trans('main.permissions_desc') }}</p>
        </div>
    </div>

    @if(!$ready)
        @include('admin.partials.team-update-needed')
    @else
        @forelse($positions as $position)
            <form action="{{ route('admin.permission.update', $position->id) }}" method="POST" class="vv-card">
                @csrf
                @method('PUT')
                <div class="vv-perm__head">
                    <h2>{{ $position->localName() }} <small>({{ $position->members_count }} {{ trans('main.team_members') }})</small></h2>
                    <label class="vv-perm__all"><input type="checkbox" data-check-all> {{ trans('main.select_all') }}</label>
                </div>
                <div class="vv-perm">
                    @foreach($pages as $page)
                        <label class="vv-perm__item">
                            <input type="checkbox" name="permissions[]" value="{{ $page }}" {{ in_array($page, (array) $position->permissions) ? 'checked' : '' }}>
                            <span>{{ trans('main.' . $page) }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="vv-actions justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
                </div>
            </form>
        @empty
            <div class="vv-card vv-empty">
                <p>{{ trans('main.no_positions_yet') }}</p>
                <a href="{{ route('admin.position.index') }}" class="btn btn-primary">{{ trans('main.positions') }}</a>
            </div>
        @endforelse
    @endif
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-check-all]').forEach(function (all) {
    var form = all.closest('form');
    var boxes = form.querySelectorAll('input[name="permissions[]"]');
    var sync = function () {
        all.checked = Array.prototype.every.call(boxes, function (box) { return box.checked; });
    };
    all.addEventListener('change', function () {
        boxes.forEach(function (box) { box.checked = all.checked; });
    });
    boxes.forEach(function (box) { box.addEventListener('change', sync); });
    sync();
});
</script>
@endpush
