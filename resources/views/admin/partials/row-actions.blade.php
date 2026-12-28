{{-- Edit and delete buttons for a table row. Pass `edit` and/or `delete` URLs and the `resource` route name (for example category);
    `name` is shown in the confirmation. `editRoute` is for an edit button that opens another route. --}}
@php
    $account = auth()->guard('admin')->user();
    $mayEdit = !empty($edit) && $account->canRoute($editRoute ?? 'admin.' . $resource . '.edit');
    $mayDelete = !empty($delete) && $account->canRoute('admin.' . $resource . '.destroy');
@endphp
<div class="d-flex gap-2">
    @if($mayEdit)
        <a href="{{ $edit }}" class="vv-icon-btn" title="{{ trans('main.edit') }}" aria-label="{{ trans('main.edit') }}"><i class="fa fa-pencil"></i></a>
    @endif
    @if($mayDelete)
        <form action="{{ $delete }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }} {{ $name ?? '' }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="vv-icon-btn vv-icon-btn--danger" title="{{ trans('main.delete') }}" aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
        </form>
    @endif
</div>
