@extends("app")
@section('head_title', 'Archive Projects | '.getcong('site_name') )
@section('head_url', Request::url())
@if(!empty($can_slug))
@section('canonical_url', config('app.url').''.$can_slug)
@endif
@section("content")
<div class="pl-0 pr-0 gray-bg m-no-bg mt-24 m-hide bg-white">
    <div class="container p-0">
        <div class="row top-list-row">
            @include("_particles.search_project")
        </div>
    </div>
</div>
<div class="container-xxl pl-0 pr-0">
    <div class="container p-0 m-w-100" id="search_data">
        <div class="row mpl-16 mpr-16 pt-40 mpt-43">
            <h1 class="p-0">Archive Projects</h1>
        </div>
        <div class="section5-sp pl-0 pr-0">
        <?php $i=1; ?>
    	<div class="row pb-70" id="load_more_projects">
    	    <?php
    	    $pc = 0;
        	if(!$projects->isEmpty()){
        	    $pc = count($projects);
        	    $comp_item = session_project();
    	    ?>
	  	    @foreach($projects as $item)
				<?php echo product_item($item); ?>
    		<?php $i++; ?>
    		@endforeach
    		<?php } ?>
    	</div>
    	<input type="hidden" id="count_project" value="0" />
    	<input type="hidden" id="counter" value="0" />
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>

$(window).on('scroll', function() {
    
  if($(window).scrollTop() + $(window).height() >= ($(document).height() - 400)){
        var get_from = $('#count_project').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 12);
        var counter = $('#counter').val();
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_projects',
                data:{
                   "get_from" : get_to,
				   "status" : 5,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res){
                  $('#counter').val(0);
                  $('#load_more_projects').append(res);
                  $('#count_project').val(get_to);
                  var hit = $('#count_project').val();
                  $("#loading_overlay").css("display", "none");
                }
            });
        }
  }
});
$('.carousel').carousel({
  interval: false,
});
</script>
@endpush