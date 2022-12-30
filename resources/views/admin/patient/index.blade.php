@extends('layout.master')

@section('title')
{{ __('messages.patient_information') }} | Centro Medico Lucano
@endsection

@section('content')

    <div class="dashaboard-inner">
        <div class="sec-product-and-services">
            <div class="gutter-product-services">
                <div class="column-md-8">
                    <div class="sec-inner">
                        <div class="header-toolbar d-lg-flex align-items-center">
                            <div class="header-title">
                                <h2 class="title01">{{ __('messages.patient_information') }}</h2>
                            </div>
                            <div class="product-services-toolbar ml-auto">
                                <ul class="d-flex align-items-center flex-wrap">
                                    <li> <a href="" class="btn-services btn-create-page"><img
                                                src="images/ic-new-product.svg" alt="">{{ __('messages.add_patient') }}</a>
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
                                                <input class="form-control" type="text" value="{{ $search }}"
                                                    id="search" name="search">
                                                <button class="btn-search">
                                                    <img src="images/ic-search.svg" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Search" alt="">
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
                                    <thead
                                        style="
                            background: #f6f6f6;
                            color:black;
                        ">
                                        <tr>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.s_no') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.description') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.address') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.postal_code') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.city') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.province') }}
                                                </div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.pec_Email') }}
                                                </div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.es_code') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.fiscal_Code') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.vat_number') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.country') }}</div>
                                            </th>
                                            <th class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.action') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    @if (count($patient) > 0)
                                        <tbody>
                                            @foreach ($patient as $patients)
                                                <tr id="edit" data-id={{ $patients->id }}>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $i++ }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->company_name }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->address_line_1 }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->zip }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->city }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->state }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->email_pec }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->recipient_code }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->recipient_code }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->vat_number }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->country }}</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <button type="button" class="btn btn-default patient_delete"
                                                                value={{ $patients->id }} data-id={{ $patients->id }}><i
                                                                    class="fa fa-trash-o" style="color: red"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="Delete"></i></button></div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @else
                                        <tr>
                                            <td colspan="12">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <h6>{{ __('messages.dnf') }}</h6>
                                                </div>
                                            </td>
                                        </tr>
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
                            <h3 class="px-0">{{ __('messages.patient_information') }}</h3>
                            <div class="ml-auto sec-details">

                            </div>
                        </div>
                        <form action="{{ route('patient_store') }}" method="POST" enctype="multipart/form-data"
                            id="form" name="form">
                            @csrf
                            <div class="form-single">
                                <div class="row">
                                    <div class="col-12 form-group">
                                        <div class="filed-box">
                                            <input type="hidden" name="patient_id" id="patient_id" value="">
                                            <label>{{ __('messages.description') }}</label>
                                            <input class="form-control" name="description" id="description"
                                                value="{{ old('description') }}" placeholder="{{ __('messages.description') }}">
                                            @error('description')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 form-group">
                                        <div class="filed-box">

                                            <label>{{ __('messages.address') }}</label>
                                            <input class="form-control" name="address" id="address"
                                                value="{{ old('address') }}" placeholder="{{ __('messages.address') }}">
                                            @error('address')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row gutters-spacers two-col">
                                    <div class="col-md-6 form-group">
                                        <div class="filed-box">
                                            <label>{{ __('messages.postal_code') }}</label>
                                            <input class="form-control" type="text" id="postal_code"
                                                name="postal_code" placeholder="{{ __('messages.postal_code') }}"
                                                value="{{ old('postal_code') }}">
                                            @error('postal_code')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <div class="filed-box">
                                            <label>{{ __('messages.city') }}</label>
                                            <input class="form-control" type="text" id="city" name="city"
                                                placeholder="{{ __('messages.city') }}" value="{{ old('city') }}">
                                            @error('city')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row gutters-spacers two-col">
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.province') }}</label>
                                                <input class="form-control" type="text" id="province"
                                                    name="province" placeholder="{{ __('messages.province') }}"
                                                    value="{{ old('province') }}">
                                                @error('province')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.pec_Email') }}</label>
                                                <input class="form-control" type="email" id="email_pec"
                                                    name="email_pec" value="{{ old('email_pec') }}" placeholder="{{ __('messages.pec_Email') }}">
                                                @error('email_pec')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-12 form-group">
                                        <div class="filed-box">

                                            <label>{{ __('messages.esc_ei') }}</label>
                                            <input class="form-control" name="es_code" id="es_code"
                                                value="{{ old('es_code') }}" placeholder="{{ __('messages.esc_ei') }}">
                                            @error('es_code')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12 form-group">
                                        <div class="filed-box">

                                            <label>{{ __('messages.fiscal_Code') }}</label>
                                            <input class="form-control" name="fiscal_code" id="fiscal_code"
                                                placeholder="{{ __('messages.fiscal_Code') }}" value="{{ old('fiscal_code') }}">
                                            @error('fiscal_code')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row gutters-spacers two-col">
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.vat_number') }}</label>
                                                <input class="form-control" type="text" id="vat_number"
                                                    name="vat_number" placeholder="{{ __('messages.vat_number') }}"
                                                    value="{{ old('vat_number') }}">
                                                @error('vat_number')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.country') }}(IT)</label>
                                                <input class="form-control" type="text" id="country" name="country"
                                                    placeholder="{{ __('messages.country') }}IT" value="{{ old('country') }}">
                                                @error('country')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>



                                </div>


                                        <div class="form-group">
                                            <button class="btn-save w-100">
                                                {{ __('messages.s&u') }}
                                            </button>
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
          <h4 class="modal-title" ><b>Confirm Your Action</b></h4>
        </div>
        <div class="modal-body">


            <div class="box-body">
              <div class="form-group">
               <h6 class="confirm_message">Are You Sure You Want To Delete The Selected Item ?</h6>

              </div>
            <div class="modal-footer confirm_delete_btn">
             <button type="button" class="btn btn-default delete_ok">Yes I`m Sure ?</button> &nbsp;
              <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">No Cancel</button>

            </div>

        </div>
      </div>
    </div>
  </div>
</div>

{{-- end of confirm delete pop modal --}}

    <script>
        @if (Session::has('success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('success') }}");
        @endif
    </script>


    <script>
        // $(document).ready(function(){

        //     if ($("#form").length > 0) {
        //         $("#form").validate({
        //          rules: {
        //             name: {
        //                   required: true,
        //                },
        //             },
        //             messages: {
        //               name: {required: "Please enter name"},
        //             },
        //         });
        //     }
        //     });


        // paginate tooltip
        $(document).ready(function() {

            $('ul.pagination li:first-child').attr({
                'data-bs-toggle': 'tooltip',
                'data-bs-placement': "top",
                "title": "Previous"
            });
            $('ul.pagination li:last-child').attr({
                'data-bs-toggle': 'tooltip',
                'data-bs-placement': "top",
                "title": "Next"
            });



        });
        /*------------------------------------------
                --------------------------------------------
                Click to Edit Button
                --------------------------------------------
                --------------------------------------------*/
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).on('click', '#edit', function() {
                var id = $(this).attr("data-id");

                $.ajax({
                    type: "post",
                    url: "{{ route('patient_edit') }}",
                    data: {
                        'id': id
                    },
                    success: function(response) {
                        console.log(response.data);

                        $('input[name="patient_id"]').val(response.data.id);
                        $('input[name="description"]').val(response.data.company_name);
                        $('input[name="address"]').val(response.data.address_line_1);
                        $('input[name="postal_code"]').val(response.data.zip);
                        $('input[name="city"]').val(response.data.city);
                        $('input[name="province"]').val(response.data.state);
                        $('input[name="email_pec"]').val(response.data.email_pec);
                        $('input[name="es_code"]').val(response.data.recipient_code);
                        $('input[name="fiscal_code"]').val(response.data.fiscal_code);
                        $('input[name="vat_number"]').val(response.data.vat_number);
                        $('input[name="country"]').val(response.data.country);
                        // jQuery('select[name=gender]').val(response.data.gender);
                        // jQuery('.selectpicker').selectpicker('refresh');

                    }

                });
            });
        });

        //   Specialist delete
        $(document).on('click', '.patient_delete', function() {
            var id = $(this).val();

            $('#delete_confirm').modal('show');
            $('.delete_ok').click(function() {
                $('#delete_confirm').modal('hide');
                $.ajax({
                    type: "post",
                    url: "{{ route('patient_delete') }}",
                    data: {
                        'id': id
                    },
                    success: function(response) {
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

        #specialization {
            color: black;
        }
    </style>

@endsection
