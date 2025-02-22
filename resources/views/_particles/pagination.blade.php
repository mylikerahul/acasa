<?php $link_limit = 11; ?>
@if ($paginator->lastPage() > 1)
 
      <div class="pagination-box mp-20">
			<ul class="list-inline">
			    <li class="{{ ($paginator->currentPage() == 1) ? ' disabled' : '' }} pull-left">
			        <a href="{{ $paginator->url(1) }}"><img style="padding-right:12px;" src="{{URL::asset('public/assets/arrow-left.png')}}" /><span class="m-hide">Previous</span></a>
			    </li>
			    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
			       <?php 
			       $half_total_links = floor($link_limit / 2); 
			       $from = $paginator->currentPage() - $half_total_links;
                   $to = $paginator->currentPage() + $half_total_links;
                   if ($paginator->currentPage() < $half_total_links) {
                       $to += $half_total_links - $paginator->currentPage();
                    }
                    if ($paginator->lastPage() - $paginator->currentPage() < $half_total_links) {
                        $from -= $half_total_links - ($paginator->lastPage() - $paginator->currentPage()) - 1;
                    }
			       ?>
			       @if ($from < $i && $i < $to)
			        <li class="{{ ($paginator->currentPage() == $i) ? ' active' : '' }}">
			            <a href="{{ $paginator->url($i) }}#blog_header">{{ $i }}</a>
			        </li>
			       @endif
			    @endfor
			    <li class="{{ ($paginator->currentPage() == $paginator->lastPage()) ? ' disabled' : '' }} pull-right">
			        <a href="{{ $paginator->url($paginator->lastPage()) }}" ><span class="m-hide">Next </span><img style="padding-left:12px;" src="{{URL::asset('public/assets/arrow-right.png')}}" /></a>
			    </li>
			</ul>
	</div>
 
@endif

 