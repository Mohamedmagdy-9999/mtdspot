{{-- Edit and delete buttons for a table row. Pass `edit` and/or `delete` URLs; `name` is shown in the confirmation. --}}
<div class="d-flex gap-2">
    @if(!empty($edit))
        <a href="{{ $edit }}" class="vv-icon-btn" title="{{ trans('main.edit') }}" aria-label="{{ trans('main.edit') }}"><i class="fa fa-pencil"></i></a>
    @endif
    @if(!empty($delete))
        <form action="{{ $delete }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }} {{ $name ?? '' }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="vv-icon-btn vv-icon-btn--danger" title="{{ trans('main.delete') }}" aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
        </form>
    @endif
</div>
