@extends("layout.master")

@section("title")
Specialization  | MyWebsite
@endsection

@section("content")

<div class="dashaboard-inner">
    <div class="sec-category-product">
     <div class="row no-gutter">
        <div class="column-lg-8">
           <div class="category-product-area">
              <div class="header-toolbar d-lg-flex align-items-center">
                 <div class="header-title">
                    <h2 class="title01">Specialization</h2>
                 </div>
                 <div class="toolbar-button-group ml-auto">
                    <ul class="d-flex align-items-center flex-wrap">
                      
                    </ul>
                 </div>
              </div>
           </div>

           <div class="category-product-list">
              <div class="item-category-product">
                 <div class="card-category-product">
                    <div class="card-category-product-header d-flex align-items-center">
                       <div class="card-category-title">
                          <span>Specialization</span>
                       </div>
                       
                    </div>
                    <table class="table" id="myTable">
                      <thead>
                          <tr class="table-warning">
                            <td>ID</td>
                            <td>Name</td>
                            <td class="text-center">Action</td>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($specialist as $specialists)
                          <tr>
                              <td>{{$specialists->id}}</td>
                              <td>{{$specialists->specialization}}</td>
                              <td class="text-center">
                                <button type="button" class="btn btn-info edit" data-toggle="modal" data-target="#edit-modal" value="{{ $specialists->id }}"   data-id="{{ $specialists->id }}">
                                  <i class="fa fa-edit"></I>
                                </button>
                                      <a href="{{ url('admin/specialist_delete/'.$specialists->id) }}" type="button" class="btn btn-info"><i class="fa fa-trash" style='color: white'></i></a>
                                    {{-- </form> --}}
                              </td>
                          </tr>
                          @endforeach
                      </tbody>
                    </table>
                 </div>
              </div>
           </div>
        </div>
        <div class="column-lg-4">
           <div class="card-simple">
              <div class="block-header">
                 <h3>AGGIUNGI / MODIFICA CATEGORIA</h3>
              </div>
            <div class="form-area">
              <form action="{{ route('specialist.store') }}" method="POST" enctype="multipart/form-data" id="form">
                @csrf
                 <div class="form-group">
                    <div class="input-filds">
                     <input type="hidden" name="specialist_id" id="specialist_id" value="">
                       <input type="text" class="form-control" placeholder="Specialist" id="specialization" name="specialization">
                       @error('specialization')
                       <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                       @enderror
                     </div>
                 </div>
                 <div class="form-group">
                    <button class="btn-save w-100">
                       Save & Edit
                    </button>
                 </div>
                </form>
            </div>
           </div>
        </div>
     </div>
    </div>
  </div>
  <!-- jquery library js -->
  <script src="{{	asset('admin/js/jquery.min.js')	}}"></script>
  <!-- jquery library js -->
     <!-- jquery ui -->
     <script src="{{ asset('admin/jquery-ui/jquery-ui.min.js') }}"></script>
  <!-- bootstrap js file-->
  <script src="{{	asset('admin/js/bootstrap.bundle.min.js')	}}"></script>

  <!-- password show hide -->
  <script src="{{ asset('admin/jquery-ui/jquery-1.19.3.validate.min.js') }}"></script>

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
         $(document).on('click','.edit',function(){
            var id = $(this).val();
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