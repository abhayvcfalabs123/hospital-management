@extends("layout.master")

@section("title")
Specialization  | Centro Medico Lucano
@endsection

@section("content")

<div class="dashaboard-inner">
   <div class="sec-product-and-services">
      <div class="gutter-product-services">
         <div class="column-md-8">
            <div class="sec-inner">
               <div class="header-toolbar d-lg-flex align-items-center">
                  <div class="header-title">
                     <h2 class="title01">Specialization</h2>
                  </div>
                  <div class="product-services-toolbar ml-auto">
                     <ul class="d-flex align-items-center flex-wrap">
                        <li> <a href="" class="btn-services btn-create-page"><img
                                 src="images/ic-new-product.svg" alt="">Add Specialization</a>
                        </li>

                     </ul>
                  </div>

               </div>
                     <div class="sec-filter-search">
                        <div class="d-md-flex align-items-center">

                           <form action="{{ route('specialist_index') }}" method="get">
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
                     </div>
                     <div class="product-services-table-wrapper">
                        <div class="table-responsive">

                           <table class="table table-bordered table-hover table-product-services" id="table_search">
                              <thead style="background: #f6f6f6;color:black;">
                                 <tr >
                                    <th><div class="d-flex align-items-center justify-content-center">S.No</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Specialization</div></th>
                                    <th class="text-center"><div class="d-flex align-items-center justify-content-center">Action</th>
                                 </tr>
                              </thead>
                              <tbody>


                                 @if(count($specialist) > 0)

                                 @foreach($specialist as $specialists)

                                 <tr id="edit" data-id={{ $specialists->id }}>
                                 <td><div class="d-flex align-items-center justify-content-center">{{$i++}}</div></td>
                                 <td><div class="d-flex align-items-center justify-content-center">{{$specialists->specialization}}</div></td>
                                 <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-default specialization_delete" value={{ $specialists->id }}   data-id={{ $specialists->id }}><i class="fa fa-trash-o" style="color: red" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"></i></button></div>
                              </td>
                              </tr>
                              @endforeach

                              </tbody>
                              @else
                             <tr ><td colspan="3"><div class="d-flex align-items-center justify-content-center"><h4>No Records</h4></div></td></tr>

                              @endif
                           </table>
                           {!! $specialist->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                     </div>

                  </div>
               </div>
               <div class="column-md-4">
                  <div class="card-product-services">
                     <div class="block-header d-flex">
                        <h3 class="px-0">Specialization</h3>
                        <div class="ml-auto sec-details">

                        </div>
                     </div>
                     <form action="{{ route('specialist_store') }}" method="POST" enctype="multipart/form-data" id="form">
                     @csrf
                     <div class="form-single">
                        <div class="row">
                           <div class="col-12 form-group">
                              <div class="filed-box">
                                 <input type="hidden" name="specialist_id" id="specialist_id" value="{{old ('specialist_id') }}">
                                 <label>Specialization</label>
                                 <input class="form-control" name="specialization" id="specialization" placeholder="Specialization" value="{{old ('specialization') }}">
                               @error('specialization')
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
            <h4 class="modal-title"><b>Delete Specialist</b></h4>
          </div>
          <div class="modal-body">


              <div class="box-body">
                <div class="form-group">
                 <h6 class="confirm_message">Are you sure you want to delete this Specialist information?</h6>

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
         $(document).ready(function(){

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
// paginate tooltip
            $(document).ready(function() {

            $('ul.pagination li:first-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Previous"});
            $('ul.pagination li:last-child').attr({'data-bs-toggle':'tooltip', 'data-bs-placement':"top","title":"Next"});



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
               url:"{{ route('specialist_Search') }}",
               data : {'search' : search},
               success:function(data){
                     console.log(data);
                     $('tbody').html(data);
                  //  window.location.reload();

                  }
            });


         });
//   Specialist delete
      $(document).on('click','.specialization_delete',function(){
                  var id = $(this).val();
                  $('#delete_confirm').modal('show');
                  $('.delete_ok').click(function(){
                     $('#delete_confirm').modal('hide');
                     $.ajax({
                     type:"post",
                     url:"{{ route('specialist_delete') }}",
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
               url:"{{ route('specialist_edit') }}",
               data : {'id' : id},
               success:function(response){
                     console.log(response);
                     $('input[name="specialization"]').val(response.data.specialization);
                     $('input[name="specialist_id"]').val(response.data.id);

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
