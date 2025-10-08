<div class="row">
    <div class="col-sm-12 col-md-5">
        <div class="dataTables_info">Showing {{$paginator->firstItem()}} to {{$paginator->lastItem()}} of {{$paginator->total()}} entries</div>
    </div>
    <div class="col-sm-12 col-md-7">
        <div class="dataTables_paginate paging_simple_numbers">
            <ul class="pagination" style="justify-content: flex-end;">
                <li class="paginate_button page-item previous @if($paginator->currentPage()<=1) disabled @endif">
                    <a href="{{$paginator->previousPageUrl()}}" class="page-link">Previous</a>
                </li>
                <li class="paginate_button page-item next @if(!$paginator->hasMorePages()) disabled @endif">
                    <a href="{{$paginator->nextPageUrl()}}" class="page-link">Next</a>
                </li>
            </ul>
        </div>
    </div>
</div>
