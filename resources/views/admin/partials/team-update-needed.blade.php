<div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
    <span>{{ trans('main.' . ($text ?? 'team_update_needed')) }}</span>
    <form action="{{ route('admin.update_database') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
    </form>
</div>
