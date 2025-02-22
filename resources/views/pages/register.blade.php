@extends("app")
@section("content")
@section('head_title', 'Create a new account'.' | '.getcong('site_name') )
@section('head_url', Request::url())
{!! NoCaptcha::renderJs() !!}
<style>
.search-fields input:focus {   
border: 2px solid #000;
box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset, 0 0 8px rgba(68, 70, 68, 0.6);
outline: 0 none;
}
</style>
    <div class="container">
     <div class="row">
        <div class="col pt-70">
            <div class="container">
                <!--<a class="login_logo pt-20 block pb-70" href="{{ config('app.url') }}"><img src="{{ URL::asset('public/assets/logo.png') }}"></a>-->
                <div id="login-form" class="login-form pb-70">
                    <h2 class="text-left">Sign up</h2>
                    <p>Get week updates on your email! Please enter your details.</p>
                    @if(Session::has('flash_message'))
						<div class="alert alert-danger">
							{{ Session::get('flash_message') }}
							<div class="clearfix"></div>
							<a class="link" href="{{url('/')}}">Go To Home Click Here</a>
						</div>
                    @endif
                    {!! Form::open(array('url' => 'register','class'=>'search-form','id'=>'registerform','role'=>'form')) !!}
					<div class="row">
						<div class="col-4 pl-0">
						<div class="search-fields">
						<label class="col-12">Salutation</label>
						<select name="salutation" id="salutaion" class="input col-12" style="margin-bottom: 5px;" required>
							<?php $salutaion = (!empty(old('salutaion')))? old('salutaion') : ''; ?>
							<option value="Mr." {{ ($salutaion == 'Mr.')? 'selected' : '' }}>Mr.</option>
							<option value="Mrs." {{ ($salutaion == 'Mrs.')? 'selected' : '' }}>Mrs.</option>
							<option value="Miss" {{ ($salutaion == 'Miss')? 'selected' : '' }}>Miss</option>
							<option value="Dr." {{ ($salutaion == 'Dr.')? 'selected' : '' }}>Dr.</option>
							<option value="Ms." {{ ($salutaion == 'Ms.')? 'selected' : '' }}>Ms.</option>
						</select>
						</div>
						</div>
						<div class="col pl-0 pr-0">    
						<div class="search-fields">
							<label>First Name</label>
							<input type="text" name="first_name" id="first_name" value="{{old('first_name')}}" style="margin-bottom: 5px;" required /> 
						</div>
						</div>
					</div>
						<div class="search-fields">
							<label>Last Name</label>
							<input type="text" name="last_name" id="last_name" value="{{old('last_name')}}" style="margin-bottom: 5px;" />  
						</div>
                        <div class="search-fields">
                            <label>Email Address</label>
                            <input type="email" name="email" id="email" value="{{old('email')}}" class="input" style="margin-bottom: 5px;"/> 
                            @if ($errors->has('email'))
                            <span style="color:#fb0303">
                                <?php echo $errors->first('email'); ?>
                            </span>
                            @endif 
                        </div>
						<div class="search-fields">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{old('phone')}}" id="phone" style="margin-bottom: 5px;"/> 
                            @if ($errors->has('phone'))
                            <span style="color:#fb0303">
                                {{ $errors->first('phone') }}
                            </span>
                            @endif 
                        </div>
                        <div class="row">
                            <div class="col pl-0">
                                <div class="search-fields">
                                    <label>Enter Password</label>
                                    <input type="password" name="password" id="password" class="input" style="margin-bottom: 5px;"/>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="search-fields">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="input" id="password_confirmation" style="margin-bottom: 5px;"/>
                                </div>
                            </div>
							@if ($errors->has('password'))
							<span style="color:#fb0303">
								{{ $errors->first('password') }}
							</span>
							@endif 
							@if ($errors->has('password_confirmation'))
							<span style="color:#fb0303">
								{{ $errors->first('password_confirmation') }}
							</span>
							@endif 
                        </div>
						<div class="mb-3 form-check pb-20">
						<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
						<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
						</div>
                        <div class="search-fields" align="center">
                            {!! app('captcha')->display() !!}
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                </span>
                            @endif
                        </div> 
                        <div class="search-button-container button-box">
                            <button class="btn bg-black text-white w-100">Register</button>
                        </div>
                        <!--google login-->
                            <a href="{{ url('social_login/google') }}" class="link border w-100 block text-center" style="padding: 6px;margin-top: 10px;font-size: 0.9em;"><img class="img-responsive" src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Google_%22G%22_Logo.svg/512px-Google_%22G%22_Logo.svg.png" style="width: 16px;margin-right: 10px;">Sign Up with Google</a>
                            <!--google login end-->
                        <div class="search-fields pt-40" style="font-size: 15px;">                            
                            <p>Already have account ? <a style="color:#000;" href="{{ url('login') }}">Login here.</a></p>
                        </div>
                    {!! Form::close() !!}  
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="col-12" style="bottom:0;">
        <div class="container">
			<p class="text-thik fs-14">©ACASA 2023 | Privacy | <a class="link" href="tel:+97142706989">+97142706989</a> | <a class="link" target="_blank" href="https://wa.link/wif9wh"><img src="https://www.luxiador.com/public/assets/svg/whatsapp.svg"></a></p>
        </div>
    </div>
@endsection
@push('scripts')  
	<script>
	function myFunction() {
	  var x = document.getElementById("password");
	  if (x.type === "password") {
		x.type = "text";
	  } else {
		x.type = "password";
	  }
	}
	$('.pass-view').on('click', function(){
		$('.password').attr('type', 'text');
		
	});
	</script>
@endpush