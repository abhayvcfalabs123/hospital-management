@extends("layout.master")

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
                        <li> <a href="" class="btn-services btn-create-page"><img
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
                                       <li><button type="button" id="edit" class="btn btn-default " value={{ $item->id }}  data-id={{ $item->id }}><img src="images/ic-category-edit.svg" alt=""></button></li>
                                       <li><button type="button" class="btn btn-default subspecialist_delete" value={{ $item->id }}   data-id={{ $item->id }}><i class="fa fa-trash-o" style="color: red"></i></button></li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="card-category-product-body">
                                 @foreach ($item->children as $subitem)


                                 <div class="category-text" id="edit" data-id={{ $subitem->id }} style="cursor: pointer;">{{ $subitem->name }}</div>
                                 @endforeach
                              </div>
                              <div class="card-category-product-footer d-flex">
                                 <a href="" class="btn-new-subcategory ml-auto">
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
               <div class="column-md-4">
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
                                   title="specialization">
                                   <option value="" >{{ __('messages.p&s') }}</option>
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
                                <input class="form-control" name="sub_specialization" id="sub_specialization" value="{{ old('sub_specialization') }}" placeholder="{{ __('messages.doctor_service') }}" value="{{old ('sub_specialization') }}">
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
   <div class="modal fade center-modal" id="delete_confirm" >
      <div class="modal-dialog modal-box-content">
        <div class="modal-content sdf">
          <div class="modal-header modal-head">
            {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button> --}}
            <h4 class="modal-title" ><b>{{ __('messages.Confirm_Your_Action') }}</b></h4>
          </div>
          <div class="modal-body">


              <div class="box-body">
                <div class="form-group">
                 <h6 class="confirm_message"> {{ __('messages.Are_You_Sure_You_Want_To_Delete_The_Selected_Item') }}</h6>

                </div>
              <div class="modal-footer confirm_delete_btn">
               <button type="button" class="btn btn-default delete_ok">{{ __('messages.Yes_I_m_Sure') }}</button> &nbsp;
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">{{ __('messages.No_Cancel') }}</button>

              </div>

          </div>
        </div>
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

           if ($("#registerUserForm").length > 0)
                 {
                $("#form").validate({
                 rules: {
                    specialization: {
                          required: true,
                          maxlength: 100,
                       },
                    },
                    messages: {
                      specialization: {required: "Please enter specialization"},
                    },
                });
              }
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
