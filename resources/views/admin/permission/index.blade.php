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
                @php
                    $granted = App\Models\Admin::normalizePermissions((array) $position->permissions);
                    $me = auth()->guard('admin')->user();
                    $changeable = $me->canRoute('admin.permission.update') && $me->canChangePosition($position);
                @endphp
                <div class="vv-perm__head">
                    <h2>{{ $position->localName() }} <small>({{ $position->members_count }} {{ trans('main.team_members') }})</small></h2>
                    <label class="vv-perm__all"><input type="checkbox" data-check-all {{ $changeable ? '' : 'disabled' }}> {{ trans('main.select_all') }}</label>
                </div>
                <div class="table-responsive">
                    <table class="table vv-perm">
                        <thead>
                            <tr>
                                <th>{{ trans('main.page_name') }}</th>
                                @foreach($actions as $action)
                                    <th>{{ trans('main.act_' . $action) }}</th>
                                @endforeach
                                <th>{{ trans('main.all') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page => $available)
                                <tr>
                                    <th scope="row">{{ trans('main.' . $page) }}</th>
                                    @foreach($actions as $action)
                                        <td>
                                            @if(isset($available[$action]))
                                                <input type="checkbox" name="permissions[]" value="{{ $page . '.' . $action }}" data-action="{{ $action }}" aria-label="{{ trans('main.' . $page) }}: {{ trans('main.act_' . $action) }}" {{ in_array($page . '.' . $action, $granted, true) ? 'checked' : '' }} {{ $changeable && $me->covers([$page . '.' . $action]) ? '' : 'disabled' }}>
                                            @else
                                                <span aria-hidden="true">–</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td><input type="checkbox" data-check-row aria-label="{{ trans('main.' . $page) }}: {{ trans('main.select_all') }}" {{ $changeable ? '' : 'disabled' }}></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($changeable)
                <div class="vv-actions justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
                </div>
                @endif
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
    var boxes = function (scope) { return Array.from(scope.querySelectorAll('input[name="permissions[]"]:not(:disabled)')); };
    var checked = function (box) { return box.checked; };
    var sync = function () {
        all.checked = boxes(form).length > 0 && boxes(form).every(checked);
        form.querySelectorAll('tbody tr').forEach(function (row) {
            row.querySelector('[data-check-row]').checked = boxes(row).length > 0 && boxes(row).every(checked);
        });
    };

    form.addEventListener('change', function (event) {
        var box = event.target;
        if (box === all) {
            boxes(form).forEach(function (item) { item.checked = all.checked; });
        } else if (box.hasAttribute('data-check-row')) {
            boxes(box.closest('tr')).forEach(function (item) { item.checked = box.checked; });
        } else if (box.dataset.action === 'view' && !box.checked) {
            // A page that cannot be seen cannot be worked on
            boxes(box.closest('tr')).forEach(function (item) { item.checked = false; });
        } else if (box.checked) {
            box.closest('tr').querySelector('[data-action="view"]').checked = true;
        }
        sync();
    });
    sync();
});
</script>
@endpush
