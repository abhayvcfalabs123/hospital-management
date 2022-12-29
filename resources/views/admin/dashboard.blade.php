@extends("layout.master")
@section("title")
{{ __('messages.dashboard') }} | Centro Medico Lucano
@endsection

@section("content")


  <div class="dashaboard-inner">
     <div class="sec-costs-and-revenues">
        <div class="card-costs-revenues">
           <div class="header-toolbar d-lg-flex align-items-center">
              <div class="header-title">
                 <h2 class="title01">{{ __('messages.title') }}</h2>
              </div>
              
              
           </div>

           <div class="costs-revenues-row d-flex flex-wrap justify-content-center">
              <div class="card-column">
                 <div class="card-block">
                    <span class="img"> <img src="images/ic-revenues.svg" alt=""> </span>
                    <div class="card-text">
                       <h4>{{ __('messages.specialization') }}</h4>
                       <p><span>{{ $specialization }}</span></p>
                    </div>
                 </div>
              </div>
              <div class="card-column">
                 <div class="card-block">
                    <span class="img"> <img src="images/ic-costs.svg" alt=""> </span>
                    <div class="card-text">
                       <h4>{{ __('messages.patient') }}</h4>
                       <p><span>{{ $patientInfo }}</span></p>
                    </div>
                 </div>
              </div>
              <div class="card-column">
                 <div class="card-block">
                    <span class="img"> <img src="images/ic-balance.svg" alt=""> </span>
                    <div class="card-text">
                       <h4>{{ __('messages.doctor') }}</h4>
                       <p><span>{{ $doctorInfo }}</span></p>
                    </div>
                 </div>
              </div>
              <div class="card-column">
                 <div class="card-block">
                    <span class="img"> <img src="images/ic-budget.svg" alt=""> </span>
                    <div class="card-text">
                       <h4>{{ __('messages.doctor_service') }}</h4>
                       <p><span>{{ $subspecialist }}</span></p>
                    </div>
                 </div>
              </div>
           </div>
        </div>

     </div>
  </div>


{{-- toaster message --}}
<script>
     @if(Session::has('success'))
  toastr.options =
  {
  	"closeButton" : true,
  	"progressBar" : true
  }
  		toastr.success("{{ session('success') }}");
  @endif
</script>


@endsection
