@extends('layout.master')
@section('title')
Doctor | Centro Medico Lucano
@endsection
@section('content')

    <div class="dashaboard-inner">
       <div class="sec-product-and-services">
          <div class="gutter-product-services">
             <div class="column-md-8">
                <div class="sec-inner">
                   <div class="header-toolbar d-lg-flex align-items-center">
                      <div class="header-title">
                         <h2 class="title01">{{ __('messages.doctor_info') }}</h2>
                      </div>
                      <div class="product-services-toolbar ml-auto">
                         <ul class="d-flex align-items-center flex-wrap">
                            <li> <a href="" class="btn-services btn-create-page"><img src="images/ic-new-product.svg" alt="">{{ __('messages.add_d') }}</a>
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
                                  <input class="form-control" type="text" value="{{$search}}" name="search" id="search">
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
                                  <th>{{ __('messages.spe') }}</th>
                                  <th>{{ __('messages.mobile') }}</th>
                                  <th>{{ __('messages.license') }}</th>
                                  <th>{{ __('messages.gender') }}</th>
                                  <th>{{ __('messages.action') }}</th>

                               </tr>
                            </thead>
                            <tbody>
                              @if(count($all_doctor) > 0)
                              @foreach($all_doctor as $all_doctors)

                              <tr id="edit" data-id={{ $all_doctors->id }}>
                              <td><div class="d-flex align-items-center justify-content-center">{{$i++}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->first_name}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->last_name}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->email}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->name}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->mobile_no}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->license_no}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$all_doctors->gender}}</div></td>
                              <td class="text-center">
                                 <div class="d-flex align-items-center justify-content-center"><button type="button"  data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" class="btn btn-default doctor_delete" value={{ $all_doctors->id }}   data-id={{ $all_doctors->id }}><i class="fa fa-trash-o" style="color: red"></i></button></div>
                           </td>
                           </tr>
                           @endforeach
                            </tbody>
                            @else
                            <tr ><td colspan="9"><div class="d-flex align-items-center justify-content-center"><h5>{{ __('messages.dnf') }}</h5></div></td></tr>
                              
                            @endif
                         </table>
                         {!! $all_doctor->withQueryString()->links('pagination::bootstrap-5') !!}
                      </div>
                   </div>

                </div>
             </div>
             <div class="column-md-4">
                <div class="card-product-services">
                    <div class="block-header d-flex">
                       <h3 class="px-0">{{ __('messages.doctor_info') }}</h3>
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
                                <label>{{ __('messages.first_name') }}</label>
                                <input class="form-control" type="text" id="first_name" name="first_name" placeholder="{{ __('messages.first_name') }}"  value="{{ old('first_name') }}">
                                @error('first_name')
                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                @enderror
                             </div>
                          </div>

                          <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.last_name') }}</label>
                               <input class="form-control" type="text" id="last_name" name="last_name" placeholder="{{ __('messages.last_name') }}"  value="{{ old('last_name') }}">
                               @error('last_name')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>


                       </div>
                       <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.email') }}</label>
                               <input class="form-control" type="email" id="email" name="email" placeholder="{{ __('messages.email') }}"  value="{{ old('email') }}">
                               @error('email')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>

                      <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.mobile') }}</label>
                               <input class="form-control" type="text" id="mobile_no" name="mobile_no" placeholder="{{ __('messages.mobile') }}"  value="{{ old('mobile_no') }}">
                               @error('mobile_no')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>
                      <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.license') }}</label>
                               <input class="form-control" type="text" id="license_no" name="license_no" placeholder="{{ __('messages.license') }}"  value="{{ old('license_no') }}">
                               @error('license_no')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>
                      <div class="row gutters-spacers two-col">
                        <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.gender') }}</label>
                               <select class="selectpicker select-custom common-select" id="gender" name="gender"
                                  title="{{ __('messages.gender') }}">
                                  <option value="male" {{ old('gender') == "male" ? 'selected' : '' }}>{{ __('messages.male') }}</option>
                                  <option value="female" {{ old('gender') == "female" ? 'selected' : '' }}>{{ __('messages.female') }}</option>
                               </select>
                               @error('gender')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>

                         <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>{{ __('messages.spe') }}</label>
                               <select class="selectpicker select-custom common-select" id="specialization" name="specialization"
                                  title="{{ __('messages.spe') }}">
                                  @foreach($all_specialization as $specialist)
                                  <option value="{{$specialist->id}}" {{ old('specialization') == $specialist->id ? 'selected' : '' }}>{{$specialist->name}}</option>
                                  @endforeach


                               </select>
                               @error('specialization')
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
   //  // search
   //      $("#search").keydown(function(e) {
   //          var search = $('#search').val();
   //          // console.log(search);
   //          $.ajax({
   //             type:"get",
   //             url:"{{ route('doctor-search') }}",
   //             data : {'search' : search},
   //             success:function(data){
   //                 console.log(data);
   //                 $('tbody').html(data);
   //              //    window.location.reload();

   //              }
   //          });


   //      });

    //   doctor delete
      $(document).on('click','.doctor_delete',function(){
            var id = $(this).val();
            $('#delete_confirm').modal('show');
            $('.delete_ok').click(function(){
                $('#delete_confirm').modal('hide');
                $.ajax({
               type:"post",
               url:"{{route('delete_doctors') }}",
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

