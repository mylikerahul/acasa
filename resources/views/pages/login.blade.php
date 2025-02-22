@extends("app")
@section('head_title', 'Login'.' | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
.search-fields input:focus {   
border: 2px solid #000;
box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset, 0 0 8px rgba(68, 70, 68, 0.6);
outline: 0 none;
.fs-2{font-size: 2rem;}
}
</style>

    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col pt-70">
                <div class="container">
                   <div id="login-form" class="login-form pb-70">
                        <h1 class="text-left fs-2" style="font-family: Inter !important;">Log in</h1>
                        @if(Session::has('flash_message'))
                            <div class="alert alert-danger">{{ Session::get('flash_message') }}</div>
                        @endif
                        <p>Welcome back! Please enter your details.</p>
                       {!! Form::open(array('url' => 'login','class'=>'search-form','id'=>'loginform','role'=>'form')) !!} 
                        <div class="search-fields">
                            <label>Email address</label>
                            <input type="email" name="email" id="email" />
                            @if ($errors->has('email'))
                                <span style="color:#fb0303">
                                    {{ $errors->first('email') }}
                                </span>
                            @endif
                        </div>
                        <div class="search-fields">
                            <label>Password</label>
                              <input type="password" name="password" id="password" /><i class="fa fa-eye-slash pass-view" aria-hidden="true" onclick="myFunction()"></i>
                              <p><a style="color:#000;" href="{{ url('password/email') }}">Forgot Password ?</a></p>
							  @if ($errors->has('password'))
                                <span style="color:#fb0303">
                                    {{ $errors->first('password') }}
                                </span>
                            @endif
                        </div>
                        <!--<div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="exampleCheck1">
                            <label class="form-check-label  fs-14" for="exampleCheck1">Rememeber me</label><a class="frgpwd  fs-14" href="{{ url('password/email') }}">Forgot password?</a>
                        </div>-->
                        <div class="mb-3 form-check pb-20">
							<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
							<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
						</div>
                        <div class="search-fields" align="center">
                        {!! NoCaptcha::display() !!}
                        @if ($errors->has('g-recaptcha-response'))
                            <span style="color:#fb0303">
                                {{ $errors->first('g-recaptcha-response') }}
                            </span>
                        @endif
                        </div> 
                        
                        <div class="search-button-container button-box">
                          <button class="btn bg-black text-white w-100">Sign in</button>
                            <!--google login-->
                            <a href="{{ url('social_login/google') }}" class="link border w-100 block text-center" style="padding: 6px;margin-top: 10px;font-size: 0.9em;"><img class="img-responsive" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFwAAABcCAMAAADUMSJqAAABEVBMVEX////qQzU0qFNChfT7vAU6gfSLrvf7uQD4+v9MivXpNybqQTPpLxv/vQAwp1DqPzAopUsyfvQco0Twh4DsWk/629npPTbZ5Pz/+ezt9u/2+/f98fD86Of+9vbqRzntYljxkYv3w8DrUkb0p6LzoJvucmroKBH+7MruYy38wgD92I77vyX+8NT8xkz94KT80Ha+0fqyyfrE4stTsmrb7d92v4eTzKBsu374zMrtaWD2ubb5s0TygyP3oBfsVzDwdij0kh35rBGkwPnN2/vKtBN3o/adsThlq0feuRyztDCGrz9ZkvXruhTZwEoddvOZuPlfpb+q1bM5nZI1pWY+kMg5maMzoXZAjNkxqj08lrE+iOVEgBpyAAAEBklEQVRoge2WaVfaQBiFwxgKZpnEAFZBgRKJte5savfWql21dLX9/z+kkwTIZJbwJsTT03N6v3FIHi533rkzivJfC6qxQdTIm7pZcyutpqUFspqtinua02/Uts4MQ7MsfSbL0gyv2j5dlLzRbhKwXuBFfkCv1BZAn555mgg8kW551QdZ0VXDkpMn/o1OFnyt6s1FB/aNTupw2vNdR+7b6WzrGhTtS2umML/lJSyj2LwLZXeNdOiCn3wFhN7spIpkKq0FYDc64JWMydgCsPWMbEDomxl9ewDfSvXufCvdhLUkZRiKH1OQb1c6g34HVruVdrvSrRZIT6b3XZOwdc07c2uz44EcHV26LUG+laYwcF2ztjbYRxtuYYqHbc62MHBLczeFj7thOB6IXTMEhaIbXelp2fBrArJ3iFqCUHTjcdIrrgHzrZx6okjmVOkDmG/libXKsZs5XSC21dJDhm4V8roA7avqztMYXTe4AcyotZJK6M9WKbyR9dbA6ZEPV3dKz2d0rZ0XW9lVQ+28mND1Qm7svZI6pb9czTmUSSoh/VWB4C3IiQjUvhppx5/JHI3XSyotMpOd3NjKdhxOZhK4rSE6YOBqaU/8YPnmHkivqXcOWfiuxEV5qQjSMvXOPmv8UAZfXoKpHL2zy8IPFoSv3I/eUVm4JPIs8DXoesLh53K4urYo/OifhR//JfjiCxrFcgejSMHz30TRKOa//ekdCi+uDHB45YpbkadTxcUeFuabkQQuru8Llk1XbvyYM81LjCS5iHW8EmcXL+hv6RU11SuEnF4a+AUTTJE+ieirhfkWI4RwPwW7zIZOTyJ9KTLfoUBprB8xqSxdl2Pf707jfh+yUZrU2fksfoh/H+ZifrxCU9mSgQEYL97EHwi6y3yDKEGD4TcWvYUCkXkxL1FMzjoIfo81HpvyQGQfXcXZJHYInZ1xPhWiTxixwqg+l80Fzs2Kr57DwRHGg3nsa44d354T9XnrCNvJq3rD++aX09dAYJ2s6lAe/OAz71tsXFFGtohu22Mxuj5ybr/wdSs0ToQEwfjm0Zh3PxjZxIvz9TfbWWLjsmB8987JeBBNznpv1HfsyaJ8i8de5EdlorGMjrDjoP5wRDQ8IR/s6D/efqfp1IWF01AY+/QHsO0LM+E5P5aLc0MJ1E+iy0JDP2fmpaH4qksWNVH49tdK4qTMFov91yCFM3l9nswmdJQhmWAm6TucNJksufszCWATnUgnMgEOPnRHTtrgbTSvPyMNcLponJP5zZ/RvI0l3SY33wficVIrS9WD4EmnwdNm8XYSH9vOMCPa1/oIyfikKPuCok+nASlvJ1aGpB4dB5OKX5Acqj4Y+zVuh/KLvZcPmNJ6oFQT/V8C/QHBw3ImltfKowAAAABJRU5ErkJggg==" style="width: 16px;margin-right: 10px;">Sign in with Google</a>
                            <!--google login end-->
                          <div class="search-fields text-center" style="font-size: 15px; padding-top:20px">                            
                                <p>Don't have account ? <a style="color:#000" href="{{ url('register') }}">Sign up</a></p>
                          </div>
                        </div>
                      {!! Form::close() !!}  
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="container">
            <p class="text-thik fs-14">©ACASA 2023 | Privacy | <a class="link" href="tel:+97142706989">+97142706989</a> | <a class="link" target="_blank" href="https://wa.link/wif9wh"><img src="{{url('/public/assets/svg/whatsapp.svg')}}"></a></p>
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