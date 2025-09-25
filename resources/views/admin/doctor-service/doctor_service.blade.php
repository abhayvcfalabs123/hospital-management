@extends('layout.master')
<link rel="stylesheet" href={{asset("admin/css/delete-confirm-popup.css") }}>
<link rel="stylesheet" href="{{ asset('admin/css/custom2.css') }}">
<style>
    .btn-search{
        right: 45px!important;
    }
    .select2-results__options
    {
        overflow-x: hidden!important;
    }
</style>
@section('title')
{{ __('messages.doctor_service') }} | {{__('messages.title')}}
@endsection
@section('content')
    <div class="dashaboard-inner">
       <div class="sec-product-and-services">
          <div class="gutter-product-services">
             <div class="column-md-8">
                <div class="sec-inner">
                   <div class="header-toolbar d-lg-flex align-items-center">
                      <div class="header-title">
                         <h2 class="title01">{{ __('messages.doctor_service') }}</h2>
                      </div>
                      <div class="product-services-toolbar ml-auto">
                         <ul class="d-flex align-items-center flex-wrap">
                            <li> <a href="" class="btn-services btn-create-page"><img src="images/ic-new-product.svg" alt="">{{ __('messages.add_doctor_service') }}</a>
                            </li>

                         </ul>
                      </div>

                   </div>

                   <div class="row mb-3">
                     <div class="col-4">
                     <form action="{{ route('doctor-service') }}" method="get">
                         <div class="search-area">
                            <div class="form-group m-0">
                               <div class="search-filed position-relative">
                                  <input class="form-control" type="text" value="{{$search}}" name="search" id="search">
                                  <button class="btn-search">
                                     <img src="images/ic-search.svg" data-toggle="tooltip" data-placement="top" title="{{ __('messages.doctor_service_search') }}" alt="">
                                  </button>
                               </div>
                            </div>
                         </div>
                        </form>

                     </div>
                     <!-- <div class="col-4">
                     <select  class="doctor_search" id="doctor_search" name="doctor_search"
                                  title="{{ __('messages.doctor_service_doctor') }}">
                                  <option value="" >Select Service</option>
                                  @foreach($all_services_sub as $service)
                                  <option value="{{$service->id}}" >{{$service->name}}</option>
                                  @endforeach


                               </select>

                     </div> -->
                     <!-- <div class="col-4">
                     <select  required class="service_search" id="doctors" name="doctors"
                                  title="{{ __('messages.doctor_service_doctor') }}">
                                  <option value="" >Select doctor</option>
                                  @foreach($all_doctor as $doctor)
                                  <option value="{{$doctor->id}}" >{{$doctor->first_name.' '.$doctor->last_name}}</option>
                                  @endforeach


                               </select>
                     </div> -->
                   </div>

                   <!-- <div class="sec-filter-search">
                      <div class="d-md-flex align-items-center">

                         <form action="{{ route('doctor-service') }}" method="get">
                         <div class="search-area">
                            <div class="form-group m-0">
                               <div class="search-filed position-relative">
                                  <input class="form-control" type="text" value="{{$search}}" name="search" id="search">
                                  <button class="btn-search">
                                     <img src="images/ic-search.svg" data-bs-toggle="tooltip" data-bs-placement="top" title="Search" alt="">
                                  </button>
                               </div>
                            </div>
                         </div>
                        </form>
                      </div>
                   </div> -->

                   <div class="product-services-table-wrapper">
                      <div class="table-responsive">
                         <table class="table table-bordered table-hover table-product-services">
                            <thead>
                               <tr>

                                  <th>{{ __('messages.first_name') }}</th>
                                  <th>{{ __('messages.last_name') }}</th>
                                  <th>{{ __('messages.Service') }}</th>
                                  <th>{{ __('messages.amount') }}</th>

                                  <th>{{ __('messages.percent') }}</th>
                                  <th>{{ __('messages.action') }}</th>

                               </tr>
                            </thead>
                            <tbody>
                              @if (count($doctor_service) > 0)
                              @foreach ($doctor_service as $service )
                              <tr id="edit" data-id={{ $service->id }} style="cursor: pointer;">

                                <td><div class="d-flex align-items-center justify-content-center">{{$service->first_name}}</div></td>
                                <td><div class="d-flex align-items-center justify-content-center">{{$service->last_name}}</div></td>
                                <td><div class="d-flex align-items-center justify-content-center">{{$service->name}}</div></td>
                                <td><div class="d-flex align-items-center justify-content-center">{{$service->amount}}</div></td>

                                <td><div class="d-flex align-items-center justify-content-center">{{$service->percent}}</div></td>

                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <button type="button" class="btn btn-default doctor_service_delete"
                                            value={{ $service->id }} data-id={{ $service->id }}><i
                                                class="fa fa-trash-o" style="color: red"
                                                data-toggle="tooltip" data-placement="top" title="{{ __('messages.doctor_service_delete') }}"></i></button></div>
                                </td>
                             </tr>
                              @endforeach
                            </tbody>
                            @else
                            <tr>
                                <td colspan="12">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <p style="margin-top:0.5rem !important; margin-bottom:0.5rem !important">{{ __('messages.No_records_found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endif

                         </table>
                         {!! $doctor_service->withQueryString()->links('pagination::bootstrap-5') !!}
                      </div>
                   </div>

                </div>
             </div>
             <div class="column-md-4" style="max-height:380px !important">
                <div class="card-product-services">
                    <div class="block-header d-flex">
                       <h3 class="px-0">{{ __('messages.doctor_service') }}</h3>
                       <div class="ml-auto sec-details">

                       </div>
                    </div>
                    <form action="{{route('add-doctor-service')}}" method="POST" enctype="multipart/form-data" id="form">
                     @csrf
                    <div class="form-single">
                      <input type="hidden" id="doctor_id" name="doctor_id" value="{{ old('doctor_id')}}">
                      <div class="row gutters-spacers two-col">
                        <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.doctor_service_doctor') }}</label>
                               <select  required class="dc_edits" id="doctor" name="doctor"
                                  title="{{ __('messages.doctor_service_doctor') }}">
                                  @foreach($all_doctor as $doctor)
                                  <option value="{{$doctor->id}}" >{{$doctor->first_name.' '.$doctor->last_name}}</option>
                                  @endforeach


                               </select>
                               @error('doctor')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>

                         <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.doctor_service') }}</label>
                               <select required class="edit_doctor_service" id="doctor_services" name="doctor_service"
                                  title="{{ __('messages.doctor_service') }}">
                                  <option value="" >Select Service</option>



                               </select>
                               @error('doctor_service')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                     </div>


                       <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.amount') }}</label>
                               <input class="form-control" required type="number" id="amount" name="amount" placeholder="{{ __('messages.amount') }}"  value="" >
                               @error('amount')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>
                      <div class="row">
                        <div class="col-12 form-group">
                           <div class="filed-box">
                              <label>{{__('messages.Doctor_service_Commision_Type')}}</label>
                              <select required class="selectpicker select-custom common-select" id="commision_type" name="commision_type"
                              title="{{__('messages.Doctor_service_Commision_Type')}}">
                              {{-- <option value="">{{__('messages.Doctor_service_Select_Commision')}}</option> --}}
                              <option value="1">{{__('messages.Doctor_service_Direct')}}</option>
                              <option value="2">{{__('messages.Doctor_service_Percent')}}</option>


                           </select>
                           @error('commision_type')
                           <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                           @enderror
                           </div>
                        </div>
                     </div>
                      <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.percent') }}</label>
                               <input required class="form-control" type="number" id="percent" name="percent" placeholder="{{ __('messages.percent') }}"  value="">
                               @error('percent')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>


                       <div class="form-group">
                          <button class="btn-save w-100">
                           {{ __('messages.s&u') }}
                          </button>
                       </div>

                    </div>
                 </form>
                 </div>
             </div>
          </div>
       </div>
    </div>

    {{-- confirm delete pop modal --}}
    {{-- <div class="modal fade" id="delete_confirm">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">

              <h4 class="modal-title"><b>Delete Doctor</b></h4>
            </div>
            <div class="modal-body">


                <div class="box-body">
                  <div class="form-group">
                   <h6 class="confirm_message">Are you sure you want to delete this doctor information?</h6>

                  </div>
                <div class="modal-footer confirm_delete_btn">
                  <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-default delete_ok">OK</button>
                </div>

            </div>
          </div>
        </div>
      </div>
    </div> --}}

    {{-- end of confirm delete pop modal --}}

     {{-- confirm delete pop modal --}}

 <div style="display:none !important;" id="delete_confirm" role="dialog" tabindex="-1" aria-modal="true" class="alert-modal app-session-modal-window confirmatin-modal custom-modal custom-modal-button d-block fade center-modal dlt_popup">
   <div role="document" class="modal-dialog modal-dialog-centered modal-sm" >
   <div class="modal-content">
   <div class="content-first confirmatin-modal confirmation_modal ng-star-inserted">
   <div class="content-second ng-star-inserted">
   <div class="modal-header">
   <h4 id="exampleModalLongTitle" class="modal-title">{{__('messages.Confirm_Your_Action')}}</h4>
   </div>
   <div class="modal-body">
   <p>{{__('messages.Are_You_Sure_You_Want_To_Delete_The_Selected_Item')}}</p>
   </div>
   <div class="modal-footer cust">
   <div class="modal-footer-lead">
   <button class="btn btn-light-green delete_ok">{{__('messages.Yes_I_m_Sure')}}</button><button class="btn btn-dark-blue no_cancel">{{__('messages.No_Cancel')}}</button>
   </div>
   </div>
   </div>
   <!----><!----><!---->
   </div>
   <!----><!----><!----><!----><!----><!---->
   </div>
   </div>
</div>


{{-- end of confirm delete pop modal --}}


  <script>





     // paginate tooltip
//      $(document).ready(function() {

// $('ul.pagination li:first-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Previous"});
// $('ul.pagination li:last-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Next"});

// });


      /*------------------------------------------
    --------------------------------------------
    Click to Edit Button
    --------------------------------------------
    --------------------------------------------*/
    $(document).ready(function(){

      $(".doctor_search").select2();
       $(".edit_doctor_service").select2();
        $(".dc_edits").select2();

      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });

    //   select doctor code
    $(document).on('change',"#doctor",function() {
      var id = $(this).val();
       callUserSpecilization(id, function(){})
    });

    function callUserSpecilization(id, callback) {

    //   console(id);
      $.ajax({
               type:"post",
               url:"{{ route('select-doctor-services') }}",
               data : {'id' : id},
               success:function(response){
                   $('#doctor_services').html('');
                   $.each(response.data, function (index,value) {

                    $('#doctor_services').append('<option value="' + value.id + '">' + value.name + '</option>');
                    jQuery('.selectpicker').selectpicker('refresh');
                   });

                   callback()

                }
            });
    }

    //   doctor service delete
      $(document).on('click','.doctor_service_delete',function(){
            var id = $(this).val();
            $('#delete_confirm').modal('show');
            $('#delete_confirm').removeClass('hide');
            $('.no_cancel').click(function(){
               $('#delete_confirm').modal('hide');
               $('#delete_confirm').addClass('hide');
               window.location.reload();

            })
            $('#delete_confirm').modal('show');
            $('.delete_ok').click(function(){
                $('#delete_confirm').modal('hide');
                $.ajax({
               type:"post",
               url:"{{ route('doctor_delete') }}",
               data : {'id' : id},
               success:function(response){
                   console.log(response);
                   window.location.reload();

                }
            });

            });
      });
        //  edit doctor
         $(document).on('click','#edit',function(){
            var id = $(this).attr('data-id');
            // $("tr").click(function(){
                   $(this).addClass("selected").siblings().removeClass("selected");
               //  })
            $.ajax({
               type:"post",
               url:"{{ route('doctor_service_edit') }}",
               data : {'id' : id},
               success:function(response){
                   console.log(response.data.commision_type);
                   $('select[name=doctor]').val(response.data.doctor_id).change();
                   callUserSpecilization(response.data.doctor_id, function (){
                     $('input[name="doctor_id"]').val(response.data.id);
                   $('input[name="amount"]').val(response.data.amount);
                   $('input[name="percent"]').val(response.data.percent);
                 
                 setTimeout(() => {
                  $('select[name=doctor_service]').val(response.data.sub_specialization).change();
                  $('select[name=commision_type]').val(response.data.commision_type).change();
                 }, 1000);
                   });

               }
            });
         });
      });

</script>
<script>
   @if(Session::has('success'))
    toastr.options =
    {
       "closeButton" : true,
       "progressBar" : true
    }
          toastr.success("{{ session('success') }}");
    @endif

    @if(Session::has('exist'))
    toastr.options =
    {
       "closeButton" : true,
       "progressBar" : true
    }
          toastr.error("{{ session('exist') }}");
    @endif


  </script>

<style>
  label.error {
       color: #dc3545;
       font-size: 14px;
  }
  #specialization{
   color: black;
  }

</style>

<script>


   $(document).ready(function(){
      $(".service_search").select2();
      $('.service_search').on("change", function(e) {
         console.log($(this).val());
         // alert($(this).val());
      });
   });

   $(document).ready(function(){
      $(".doctor_search").select2();
      $('.doctor_search').on("change", function(e) {
         console.log($(this).val());
         // alert($(this).val());
      });
   });
</script>

@endsection

