@if($items->hasPages())
<div class="pager">
    @if($items->previousPageUrl()) <a class="link" href="{{ $items->previousPageUrl() }}">Prejšnja</a> @endif
    <span>Stran {{ $items->currentPage() }} od {{ $items->lastPage() }}</span>
    @if($items->nextPageUrl()) <a class="link" href="{{ $items->nextPageUrl() }}">Naslednja</a> @endif
</div>
@endif
