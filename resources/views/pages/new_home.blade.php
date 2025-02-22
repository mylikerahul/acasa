@php
use Illuminate\Support\Str;
@endphp
@extends("app")
@section('head_image', config('app.url').'public/assets/logo' . '.png' . '.webp')
@section("content")

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500&display=swap');
.f-fra{font-family: 'Fraunces', serif !important;}
.f-dm{font-family: 'DM Sans', sans-serif !important;}
#text_slider{position: absolute;}
.tslide{display:none;}
.dev-item:hover a.hover-show{display:block !important;}
.select2-container{width:100% !important;}
.bg-black {background: #141414 !important;padding: 11px 20px !important;font-weight: 600 !important;}
.compare_btn{background: #F7F7F7 !important;border: 0px !important;color: #141414 !important;line-height: 24px !important;font-weight: 600 !important;    padding: 12px 24px !important;}
.absolute-item {border-radius:unset;background: linear-gradient(78.45deg, rgba(0, 0, 0, 0.8) 10.62%, rgba(0, 0, 0, 0) 33.61%), url(.jpg);left: 0;bottom: 0;right: 0;top: 0;}
.absolute-item .abso-item{bottom: 48px;left: 48px;position: absolute;}
.btn-tag, .btn-tag:hover{background: #EEEEEE !important;backdrop-filter: blur(5.5px);color: #151515 !important;line-height: 18px !important;letter-spacing: 0.03em;padding: 3px 10px !important;border-radius: 19px !important;text-transform: uppercase;font-weight: 500 !important;font-size: 14px !important;border: 0px !important;}
.fheading{font-family: 'Playfair Display';line-height: 42px;font-size: 42px;font-weight: 400 !important;letter-spacing: -0.04em;color: #F7F7F7 !important;}
.fheading svg{margin-left:8px;}
.absolute-item .abso-item p{font-family: 'Inter';margin:0;font-style: normal;font-weight: 400;font-size: 24px;line-height: 32px;color: #E2E2E2;}
.fheading:hover svg{transition: transform 140ms;transform: translate(4px, -5px);transition-delay: 300ms;}
.featured-info {border-top: 1px solid #EEEEEE;padding: 8px;color: #545454;}
.fw-400{font-weight: 400 !important;}
.pr-55{padding-right: 55px;}
.pr-32{padding-right: 32px;}
.lh-72{line-height: 72px !important;}
#search .dropdown-menu{z-index: 5;}
.select2-container--open .select2-dropdown--below{z-index: 5;}
.lh-1_2{line-height: 1.2 !important;}
.pr-10p{padding-right: 10%;}
.crop {background-size: cover !important;height: 240px;}
.fs-24{font-size: 24px !important;}
.blog-border {padding: 16px 26px 24px 26px;}
.pt-20{padding-top: 20px !important;}
.pb-64{padding-bottom: 64px !important;}
.pt-64{padding-top: 64px !important;}
.pt-112{padding-top: 112px !important;}
.blog-title1 {min-height: 95px;}
.c-cb{color: #CBCBCB;}
.fs-72{font-size: 72px;}
.pr-40{padding-right: 40px;}
.mh-96 {min-height: 96px;}
.p-36-64{padding: 36px 64px !important;}
.p-36-28{padding: 36px 28px !important;}
.featured-info li{color: #545454 !important;}
#keyword{padding: 14px 40px !important;overflow: hidden !important;max-height: 50px !important;}
.absolute-item-2{position: absolute; top: 35px; left: 28px;}
.project_loop .crop{border-radius:0 !important;max-height:640px !important;min-height:640px !important;}
@media only screen and (max-width: 1276px){
	#text_slider{display: contents;}
}
@media only screen and (min-width: 768px) and (max-width: 991px){
	.t-show{display: block !important;}
}
@media only screen and (max-width: 768px){
	.absolute-item {background: linear-gradient(0deg, rgba(0, 0, 0, 0.8) 2.95%, rgba(0, 0, 0, 0) 27.17%), url(.jpg);}
	.project_loop .crop{max-height:496px !important;min-height:496px !important;}
	.pt-87 {padding-top: 46px;}
	.bg-black{background: #141414 !important;padding: 9px 20px !important;font-weight: 600 !important;color: #F7F7F7 !important;}
	.shedule_btn{padding: 13px 20px !important;}
	.m-height-152{min-height:152px;}
	.feature_property{min-height: 566px;}
	.mpt-36{padding-top: 36px !important;}
	.mpb-36{padding-bottom: 36px !important;}
	.mpb-48{padding-bottom: 48px !important;}
	.absolute-item .abso-item{right: 16px; left: 16px; bottom: 16px;}
	.fheading, .t-heading {font-size: 28px !important;}
	.absolute-item .abso-item p{font-size: 18px !important;line-height: 28px !important;}
	.tour-container{background: none;}
	.mpt-30{padding-top: 30px !important;}
	.mpt-56{padding-top: 56px !important;}
	.m-text-left{text-align: left !important;}
}
@media only screen and (max-width: 767px){
	.m-pl-0{padding-left: 0px !important;}
	.m-pr-0{padding-right: 0px !important;}
	.m-pr-10{padding-right: 10px !important;}
	.m-pt-20{padding-top: 20px;}
}
.home_slider .card-header{display:none;}
.compare-container {background: #F7F7F7;}
.c75{color:#757575 !important;}
.c14{color:#141414 !important;}
.lh-600{line-height:60px !important;}
</style>
	<div class="container-xx p-0 bg-white">
		<div class="container pl-0 pr-0 mm-0 m-w-100">
			<div class="section1">
				<div class="row pt-94 pb-56 mpt-56 mpb-0">
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-6 sec1-left pl-0 pr-0 pb-32" id="bg-left">
						<?php $block = DB::table('webcontrol')->select('*')->where('slug', 'new-home')->first(); ?>
						<h1 id="h1-header" class="m-height-152 pf">We're Happy To Help You Source the Best 
						<span id="text_slider">
							<span class="tslide text-orange s1">&nbsp;Home</span>
							<span class="tslide text-orange s2">&nbsp;Villa</span>
							<span class="tslide text-orange s3">&nbsp;Townhouse</span>
							<span class="tslide text-orange s4">&nbsp;Apartment</span>
						</span>
							<?php //echo $block->heading; ?></h1>
						<p id="p-header">
							<?php 
							$cou = (!empty($_COOKIE['country']))? $_COOKIE['country'] : '';
							if($cou == 'Dubai'){
								echo strip_tags($block->descriptions_other);
							}else{
								echo strip_tags($block->descriptions);
							}
							?>
						</p>
						<a href="{{url('/about-us')}}" class="btn btn-outline pull-left" style="margin-right: 12px;">Learn More</a>
						<!--<p><span><img src="{{url('/public/assets/circle.png')}}" /></span> New properties added and sales ends in 4 days</p>-->
					</div>
					<div class="col-12 col-sm-12 col-md-5 col-xl-5 col-xxl-5 offset-md-1 b_title" id="bg-right">
						<div class="w-100 buy-container m-pl-0 m-pr-0 mpt-24 mpb-24">
							{!! Form::open(array('url' => 'property-search','class'=>'','id'=>'search','role'=>'form')) !!}
							<div class="row">
							<h3 class="form-heading m-0 pl-0 pr-0 pb-12">Search your Favourite Home</h3>
								<div class="col-12 pb-12 pl-0 pr-0 relative">
								<img class="search-img" alt="Charm" src="{{ URL::asset('public/assets/charm_search.webp') }}" />
									<select name="keyword[]" id="keyword" multiple class="form-control" placeholder="Enter your locations">
									</select>
								</div>
							</div>
							<ul class="list-inline row m-0">
								<li class="list-inline-item dropdown col-6 pl-0 m-0">
									<div class="togg box type_togg">
										<span class="text-start pull-left" id="type-choose">Type</span> 
										<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
										<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
									</div>
									<div class="dropdown-menu drop-container newdrop" id="s_type">
										 <?php $form_pro = (!empty($_REQUEST['for_prop']))? $_REQUEST['for_prop'] :''; ?>
										<div class="s_heading">Types of Properties</div>
										<div class="row">
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="ready_to_move"><input type="checkbox" class="for_prop" id="ready_to_move" name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move">Ready to move in</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="under_construction"><input type="checkbox" class="for_prop" id="under_construction" name="for_prop[]" value="under construction" data-item="Under Construction" /><label for="under_construction">Under construction</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="apartment"><input type="checkbox" class="for_prop" id="apartment" name="for_prop[]" value="apartment" data-item="Apartment" /><label for="apartment">Apartment</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="Villa"><input type="checkbox" class="for_prop" id="Villa" name="for_prop[]" value="villa" data-item="Villa" /><label for="Villa">Villa</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="townhouse"><input type="checkbox" class="for_prop" id="townhouse" name="for_prop[]" value="townhouse" data-item="Town house" /><label for="townhouse">Town house</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="sale"><input type="checkbox" class="for_prop" id="sale" name="for_prop[]" value="Resale" data-item="Sale" /><label for="sale">Sale</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="new_development"><input type="checkbox" class="for_prop" id="new_development" name="for_prop[]" value="Off plan" data-item="New Development" /><label for="new_development">New Development</label></label></div>
											<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="rent"><input type="checkbox" class="for_prop" id="rent" name="for_prop[]" value="Rental" data-item="Rent" /><label for="rent">Rent</label></label></div>
										</div>
										<div class="clearfix"></div>
										<div class="col-12 text-center p-0 row">
											<button type="reset" id="reset_type" class="btn btn-outline col-4 pull-left">Reset</button>
											<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
										</div>
									</div>
								</li>
								<li class="list-inline-item dropdown col-6 pl-0 pr-0">
									<div class="togg box bed_togg">
										<?php 
											if(@$_COOKIE['country'] == 'Dubai'){
												$room = 'Bedrooms';
											}else{
												$room = 'BHK';
											} 
											 $room = 'Bedrooms'; 
										?>
										<span class="text-start pull-left" id="room_choose">{{$room}}</span> 
										<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
										<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
									</div>
									<div class="list-inline dropdown-menu drop-container left-unset newdrop" id="s_room" style="max-width:354px;">
										<div class="s_heading">Beds</div>
										<ul class="list-inline">
											<?php $form_pro = (!empty($_REQUEST['rooms']))? $_REQUEST['rooms'] :array(); ?>
											<li class="list-inline-item border-0 m-0 rp">
												<label class="selected_item box link">
												<input type="checkbox" <?php echo (in_array('studio', $form_pro))? 'checked' : '' ?> class="bedroom_data" id="studio" name="rooms[]" value="studio"  data-item="Studio" />
													<label class="p-0" for="studio">Studio</label>
												</label>
											</li>
											<?php 
											for($i=1 ;$i<10 ; $i++){
												if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedrooms';} 
											?>
											<li class="list-inline-item border-0 m-0 rp">
												<label class="selected_item box link">
													<input type="checkbox" <?php echo (in_array($i.' '.$room, $form_pro))? 'checked' : '' ?> class="bedroom_data" id="bedroom_{{ @$i }}" name="rooms[]" value="{{ @$i }} {{$room}}" data-item="{{@$i}}" />
													<label class="p-0" for="bedroom_{{ @$i }}"> {{ @$i }}</label>
												</label>
											</li>
											<?php } ?> 
										</ul>
										<div class="clearfix"></div>
										<div class="col-12 text-center p-0 row">
											<button type="reset" id="reset_room" class="btn btn-outline col-4 pull-left">Reset</button>
											<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
										</div>
									</div>
								</li>
							</ul>
							<div class="clearfix"></div>
							<ul class="list-inline row p-0 m-0">
								<li class="list-inline-item dropdown col-12 p-0 m-0">
									<div class="box p_togg">
										<span class="text-start pull-left" id="choose_price">Select Price</span> 
										<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
										<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
									</div>
									<div class="dropdown-menu drop-container" id="s_price" style="min-width: 410px;">
										<div class="s_heading">Price</div>
										<div class="row">
											<div class="col-6 pl-0 pr-0">
												<div class="s_heading_small">Minimum:</div>
												<ul class="list-inline row pb-12">
													<li class="list-inline-item dropdown col-12 pl-0 m-0">
														<div class="togg box">
															<span class="text-start pull-left" id="min_choose">0 AED</span> 
															<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
															<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
														</div>
														<div class="dropdown-menu drop-container newdrop" id="s_min" style="max-width: 239px !important;">
															 <label class="selected_item box link"><input type="radio" id="f0" name="price_from" value="0" data-item="0 AED" /><label for="f0">0 AED</label></label>
															 <label class="selected_item box link"><input type="radio" id="f500000" name="price_from" value="500000" data-item="AED 500,000" /><label for="f500000">AED 500,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f1000000" name="price_from" value="1000000" data-item="AED 1,000,000" /><label for="f1000000">AED 1,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f3000000" name="price_from" value="3000000" data-item="AED 3,000,000" /><label for="f1000000">AED 3,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f5000000" name="price_from" value="5000000" data-item="AED 5,000,000" /><label for="f5000000">AED 5,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f10000000" name="price_from" value="10000000" data-item="AED 10,000,000" /><label for="f10000000">AED 10,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f15000000" name="price_from" value="15000000" data-item="AED 15,000,000" /><label for="f20000000">AED 15,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f20000000" name="price_from" value="20000000" data-item="AED 20,000,000" /><label for="f50000000">AED 20,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="f50000000" name="price_from" value="50000000" data-item="AED 50,000,000" /><label for="f100000000">AED 50,000,000</label></label>
														</div>
													</li>
												</ul>
											</div>
											<div class="col-6 pl-0 pr-0">
												<div class="s_heading_small">Maximum:</div>
												<ul class="list-inline row pb-12">
													<li class="list-inline-item dropdown col-12 pl-0 m-0">
														<div class="togg box">
															<span class="text-start pull-left" id="max_choose">Any</span> 
															<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
															<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
														</div>
														<div class="dropdown-menu drop-container left-unset newdrop" id="s_max" style="max-width: 239px;">
															<label class="selected_item box link"><input type="radio" id="any" name="price_to" data-item="any" /><label for="any">Any</label></label>
															 <label class="selected_item box link"><input type="radio" id="t1000000" name="price_to" value="1000000" data-item="AED 1,000,000" /><label for="t1000000">AED 1,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t3000000" name="price_to" value="3000000" data-item="AED 3,000,000" /><label for="t5000000">AED 3,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t5000000" name="price_to" value="5000000" data-item="AED 5,000,000" /><label for="t5000000">AED 5,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t10000000" name="price_to" value="10000000" data-item="AED 10,000,000" /><label for="t10000000">AED 10,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t20000000" name="price_to" value="15000000" data-item="AED 15,000,000" /><label for="t20000000">AED 15,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t50000000" name="price_to" value="20000000" data-item="AED 20,000,000" /><label for="t50000000">AED 20,000,000</label></label>
															 <label class="selected_item box link"><input type="radio" id="t100000000" name="price_to" value="50000000" data-item="AED 50,000,000" /><label for="t100000000">AED 50,000,000</label></label>
															 
														</div>
													</li>
												</ul>
											</div>
										</div>
										
										<div class="clearfix"></div>
										<div class="col-12 text-center p-0 row">
											<button type="reset" id="reset_price" class="btn btn-outline col-4 pull-left">Reset</button>
											<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
										</div>
									</div>	
								</li>
							</ul>
							<div class="row pt-12">
							<button type="submit" name="submit" style="padding:12px 0;" class="btn text-white bg-black fs-14">Search your Property</button>
							</div>
							<input type="hidden" name="_token" value="{{ csrf_token() }}">
							{!! Form::close() !!}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="container-xx pl-0 pr-0 home">
		<div class="container p-0 m-w-100 mp-0 mm-0">
			<div class="section2 property mpb-0 mpt-40">
				<?php 
				$i=1;
				//$f_sales = \App\Models\Properties::where(['featured_property'=>1])->orderBy('id', 'desc')->groupBy('project_id')->orderBy('updated_at', 'desc')->inRandomOrder()->get()->take(3); 
				// $f_sales = \App\Models\Properties::where('featured_property', '!=','')->groupBy('project_id')->orderBy('id', 'desc')->get()->take(3); 
				$f_sales = \App\Models\Properties::where('featured_property', '!=', '')
    ->groupBy('project_id')
    ->latest('id')
    ->take(3)
    ->get();
				$comp_item = session_property();
				?>
				<p class="fs-48 pf ls-02 text-start fw-400 c-black lh-72">Featured Properties</p>
				<div class="col-12 col-sm-12 col-lg-6 col-md-6 col-xl-6 col-xxl-6"><p>A Casa is all set to help you find a dream home in Dubai. Get your favourite Luxury Apartments, Villas, Penthouses, Plot.</p></div>
				<div class="row pt-64 mpt-40 m-hide">
					@foreach($f_sales as $item)
					<?php
					$cl = 'pl-24 pr-24';
					if($i == 1){ 
						$cl = 'pl-0 pr-24';
					}else if($i == count($f_sales)){
						$cl = 'pl-24 pr-0';
					} ?>
					<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-32 {{$cl}}">
						<?php echo property_item($item); ?>
					</div>
					<?php $i++; ?>
					@endforeach
				</div>
				<div class="row mpt-40 mpb-40 m-show-only feature_property home_slider">
					<div class="loop owl-carousel owl-theme pl-0 pr-0">
							@foreach($f_sales as $item)
							<div class="col item">
								<?php echo property_item($item); ?>
							</div>
							<?php $i++; ?>
							@endforeach
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<center class="pb-56"><a href="{{url('/properties-for-sale-in-dubai') }}" class="btn btn-outline">View all Properties</a></center>
		</div>	
	</div>
	<div class="container-xx pl-0 pr-0 home bg-white">	
		<div class="section3 mpb-40 mpt-0">
			<div class="p-56 pb-0">
				<div class="row">
					<div class="col-12 col-sm-8 col-lg-8 col-md-8 col-xl-8 col-xxl-8 p-0">
						<p class="text-start fs-48 pf ls-02 fw-400">Featured Projects</p>
						<p class="pb-20 m-0 lh-30 fs-20 mpb-16">We list only the most extraordinary projects that are personally handpicked by our Real Estate brokers. Browse through this section to discover a comprehensive portfolio of luxury properties in Dubai. We feature only the most trusted developers and are proud of our association with them.</p>
					</div>
					<div class="col-12 col-sm-4 col-lg-4 col-md-4 col-xl-4 col-xxl-4 text-end mtext-left mp-0 mpb-48">
						<a href="{{url('/')}}/new-projects-in-dubai" class="btn btn-outline m-pull-left">View all Projects</a>
					</div>
				</div>
			</div>
			<div class="row pl-16 pr-16 m-pl-0 m-hide">
				 @foreach($featured_projects as $featured)
				 <?php echo product_item($featured); ?>
				 @endforeach
			</div>
			
			<div class="row pl-16 pr-16 m-pl-0 m-show-only feature_property home_slider">
				<div class="loop owl-carousel owl-theme pl-0 pr-0">
						@foreach($featured_projects as $featured)
						<div class="col item">
							<?php echo product_item($featured); ?>
						</div>
						<?php $i++; ?>
						@endforeach
				</div>
			</div>
			
		</div>
		<div class="clearfix"></div>
			<center class="pb-16"><a href="{{url('/new-projects-in-dubai') }}" class="btn btn-outline">View all Projects</a></center>
	</div>
	<div class="container-xx pl-0 pr-0 bg-white home mpb-40">
		<div class="section5 mpt-0 mpb-0">
			<div class="container p-0 mp-0 mm-0 m-w-100">
				<div class="row">
					<div class="col-12 col-sm-8 col-lg-8 col-md-8 col-xl-8 col-xxl-8 p-0">
						<div class="text-orange fs-16 dpb-4 mpb-12">Our Developers</div>
						<p class="text-start pf fs-48 fw-400 pb-16 c-black">Popular Developers In Dubai</p>
						<p class="pb-32 lh-30 fs-20 mpb-16">Taking Pride In Constructing a Futuristic Urban Oasis </p>
					</div>
					<div class="col-12 col-sm-4 col-lg-4 col-md-4 col-xl-4 col-xxl-4 text-end mtext-left mp-0">
						<a href="{{url('/')}}/developers" class="btn btn-outline m-pull-left">View All Developers</a>
					</div>
				</div>
				<div class="row pt-32 mpt-40 home_slider">
				<div class="loop1 owl-carousel owl-theme pl-0 pr-0">
				<?php $i=1; ?>
				@foreach($developers as $developer)
					<div class="dev-item col item">
						<div class="row">
							<div class="col-12 col-sm-12 col-md-3 col-xl-3 col-xxl-3 mp-0">
								<a target="_blank" class="no-link" href="{{url('/developers/'.$developer->seo_slug)}}">
									<img style="border: 1px solid #CACACA;" src="{{ URL::asset('public/upload/developers/'.$developer->image.'.webp') }}" 
									class="img-responsive img-circle m-dev-img" alt="{{$developer->name}}">
								</a>
							</div>
							<div class="col-12 col-sm-12 col-md-9 col-xl-9 col-xxl-9 mp-0 developer_info">
								<h5>
								<b>
								<?php
									if(!empty($developer->name)){ 
										$dn = strlen($developer->name);
										$dot = '';
										if($dn > 20){ $dot = '..';}
										echo substr($developer->name, 0, 20).''.$dot;
									} 
								?>
								</b>
								<svg class="pull-right hover-hide" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.2582 22.4818L20.7126 13.0274L20.7126 19.8891L22.5456 19.8891L22.5456 9.89802L12.5546 9.89802L12.5546 11.7311L19.4162 11.7311L9.96185 21.1854L11.2582 22.4818Z" fill="black"/>
								</svg>
								<svg class="pull-right hover-show hidden mt-7" width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M2.71573 18.052L15.6081 5.15971V14.5165L18.1077 14.5165L18.1077 0.892325L4.4835 0.892324L4.4835 3.39195L13.8403 3.39195L0.947967 16.2843L2.71573 18.052Z" fill="black"/>
								</svg>
								</h5>
								<p class="text-orange">{{num_property_bydeveloperid($developer->id)}} Properties & {{num_project_bydeveloperid($developer->id)}} Project</p>
								<?php 
								$desc = (!empty($developer->informations))? strip_tags($developer->informations) : ''; 
								$active_read_more= 0;
								$des_len = 0;
								//hover-hide
								?>
								<div class="show_info">
									<p>
										<?php if(!empty($desc)){ $des_len = strlen($desc); echo substr($desc, 0, 73); } if($des_len > 73){ $active_read_more= 1; echo '..';} ?>
										@if($active_read_more == 1)
											<a class="read_more">Read more</a>
										@endif
									</p>
								</div>
								<div class="hide_info" style="display:none;">
									<p>
										<?php echo $desc; ?>
										<a class="read_less">Read less</a>
									</p>
								</div>
								<a href="{{url('/developers/'.$developer->seo_slug)}}" class="btn btn-outline btn-view-property mt-20 hover-show m-show" style="display: none;">View Properties</a>
							</div>
						</div>
					</div>
					<?php $i++; ?>
				@endforeach
				</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section6-2 compare-container hidden">
		<div class="p-64 mpt-40 mpb-40 mpl-16 mpr-16">
			<div class="row">
				<div class="col-12 compare-right p-0">
					<div class="c-container" style="width:70%;margin:0 auto;">
						<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 p-0 text-center">
							<div class="text-orange fs-16 lh-24 fw-600 dpb-4 mpb-12">Features</div>
							<p class="text-black pf fs-48 fw-400 lh-600 pb-16" style="width:80%;margin:0 auto;">Compare your favourites Properties and Projects</p>
							<p class="mfs-18 mpb-48 mb-0 c75 lh-30 fw-400 fs-20 pb-16">Compare properties to learn about the distinguished attributes of any two projects of your choice, based on 'six' important parameters. There is no other portal in Dubai that allows home seekers to compare properties online. </p>
						</div>
						<div class="col-12 col-sm-5 col-lg-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 text-center mp-0 pt-16">
							<a href="{{ url('/compare#properties')}}" class="link"><img class="lazyload"  alt="Cp 1" data-src="{{ URL::asset('public/assets/go-to-compare-btn.svg') }}" /></a>
						</div>
					</div>	
					<div class="row mpt-40 pt-40">
						<div class="col row">
							<div class="col-sm-12 pr-0 pb-16">
							<img class="lazyload"  alt="Cp 1" data-src="{{ URL::asset('public/assets/cp1.svg') }}" />
							</div>
							<b class="bp-6 c14 fs-20 lh-30 fw-500"> Compare Properties</b>
							<p class="c75 lh-24 fw-400 fs-16 pb-20">Over 100 properties to compare based on parameters such as; price, total area, no. of bedrooms, location, and much more.</p>
							<a href="{{ url('/compare#properties')}}" class="fs-16 lh-24 fw-500 text-orange link">Compare Properties <img class="lazyload" alt="Arrow Right Colored" data-src="{{ URL::asset('public/assets/arrow-right-colored.webp') }}" /></a>
						</div>
						<div class="col">
							<div class="col-sm-12 pl-0 pr-0 pb-16">
							<img class="lazyload"  alt="Cp 2" data-src="{{ URL::asset('public/assets/cp-2.svg') }}" />
							</div>
							<b class="bp-6 c14 fs-20 lh-30 fw-500"> Compare Projects</b>
								<p class="c75 lh-24 fw-400 fs-16 pb-20">Discover potential projects by shortlisting and comparing their features.</p>
								<a href="{{ url('/compare-projects')}}" class="fs-16 lh-24 fw-500 text-orange link">Compare projects <img class="lazyload" alt="Arrow Right Colored" data-src="{{ URL::asset('public/assets/arrow-right-colored.webp') }}" /></a>
						</div>
						<div class="col">
							<div class="col-sm-12 pl-0 pr-0 pb-16">
							<img class="lazyload" alt="Cp 3"  data-src="{{ URL::asset('public/assets/cp-3.svg') }}" />
							</div>
							<b class="bp-6 c14 fs-20 lh-30 fw-500"> Compare 6 Properties at once</b>
							<p class="c75 lh-24 fw-400 fs-16 pb-20">A side-by-side comparison conveniently compares and highlights the similarities and differences between the properties you choose.</p>
							<a href="{{ url('/compare#properties')}}" class="fs-16 lh-24 fw-500 text-orange link">Go to Compare <img class="lazyload" alt="Arrow Right Colored" data-src="{{ URL::asset('public/assets/arrow-right-colored.webp') }}" /></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section bg-white tour-container">
		<?php /*
		<div class="p-56 mpt-40 mpb-40">
			<div class="row">
				<div class="col-12 col-sm-12 col-md-5 col-lg-6 col-xl-6 col-xxl-6 p-0">
					<div class="text-orange fs-16 dpb-4 mpb-12">Features</div>
					<p class="text-start pf fs-48 fw-400 pb-16 m-0 c-black lh-1_2">Schedule a virtual tour of your favourite property.</p>
					<p class="mpb-16 fs-20 fw-400 lh-30 pb-16 m-0 pr-55 m-pr-0">Take a walkthrough of your potential home by exploring the interiors and exteriors of the property. With just a few taps you can experience what it would be like living there by taking a virtual tour from the bedroom room to the living room and beyond. </p>
					<a href="{{ url('/compare#properties')}}" class="btn bg-black fs-16 text-white shedule_btn">Schedule Now</a>
				</div>
			</div>	
			<div class="row pt-64 mpt-40 m-hide">
				<div class="col-12 col-sm-4 col-lg-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-40">
					<div class="tour-item">
						<div class="tour-pic">
							<img class="img-responsive"  alt="T1" src="{{ URL::asset('public/assets/t1.webp') }}" />
						</div>
						<p class="pt-32 text-start fs-24 fw-600 lh-32 c-black">Select your favourite property </p>
						<p>We want to help you narrow down on your property search. Simply choose your most preferred neighborhood and mention the basic specifications to get started with. </p>
					</div>
				</div>
				<div class="col-12 col-sm-4 col-lg-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-40">
					<div class="tour-item">
						<div class="tour-pic">
							<img class="img-responsive" alt="T2" src="{{ URL::asset('public/assets/t2.webp') }}" />
						</div>
						<p class="pt-32 text-start fs-24 fw-600 lh-32 c-black">Enter your perosnal information </p>
						<p>Just drop in your contact details and elaborate on what you are looking out for so that our portal can enlist only suitable projects that match your criteria. </p>
					</div>
				</div>
				<div class="col-12 col-sm-4 col-lg-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mpl-0 mpr-0">
					<div class="tour-item">
						<div class="tour-pic">
							<img class="img-responsive" alt="T3" src="{{ URL::asset('public/assets/t3.webp') }}" />
						</div>
						<p class="pt-32  text-start fs-24 fw-600 lh-32 c-black">You’re all set!</p>
						<p>Sit back and have a glance at the filtered properties based on your requirements. Compare price points, total area, and no. of beds, and much more, to make an informed decision. </p>
					</div>
				</div>
			</div>

		</div>
		*/ ?>
		
		<div class="pt-20 row p-56">
			<div class="col-12 col-lg-6 col-md-6 col-sm-12 pr-12 relative m-pl-0 m-pr-0">
				<a href="{{url('/buyer-guide')}}">
					<img class="w-100" alt="Buyer Guide" src="{{ URL::asset('public/assets/img/buyerguide.webp') }}">
					<div class="absolute-item-2">
						<p class="fs-36 ls-02 lh-44 fw-400 text-white pf text-start mb-2">Buyer Guide</p>
					</div>
				</a>
			</div>
			<div class="col-12 col-lg-6 col-md-6 col-sm-12 pl-12 relative m-pl-0 m-pr-0 m-pt-20">
				<a href="{{url('/seller-guide')}}">
					<img class="w-100" alt="Seller Guide" src="{{ URL::asset('public/assets/img/sellerguide.webp') }}">
					<div class="absolute-item-2">
						<p class="fs-36 ls-02 lh-44 fw-400 text-white pf text-start mb-2">Seller Guide</p>
					</div>
				</a>
			</div>
		</div>
		<div class="row p-56 pt-0 pb-0 pr-0 m-pl-0" style="background: #F7F7F7;">
			<div class="col-12 col-lg-6 col-md-6 col-sm-12 pt-64 pb-64">
				<p class="f-fra fs-48 mfs-36 lh-1_2 c-14 ls-02 text-start mb-2" style="font-weight: 300 !important;">Want advice from our experts?</p>
				<p class="fs-18 lh-28 fw-400 f-dm c-light pr-10p m-pr-0">Operating from Dubai, one of the world’s most dynamic cities for real estate, we have the expertise and contacts to source those properties.</p>
			</div>
			<div class="col-12 col-lg-6 col-md-6 col-sm-12 pr-0 m-pl-0">
				<img class="w-100"  alt="Want advice from our experts?" src="{{ URL::asset('public/assets/img/Frame 1211.webp') }}">
			</div>
		</div>
		<div class="row pt-112 mpt-56 p-56 mpb-0 home_slider our_blog" id="load_more_blogs">
                    <center><p class="pb-36 pf fs-48 fw-400 m-text-left mb-0">Blogs</p></center>
					<?php $blogs = \App\Models\Blog::where('status', 1)->orderBy('id', 'desc')->limit(4)->get(); ?>
                    @if(count($blogs)>0)
                    <?php $i = 1; $i1 = 1;
                    $mc = count($blogs);
                    ?>
						<div class="loop owl-carousel owl-theme pl-0 pr-0">
        	        @foreach($blogs as $blog)
        	            <?php 
        	            $title = $blog->title;
						$tlen = strlen($title);
						
						if($tlen > 90){
							$title = substr($title, 0, 90).'...';
						}else{
							$title = $title;
						}
        	            $link = URL::to('/').'/blogs/'.$blog->slug;
        	            $img = (!empty($blog->imageurl))? URL::asset('public/upload/blogs/').'/'.$blog->imageurl.'.webp' : URL::asset('public/upload/gallery/default_property.gif'); 
        	            $d=strtotime($blog->publish_date);
        				$publish_date = date("d M y", $d);
        				$year = date("y", $d);
						$publish_date = (!empty($publish_date))? $publish_date : '';
        				$desktop_btn_txt = $blog->category;
        				$writer = (!empty($blog->writer))? $blog->writer :1;
						$user = getUserInfo($writer);
						$writer = (!empty($user->full_name))? $user->full_name : '';
						$img_path ='';
						if(!empty($user->image_icon)){
							$img_path = URL::asset('public/upload/members/'.$user->image_icon).'-s.webp'; 
						}else{
							$img_path = URL::asset('public/upload/no-image.png');
						}
        				?>
						<div class="col item">
							<div class="row mpb-15 mpt-15">
								<div class="col-12 p-0" style="border: 1px solid #cacaca;border-bottom: 0;">
									<a class="link" href="{{$link}}">
										<div class="crop" style="border-radius:0 !important;background-image:url({{$img}})"></div>
									</a>
								</div>
								<div class="col-12 blog-border" style="border-top:0;border-left:1px solid #CACACA">
									<div class="exclusive-container">
										<a href="{{$link}}" class="btn white-btn font-captal">{{$desktop_btn_txt}}</a>
									</div>
									<a class="link blog-title1 m-0" href="{{$link}}">
										<div class="row">
											<div class="col-11 pl-0 pr-0 blog-heading1 pt-6 fw-600 mh-96">{{$title}}</div>
											<div class="col-1 p-0">
												<img src="{{url('/public/assets/arrow-top.webp')}}" alt="Arrow Top" class="pull-right p-10">
											</div>
										</div>
									</a>
								</div>
							</div>
						</div>
					@endforeach
					</div>
        	    @endif
                </div>
                <input type="hidden" id="count_blogs" value="" />
                <center class="pt-36 pb-70 mpt-30 m-text-left mpl-14">
                    <a href="{{url('/blogs')}}" class="btn btn-outline"  style="width: 186px; border: 2px solid black;">View more blogs <i class="fa fa-spinner fa-spin loader" style="display:none;"></i></a>
                </center>
	</div>
	
	<div class="m-40 mm-0 mpt-40 mpb-40 mpl-16 mpr-16">
		<div class="blog-subscribe">
			<div class="row">
				<div class="col-12 col-sm-7 col-md-7 col-lg-7 col-xl-7 col-xxl-7 pr-10p mp-0">
					<h4 class="mpr-0">Subscribe to our Newsletter</h4>
					<p>Stay up to date with the latest news and updates</p>
				</div>
				<div class="col-12 col-sm-5 col-md-5 col-lg-5 col-xl-5 col-xxl-5 mp-0">
					@if(getcong('signup_newslatter') == 1)
                {!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}
        			<div class="input-group mb-3" style="margin: 20px 0px;">
					@if(Session::has('flash_message_subscribe'))  		
						<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Success</button>
						<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header border-0">
										<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
										<!--<div class="modal-title">Subcribe to our Newsletter</div>-->
									</div>
									<div class="modal-body">
										<div class="row p-0">
											<div class="col-12 pl-0 pr-0 text-center pt-15 pb-15">
												<h4>You’ve successfully subscribed</h4>
												<p>Nice! You’ll start to receive newsletter from our <br />team, every week.</p>
												<div class="text-center">
													<button type="button" class="btn bg-black text-white btn-continue" data-bs-dismiss="modal" aria-label="Close">Continue Browsing</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					@endif
					@if(Session::has('error_flash_message'))
						<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Fail</button>
						<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
										<div class="modal-title">Something Went Wrong..</div>
									</div>
									<div class="modal-body">
										<div class="row p-0">
											<div class="col-10">
												<h4>{{ Session::get('error_flash_message') }}</h4>
												<div class="text-left">
													<button type="button" class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Close</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					@endif
                        <meta name="_token" content="{!! csrf_token() !!}"/>
                        <div class="row">
							<div class="col-12 col-sm-8 col-md-12 col-lg-8 col-xl-8 p-0 p-0">
								<div class="newsletter news_button">
									<input class="float_input w-100" type="text" name="email" id="email_id" placeholder="Enter your email" required="">
								</div>
							</div>
							<div class="col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 pr-0">
								<button type="submit" class="btn btn-default btn_float bg-black text-white m-hide t-hide" style="padding: 12px 24px;">Subscribe</button>
							</div>
							<div class="form-control border-0 col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 p-0" style="padding-top:8px !important;">
							<div class="form-check pb-20">
								<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
								<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
							</div>
							</div>
								<button type="submit" class="btn btn-default btn_float bg-black text-white m-show-only t-show" style="padding: 12px 24px;">Subscribe</button>
						</div>
        			</div>
        		{!! Form::close() !!}
    		  @endif
				</div>
			</div>
		</div>
	</div>
@endsection
@push('scripts')
<script type="text/javascript">
	$( document ).ready(function() {
	    // Carousel
	    $(".carousel").carousel({
	        interval: false,
	        pause: true
	    });
	    $( ".carousel .carousel-inner" ).swipe( {
	    swipeLeft: function ( event, direction, distance, duration, fingerCount ) {
	        this.parent( ).carousel( 'next' );
	    },
	    swipeRight: function ( ) {
	        this.parent( ).carousel( 'prev' );
	    },
	    threshold: 0,
	    tap: function(event, target) {
	        window.location = $(this).find('.carousel-item.active a').attr('href');
	    },
	    excludedElements:"label, button, input, select, textarea, .noSwipe"
	    } );
	    $('.carousel .carousel-inner').on('dragstart', 'a', function () {
	        return false;
	    });
	});
    $(document).ready(function (){
		var owl;
		owl= $('.loop').owlCarousel({
			center: false,
			nav: true,
			items: 3,
			loop: true,
			autoplay: true,
			margin:16,
			responsive:{
			  0: {
				items: 1.2,
				nav: true,
				mouseDrag:true,
				touchDrag:true
				},
			  600:{
				items: 3,
				nav: true,
				mouseDrag:true,
				touchDrag:true
			  }
			},
			URLhashListener: true,
			autoplayHoverPause: true,
		});
		
		var owl1;
		owl1= $('.loop1').owlCarousel({
			center: false,
			nav: false,
			items: 2,
			loop: true,
			autoplay: true,
			margin:16,
			responsive:{
			  0: {
				items: 1.2,
				nav: true,
				mouseDrag:true,
				touchDrag:true
				},
			  600:{
				items: 2,
				nav: true,
				mouseDrag:true,
				touchDrag:true
			  }
			},
			URLhashListener: true,
			autoplayHoverPause: true,
		});
		
		/*
		owl.on('changed.owl.carousel', function(e) {
			$('.property-item .card_mobile label').attr('for', 'compare_' + e.item.index);
			$('.property-item .card_mobile label input').attr('id', 'compare_' + e.item.index);
		});
		*/
		$('.read_more').on('click', function(){
            $(this).parent().parent().hide();
            $(this).parent().parent().siblings('.hide_info').show();
        });
        $('.read_less').on('click', function(){
            $(this).parent().parent().siblings('.show_info').show();
            $(this).parent().parent().hide();
        });
		
		var owl = $('.project_loop');
		owl.owlCarousel({
			center: true,
			nav: false,
			items: 1,
			loop: true,
			autoplay: true,
			margin:0,
			responsive: {
			  0: {
				items: 1,
				nav: false,
				mouseDrag:true,
				touchDrag:true
			  },
			  600: {
				items: 1,
				nav: false,
				mouseDrag:true,
				touchDrag:true
			  }
			},
			URLhashListener: false,
			autoplayHoverPause: true,
		});
		
		$('.type_togg, .bed_togg').on('click', function(){
			$('#s_price').removeClass("show");
			$('.p_togg').removeClass("drop_active");
		});
		$('#search .dropdown .togg').on('click', function(){
			if($(this).parent().find('.newdrop').hasClass('show')){
				$(this).parent().find('.newdrop').removeClass("show");
			}else{
				$('#s_type').removeClass("show");
				$('#s_room').removeClass("show");
				$(this).parent().find('.newdrop').addClass("show");
			}
			if($(this).hasClass('drop_active')){
				$(this).removeClass("drop_active");
			}else{
				$('.type_togg').removeClass("drop_active");
				$('.bed_togg').removeClass("drop_active");
				$(this).addClass("drop_active");
			}
		});
		$('#search .dropdown .p_togg').on('click', function(){
			$('.togg').removeClass("drop_active");
			$('.newdrop').removeClass("show");
			
			$(this).parent().find('#s_price').toggleClass("show");
			$(this).toggleClass("drop_active");
		});
		$('.close_dropdown').on('click', function(){
			var cl = $(this).parent().parent().attr('id');
			$('#'+ cl).toggleClass("show");
		});
		$('#search input').on('change', function(){
			var checked = $(this).attr('data-item');
			var name = $(this).attr('name');
			var clas = $(this).attr('class');
			if(name == 'for_prop[]'){
					var fList = '';
					var type = '';
					$('input.for_prop').each(function (){
						if(this.checked){
							fList += $(this).attr('data-item') + ",";
							$(this).parent().addClass('checked');
						}else{
							$(this).parent().removeClass('checked');
						}
					});
					fList = fList.substr(',', fList.length - 1);
					if(fList.length > 20){
						fList = fList.substring(0,20)+'..';
					}else{
						fList = fList;
					}
					$('#type-choose').html(fList);
					if(this.checked){
						$(this).parent().addClass('checked');
					}
			}
			if(clas == 'bedroom_data'){
				var sList = "";
				var bedroom = '';
				$('input.bedroom_data').each(function (){
					if(this.checked){
						sList += $(this).attr('data-item') + ",";
						$(this).parent().addClass('checked');
					}else{
						$(this).parent().removeClass('checked');
					}
				});
				bedroom = sList.substr(',', sList.length - 1);
				$('#room_choose').html(bedroom + ' Bedroom');
			}
			if(name == 'price_from'){
				$('#min_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				$('#choose_price').html(mxf +' - '+ mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'price_to'){
				$('#max_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				$('#choose_price').html(mxf +' - ' + mxt);
				$(this).parent().parent().toggleClass("show");
			}
		});
	});
	
	$(document).click(function(e){
		if($(e.target).closest('#search').length < 1){
			$('li.dropdown .box').removeClass('show');
			$('.drop-container').removeClass('show');
		}else{
			var cl = $(e.target).attr('class');
			if(cl == 'select2-search__field'){
				$('li.dropdown .box').removeClass('show');
				$('.drop-container').removeClass('show');
			}
		}
	});
	
</script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=<?php echo getcong('google_map_key'); ?>"></script>
<script type="text/javascript">
     google.maps.event.addDomListener(window, 'load', function (){
		var options = {
			componentRestrictions: {
			  country: 'AE'
			}
		};
        var places = new google.maps.places.Autocomplete(document.getElementById('keyword'), options);
        google.maps.event.addListener(places, 'place_changed', function (){
            var place = places.getPlace();
            document.getElementById('keyword').value = place.name;
        });
    });
</script>
<script type="text/javascript">
   $(document).ready(function(){
     $( "#keyword" ).select2({
		placeholder: "Enter project name or location",
        ajax: {
		  url:'{{ url('/')}}/getlocations',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
   //
	function roll(){
    var curr = 2;
    var count = 4;
	$('.s1').show("slide", { direction: "up" }, 350);
    setInterval(function(){
		if(curr == 1){
			$('.s2').hide();
			$('.s3').hide();
			$('.s4').hide();
			$('.s'+curr).show("slide", { direction: "up" }, 350);
		}
		if(curr == 2){
			$('.s1').hide();
			$('.s3').hide();
			$('.s4').hide();
			$('.s'+curr).show("slide", { direction: "up" }, 350);
		}
		if(curr == 3){
			$('.s2').hide();
			$('.s1').hide();
			$('.s4').hide();
			$('.s'+curr).show("slide", { direction: "up" }, 350);
		}
		if(curr == 4){
			$('.s2').hide();
			$('.s3').hide();
			$('.s1').hide();
			$('.s'+curr).show("slide", { direction: "up" }, 350);
		}
        curr++;
        if(curr == count+1){
            curr = 1;
        }
    }, 3500);
	}
	roll();
	
	$('#reset_type').on('click', function(){
		$('#type-choose').html('Type');
	});
	$('#reset_room').on('click', function(){
		$('#room_choose').html('Bedroom');
	});
	$('#reset_price').on('click', function(){
		$('#choose_price').html('Select Price');
	});
   });
   </script>
@endpush