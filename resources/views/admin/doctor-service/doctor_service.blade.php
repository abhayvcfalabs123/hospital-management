@extends('layout.master')
@section('title')
{{ __('messages.doctor_service') }} | Centro Medico Lucano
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
                   <div class="sec-filter-search">
                      <div class="d-md-flex align-items-center">

                         <form action="{{ route('doctor') }}" method="get">
                         <div class="search-area">
                            <div class="form-group m-0">
                               <div class="search-filed position-relative">
                                  <input class="form-control" type="text" value="" name="search" id="search">
                                  <button class="btn-search">
                                     <img src="images/ic-search.svg" data-bs-toggle="tooltip" data-bs-placement="top" title="Search" alt="">
                                  </button>
                               </div>
                            </div>
                         </div>
                        </form>
                      </div>
                   </div>

                   <div class="product-services-table-wrapper">
                      <div class="table-responsive">
                         <table class="table table-bordered table-hover table-product-services">
                            <thead>
                               <tr>
                                  <th>{{ __('messages.s_no') }}</th>
                                  <th>{{ __('messages.first_name') }}</th>
                                  <th>{{ __('messages.last_name') }}</th>
                                  <th>{{ __('messages.email') }}</th>
                                  <th>{{ __('messages.specialization') }}</th>
                                  <th>{{ __('messages.mobile') }}</th>
                                  <th>{{ __('messages.license') }}</th>
                                  <th>{{ __('messages.gender') }}</th>
                                  <th>{{ __('messages.action') }}</th>

                               </tr>
                            </thead>
                            <tbody>

                            </tbody>

                         </table>
                         {{-- {!! $all_doctor->withQueryString()->links('pagination::bootstrap-5') !!} --}}
                      </div>
                   </div>

                </div>
             </div>
             <div class="column-md-4">
                <div class="card-product-services">
                    <div class="block-header d-flex">
                       <h3 class="px-0">{{ __('messages.doctor_service') }}</h3>
                       <div class="ml-auto sec-details">

                       </div>
                    </div>
                    <form action="{{route('add-doctor')}}" method="POST" enctype="multipart/form-data" id="form">
                     @csrf
                    <div class="form-single">
                      <input type="hidden" id="doctor_id" name="doctor_id" value="{{ old('doctor_id')}}">
                      <div class="row gutters-spacers two-col">
                        <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.doctor') }}</label>
                               <select class="selectpicker select-custom common-select" id="doctor" name="doctor"
                                  title="{{ __('messages.doctor') }}">
                                  @foreach($all_doctor as $doctor)
                                  <option value="{{$doctor->id}}" {{ old('doctor') == $doctor->id ? 'selected' : '' }}>{{$doctor->first_name.' '.$doctor->last_name}}</option>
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
                               <select class="selectpicker select-custom common-select" id="doctor_services" name="doctor_service"
                                  title="{{ __('messages.doctor_service') }}">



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
                               <input class="form-control" type="text" id="amount" name="amount" placeholder="{{ __('messages.amount') }}"  value="{{ old('amount') }}">
                               @error('amount')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>

                      <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.percent') }}</label>
                               <input class="form-control" type="text" id="percent" name="percent" placeholder="{{ __('messages.percent') }}"  value="{{ old('percent') }}">
                               @error('percent')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>


                       <div class="form-group">
                          <button class="btn-save w-100">
                           Save & Update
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
    <div class="modal fade" id="delete_confirm">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button> --}}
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
    </div>

    {{-- end of confirm delete pop modal --}}


  <script>





     // paginate tooltip
     $(document).ready(function() {

$('ul.pagination li:first-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Previous"});
$('ul.pagination li:last-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Next"});



});
      /*------------------------------------------
    --------------------------------------------
    Click to Edit Button
    --------------------------------------------
    --------------------------------------------*/
    $(document).ready(function(){
      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });

    //   select doctor code
    $(document).on('change',"#doctor",function() {
        var id = $(this).val();
    //   console(id);
      $.ajax({
               type:"post",
               url:"{{ route('select-doctor-services') }}",
               data : {'id' : id},
               success:function(response){
                //    console.log(response.data.name);
                   console.log(response);
                   $.each(response.data, function () {
                    $('#doctor_services').append('<option value="' + response.data[0].id + '">' + response.data.name + '</option>');
                    jQuery('.selectpicker').selectpicker('refresh');
                   });

                }
            });
    });

    //   doctor delete
      $(document).on('click','.doctor_delete',function(){
            var id = $(this).val();
            $('#delete_confirm').modal('show');
            $('.delete_ok').click(function(){
                $('#delete_confirm').modal('hide');
                $.ajax({
               type:"post",
               url:"{{ route('delete-doctor') }}",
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
            $.ajax({
               type:"post",
               url:"{{ route('edit-doctor') }}",
               data : {'id' : id},
               success:function(response){
                   console.log(response);

                   $('input[name="doctor_id"]').val(response.data.id);
                   $('input[name="first_name"]').val(response.data.first_name);

                   $('input[name="last_name"]').val(response.data.last_name);
                   $('input[name="email"]').val(response.data.email);
                   $('input[name="mobile_no"]').val(response.data.mobile_no);
                   $('input[name="license_no"]').val(response.data.license_no);
                //   $('input[name="gender"]').val(response.data.gender);
                //   $('input[name="specialization"]').val(response.data.specialization_id);
                   jQuery('select[name=gender]').val(response.data.gender);
                   jQuery('select[name=specialization]').val(response.data.specialization_id);

                        jQuery('.selectpicker').selectpicker('refresh');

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



@endsection

