@extends("layout.master")

@section("title")
Patient  | Centro Medico Lucano
@endsection

@section("content")

    <div class="dashaboard-inner">
       <div class="sec-product-and-services">
          <div class="gutter-product-services">
             <div class="column-md-8">
                <div class="sec-inner">
                   <div class="header-toolbar d-lg-flex align-items-center">
                      <div class="header-title">
                         <h2 class="title01">PATIENT INFORMATION</h2>
                      </div>
                      <div class="product-services-toolbar ml-auto">
                         <ul class="d-flex align-items-center flex-wrap">
                            <li> <a href="" class="btn-services btn-create-page"><img
                                     src="images/ic-new-product.svg" alt="">Add Patient</a>
                            </li>

                            
                         </ul>
                      </div>

                   </div>
                   <div class="sec-filter-search">
                      <div class="d-md-flex align-items-center">
                          
                         <form action="{{ route('patient') }}" method="get">
                         <div class="search-area">
                            <div class="form-group m-0">
                               <div class="search-filed position-relative">
                                  <input class="form-control" type="text" value="{{ $search }}" id="search" name="search">
                                  <button class="btn-search">
                                     <img src="images/ic-search.svg" alt="">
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
                            <thead style="
                            background: #f6f6f6;
                            color:black;
                        "> 
                                <tr >
                                    <th><div class="d-flex align-items-center justify-content-center">ID</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Name</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Age</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Gender</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Disease</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Blood Group</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Allergies</div></th>
                                    <th><div class="d-flex align-items-center justify-content-center">Contact</div></th>
                                    <th class="text-center"><div class="d-flex align-items-center justify-content-center">Action</th>
                                  </tr>
                            </thead>
                            @if(count($patient) > 0)
                            <tbody>
                              @foreach($patient as $patients)
                              <tr id="edit" data-id={{ $patients->id }}>
                              <td><div class="d-flex align-items-center justify-content-center">{{$i++}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->name}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->age}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->gender}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->disease}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->blood_group}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->allergies}}</div></td>
                              <td><div class="d-flex align-items-center justify-content-center">{{$patients->contact}}</div></td>
                              <td class="text-center">
                                 <div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-default patient_delete" value={{ $patients->id }}   data-id={{ $patients->id }}><i class="fa fa-trash-o" style="color: red"></i></button></div>
                           </td>
                           </tr>
                           @endforeach
                            </tbody>
                            @else
                            <tr ><td colspan="9"><div class="d-flex align-items-center justify-content-center"><h4>Data not found</h4></div></td></tr>
                             @endif
                         </table>
                         {!! $patient->withQueryString()->links('pagination::bootstrap-5') !!}
                      </div>
                   </div>

                </div>
             </div>
             <div class="column-md-4">
                <div class="card-product-services">
                   <div class="block-header d-flex">
                      <h3 class="px-0">PATIENT INFORMATION</h3>
                      <div class="ml-auto sec-details">
                          
                      </div>
                   </div>
                   <form action="{{ route('patient_store') }}" method="POST" enctype="multipart/form-data" id="form" name="form">
                    @csrf
                   <div class="form-single">
                      <div class="row">
                         <div class="col-12 form-group">
                            <div class="filed-box">
                                <input type="hidden" name="patient_id" id="patient_id" value="">
                               <label>Name</label>
                               <input class="form-control" name="name" id="name" placeholder="Name">
                               @error('name')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>

                      <div class="row gutters-spacers two-col">
                         <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>Age </label>
                               <input class="form-control" id="age" name="age" placeholder="Age">
                               @error('age')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>

                         <div class="col-md-6 form-group">
                            <div class="filed-box">
                               <label>Gender</label>
                               <select class="selectpicker select-custom common-select" id="gender" name="gender"
                                  title="Gender" >
                                  <option value="Male" >Male</option>
                                  <option value="Female" >Female</option>
                               </select>
                               @error('gender')
                               <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                               @enderror
                            </div>
                         </div>
                      </div>
                      <div class="row">
                        <div class="col-12 form-group">
                           <div class="filed-box">
                              <label>Disease</label>
                              <input class="form-control" id="disease" name="disease" placeholder="Disease">
                              @error('disease')
                              <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                              @enderror
                           </div>
                        </div>
                     </div>

                     <div class="row">
                        <div class="col-12 form-group">
                           <div class="filed-box">
                              <label>Blood Group</label>
                              <input class="form-control" id="blood_group" name="blood_group" placeholder="Blood Group">
                              @error('blood_group')
                              <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                              @enderror
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-12 form-group">
                           <div class="filed-box">
                              <label>Allergies</label>
                              <input class="form-control" id="allergies" name="allergies" placeholder="Allergies">
                              @error('blood_group')
                              <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                              @enderror
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-12 form-group">
                           <div class="filed-box">
                              <label>Contact</label>
                              <input class="form-control" id="contact" name="contact" placeholder="Contact">
                              @error('contact')
                              <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                              @enderror
                           </div>
                        </div>
                     </div>
                      <div class="form-group">
                         <button class="btn-save w-100">
                            Save & Edit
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
            <h4 class="modal-title"><b>Delete Patient</b></h4>
          </div>
          <div class="modal-body">


              <div class="box-body">
                <div class="form-group">
                 <h6 class="confirm_message">Are you sure you want to delete this Patient information?</h6>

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
        
            if ($("#form").length > 0) {
                $("#form").validate({
                 rules: {
                    name: {
                          required: true,
                       },
                    },
                    messages: {
                      name: {required: "Please enter name"},
                    },
                });
            }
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
                 $(document).on('click','#edit',function(){
                  var id = $(this).attr("data-id");
                    $.ajax({
                       type:"post",
                       url:"{{ route('patient_edit') }}",
                       data : {'id' : id},
                       success:function(response){
                           console.log(response);
                          
                           $('input[name="patient_id"]').val(response.data.id);
                           $('input[name="name"]').val(response.data.name);
                          $('input[name="age"]').val(response.data.age);
                          $('input[name="disease"]').val(response.data.disease);
                          $('input[name="blood_group"]').val(response.data.blood_group);
                          $('input[name="allergies"]').val(response.data.allergies);
                          $('input[name="contact"]').val(response.data.contact);
                          jQuery('select[name=gender]').val(response.data.gender);
                        jQuery('.selectpicker').selectpicker('refresh');
                          
                       }
                       
                    });
                 });
              });

              //   Specialist delete
               $(document).on('click','.patient_delete',function(){
                           var id = $(this).val();
                           $('#delete_confirm').modal('show');
                           $('.delete_ok').click(function(){
                              $('#delete_confirm').modal('hide');
                              $.ajax({
                              type:"post",
                              url:"{{ route('patient_delete') }}",
                              data : {'id' : id},
                              success:function(response){
                                 console.log(response);
                                 window.location.reload();

                              }
                           });

                           });
                     });
// ............  patient delete...................
            //    $("#search").keydown(function(e) {
            // var search = $('#search').val();
            // console.log(search);
            // $.ajax({
            //    type:"get",
            //    url:"{{ route('patient_Search') }}",
            //    data : {'search' : search},
            //    success:function(data){
            //          console.log(data);
            //          $('tbody').html(data);
            //     //    window.location.reload();
            //       }
            //    });
            // });



        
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