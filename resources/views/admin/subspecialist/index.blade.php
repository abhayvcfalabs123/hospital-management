@extends("layout.master")
<link rel="stylesheet" href={{asset("admin/css/delete-confirm-popup.css") }}>
<link rel="stylesheet" href="{{ asset('admin/css/custom2.css') }}">

@section("title")
{{ __('messages.specialization') }}  | {{__('messages.title')}}
@endsection

@section("content")

<div class="dashaboard-inner">
   <div class="sec-product-and-services">
      <div class="gutter-product-services">
         <div class="column-md-8">
            <div class="sec-inner">
               <div class="header-toolbar d-lg-flex align-items-center">
                  <div class="header-title">
                     <h2 class="title01">{{ __('messages.specialization') }}</h2>
                  </div>
                  <div class="product-services-toolbar ml-auto">
                     <ul class="d-flex align-items-center flex-wrap">
                        <li> <a href="" class="btn-services btn-create-page"  ><img
                                 src="images/ic-new-product.svg" alt="">{{ __('messages.a_s&s') }}</a>
                        </li>

                     </ul>
                  </div>

               </div>
                     {{-- <div class="sec-filter-search">
                        <div class="d-md-flex align-items-center">
                           <form action="{{ route('sub-specialist') }}" method="get">
                           <div class="search-area">
                              <div class="form-group m-0">
                                 <div class="search-filed position-relative">
                                    <input class="form-control" type="text" value="{{$search}}" id="search" name="search" >
                                    <button class="btn-search" type="submit">
                                       <img src="images/ic-search.svg" data-bs-toggle="tooltip" data-bs-placement="top" title="Search" alt="">
                                    </button>
                                 </div>
                              </div>
                           </div>
                           </form>
                        </div>
                     </div> --}}
                     @if(count($subspecialist) > 0)
                     @foreach ($subspecialist as $item)


                     <div class="category-product-list">
                        <div class="item-category-product">
                           <div class="card-category-product">
                              <div class="card-category-product-header d-flex align-items-center">
                                 <div class="card-category-title">
                                    <span>{{$item->name}}</span>
                                 </div>
                                 <div class="card-category-action ml-auto">
                                    <ul class="d-flex align-items-center">
                                       <li><a href="#" type="button" id="edit" data-toggle="tooltip" data-placement="top" title="{{ __('messages.specialization_edit') }}" class="btn btn-default " value={{ $item->id }}  data-id={{ $item->id }}><img src="images/ic-category-edit.svg" alt=""></a></li>
                                       <li><button type="button" class="btn btn-default subspecialist_delete" data-toggle="tooltip" data-placement="top" title="{{ __('messages.specialization_delete') }}" value={{ $item->id }}   data-id={{ $item->id }}><i class="fa fa-trash-o" style="color: red"></i></button></li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="card-category-product-body">
                                 @foreach ($item->children as $subitem)


                                 <div class="category-text" id="edit" data-id={{ $subitem->id }} style="cursor: pointer;"><a href="#"> {{ $subitem->name }} </a></div>
                                 @endforeach
                              </div>
                              <div class="card-category-product-footer d-flex">
                                 <a href="#" class="btn-new-subcategory ml-auto specialist " value={{ $item->id }}   data-id={{ $item->id }}>
                                    <img src="images/ic-new-category.svg" alt=""> {{ __('messages.a_s&s') }}
                     </a>
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach
                  </tbody>
                  @else
                 <tr ><td colspan="3"><div class="d-flex align-items-center justify-content-center"><p>{{ __('messages.No_records_found') }}</p></div></td></tr>

                  @endif

                  </div>
               </div>
               <div class="column-md-4" style="max-height:250px !important">
                  <div class="card-product-services">
                     <div class="block-header d-flex">
                        <h3 class="px-0">{{ __('messages.s&s') }}</h3>
                     </div>
                     <form action="{{ route('subspecialist_store') }}" method="POST" enctype="multipart/form-data" id="form">
                     @csrf
                     <div class="form-single">
                        <div class="row">
                           <div class="col-12 form-group">
                            <div class="filed-box special">
                                <input type="hidden" name="sub_specialist_id" id="sub_specialist_id" value="{{old ('sub_specialist_id') }}">
                                <label>{{ __('messages.specialization') }}</label>
                                <select class="selectpicker select-custom common-select" id="specialization_id" name="specialization_id"
                                   title="{{__('messages.specialization')}}" >
                                   {{-- <option value="" >{{ __('messages.p&s') }}</option> --}}
                                   @foreach($all_specialization as $specialist)
                                   <option value="{{$specialist->id}}" {{ old('specialization_id') == $specialist->id ? 'selected' : '' }}>{{$specialist->name}}</option>
                                   @endforeach
                                </select>
                                @error('specialization_id')
                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                @enderror
                             </div>
                            <div class="filed-box">
                                <label> {{ __('messages.s_d&s') }}</label>
                                <input class="form-control" name="sub_specialization" id="sub_specialization" value="{{ old('sub_specialization') }}" placeholder="{{ __('messages.s_d&s') }}" value="{{old ('sub_specialization') }}" required>
                              @error('sub_specialization')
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

 <div style="display: none !important" id="delete_confirm" role="dialog" tabindex="-1" aria-modal="true" class="alert-modal app-session-modal-window confirmatin-modal custom-modal custom-modal-button d-block fade center-modal dlt_popup">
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

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js">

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
    <script>
// paginate tooltip
$(document).ready(function() {

$('ul.pagination li:first-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Previous"});
$('ul.pagination li:last-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Next"});



});

        $(document).ready(function(){

         // search value set
         // $("#search").keydown(function(e) {
         //   var search = $('#search').val();
         //    alert(search);
         // });


                $("#form").validate({
                 rules: {
                  sub_specialization: {
                          required: true,
                       },
                    },
                    messages: {
                     sub_specialization: {
                        required: "{{__('messages.sub_specialization_validation_specialization')}}"
                     },
                    },
                });

            });

              /*------------------------------------------
    --------------------------------------------
    Click to delete Button
    --------------------------------------------
    --------------------------------------------*/
    $(document).ready(function(){
      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });
      // --------------------------------------------
      //       --------------------------------------------
      //       Click to Search Button
      //       --------------------------------------------
      //       -------------------------------------------- --
      $("#search").keydown(function(e) {
            var search = $('#search').val();
            // console.log(search);
            $.ajax({
               type:"get",
               url:"{{ route('subspecialist_Search') }}",
               data : {'search' : search},
               success:function(data){
                     console.log(data);
                     $('tbody').html(data);
                  //  window.location.reload();

                  }
            });


         });
//   Specialist delete
      $(document).on('click','.subspecialist_delete',function(){
                  var id = $(this).val();
                  $('#delete_confirm').modal('show');
                  $('#delete_confirm').removeClass('hide');
            $('.no_cancel').click(function(){
               $('#delete_confirm').modal('hide');
               $('#delete_confirm').addClass('hide');
               window.location.reload();
            })

                  $('.delete_ok').click(function(){
                     $('#delete_confirm').modal('hide');
                     $.ajax({
                     type:"post",
                     url:"{{ route('subspecialist_delete') }}",
                     data : {'id' : id},
                     success:function(response){
                        console.log(response);
                        window.location.reload();

                     }
                  });

                  });
            });



             /*------------------------------------------
    --------------------------------------------
    Click to sub specialist Button
    --------------------------------------------
    --------------------------------------------*/
         $(document).on('click','.specialist',function(){
            var id = $(this).attr("data-id");
            // alert(id);
            jQuery('select[name=specialization_id]').val(id);
            jQuery('.selectpicker').selectpicker('refresh');



});

/*------------------------------------------
    --------------------------------------------
    Click to create specialization Button
    --------------------------------------------
    --------------------------------------------*/

            $(document).on('click','.create_specialization',function(){

               $('.special').css({'display':'none'});

         });

     /*------------------------------------------
    --------------------------------------------
    Click to Edit Button
    --------------------------------------------
    --------------------------------------------*/
         $(document).on('click','#edit',function(){

            var id = $(this).attr("data-id");
            $.ajax({
               type:"post",
               url:"{{ route('subspecialist_edit') }}",
               data : {'id' : id},
               success:function(response){
                  var parent_id = response.data.parent_id;
                    console.log(parent_id);
                     console.log(response);
                     if(parent_id == null)
                     {
                        $('.special').css({'display':'none'});
                     }
                     $('input[name="sub_specialization"]').val(response.data.name);
                     $('input[name="sub_specialist_id"]').val(response.data.id);
                     jQuery('select[name=specialization_id]').val(response.data.parent_id);
                        jQuery('.selectpicker').selectpicker('refresh');

               }
            });
         });
      });


            </script>


         <script>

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
