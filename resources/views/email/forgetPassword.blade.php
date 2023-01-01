<h1>{{ __('messages.Forget_Password_Email') }}</h1>
   
{{ __('messages.Password_link') }}:
<a href="{{ route('reset.password.get', $token) }}"> {{ __('messages.Reset_Password') }}</a>