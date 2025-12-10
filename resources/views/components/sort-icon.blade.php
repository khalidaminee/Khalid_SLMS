@props(['sortBy','sortAsc','sortField'])

@if($sortBy == $sortField)
    @if($sortAsc)
        <span class="w-4 h-4 ml-2">
            <i class="fa fa-caret-down"></i>
        </span>
    @endif
    @if(!$sortAsc)
        <span class="w-4 h-4 ml-2">
            <i class="fa fa-caret-up"></i>
        </span>
    @endif
@endif