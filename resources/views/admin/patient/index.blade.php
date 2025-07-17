@extends('layout.master')
<link rel="stylesheet" href={{asset("admin/css/delete-confirm-popup.css") }}>

<style>
    body{
        overflow-x: hidden;
    }
</style>

@section('title')
{{ __('messages.patient_information') }} |  {{__('messages.title')}}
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
                                    <li >
                                        <a  href="/admin/patient_export" class="btn-services  btn-item btn-excel">
                                            <span >
                                                <img width="15"  src="images/icon-excel.svg" alt="">{{ __('messages.patient_page_export') }}
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                         <a href="" class="btn-services btn-create-page">
                                            <img src="images/ic-new-product.svg" alt="">{{ __('messages.add_patient') }}
                                        </a>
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
                                                    <img src="images/ic-search.svg" data-toggle="tooltip" data-placement="top" title="{{ __('messages.patient_search') }}" alt="">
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
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.surname') }}</div>
                                            </th> 

                                            
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.name') }}</div>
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
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.fiscal_Code') }}</div>
                                            </th>
                                            
                                            {{-- <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.vat_number') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.country') }}</div>
                                            </th> --}}
                                            <th class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.action') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    @if (count($patient) > 0)
                                        <tbody>
                                            @foreach ($patient as $patients)

                                                <tr class="edit" data-id={{ $patients->id }} style="cursor: pointer;">

                                                       <td >
                                                            <!-- <a href="{{route('patient_payment',[1,$patients->id,date('m'),date('Y')])}}"> -->
                                                            <div class="d-flex align-items-center justify-content-center">
                                                               <a href="/admin/customer_detail/{{$patients->id}}">{{ $patients->last_name }}</a> 
                                                            </div>
                                                            <!-- </a> -->
                                                        </td>


                                                        <td >
                                                            <!-- <a href="{{route('patient_payment',[1,$patients->id,date('m'),date('Y')])}}"> -->
                                                            <div class="d-flex align-items-center justify-content-center">
                                                            <a href="/admin/customer_detail/{{$patients->id}}"> {{ $patients->first_name }} </a> </div>
                                                            <!-- </a> -->
                                                        </td>

                                                     

                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->address_line_1 }}</div>
                                                    </td>
                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->zip }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->city }}</div>
                                                    </td>
                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->state }}</div>
                                                    </td>


                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->fiscal_code }}</div>
                                                    </td>
                                                    {{-- <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->vat_number }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->country }}</div>
                                                    </td> --}}
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <button type="button" class="btn btn-default patient_delete"
                                                                value={{ $patients->id }} data-id={{ $patients->id }}><i
                                                                    class="fa fa-trash-o" style="color: red"
                                                                    data-toggle="tooltip" data-placement="top" title="{{ __('messages.patient_delete') }}"></i></button></div>

                                                    </td>
                                                </tr>

                                            @endforeach
                                        </tbody>
                                    @else
                                    <tbody>
                                        <tr>
                                            <td colspan="12">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <p style="margin-top:0.5rem !important; margin-bottom:0.5rem !important">{{ __('messages.No_records_found') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    @endif

                                </table>
                                {!! $patient->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
                        </div>

                    </div>
                </div>
                <div class="column-md-4" style="max-height:700px !important">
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
                                {{-- <div class="row">
                                    <div class="col-12 form-group">
                                        <div class="filed-box">
                                            <input type="hidden" name="patient_id" id="patient_id" value="">
                                            <label>{{ __('messages.description') }}</label>
                                            <input class="form-control" name="description" id="description"
                                                value="{{ old('description') }}" placeholder="{{ __('messages.description') }}" >
                                            @error('description')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div> --}}
								<div class="row">
                                    <div class="col-12 form-group">
                                        <div class="filed-box">
                                            <input type="hidden" name="patient_id" id="patient_id" value="">
                                            <label>{{ __('messages.name') }}</label>
                                            <input class="form-control" name="name" id="name"
                                                value="{{ old('name') }}" placeholder="{{ __('messages.name') }}" >
                                            @error('name')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

								<div class="row">
                                    <div class="col-12 form-group">
                                        <div class="filed-box">
                                            <input type="hidden" name="patient_id" id="patient_id" value="">
                                            <label>{{ __('messages.surname') }}</label>
                                            <input class="form-control" name="surname" id="surname"
                                                value="{{ old('surname') }}" placeholder="{{ __('messages.surname') }}" >
                                            @error('surname')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row gutters-spacers two-col">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_page_date_of_birth') }}</label>
                                                <input type="date" class="form-control disableInput" name="date_of_birth" id="date_of_birth" value="" placeholder="{{ __('messages.customer_page_date_of_birth_place_holder') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_page_place_of_birth') }}</label>
                                                <input class="form-control" type="text" id="place_of_birth" name="place_of_birth" placeholder="{{ __('messages.customer_page_place_of_birth_place_holder') }}" value="">

                                            </div>
                                        </div>
                                    </div>
                              

                                    <div class="row gutters-spacers two-col">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                
                                                <label>{{ __('messages.customer_page_province_of_birth') }}</label>
                                                <input class="form-control" name="province_of_birth" id="province_of_birth" value="" placeholder="{{ __('messages.customer_page_province_of_birth_place_holder') }}">

                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_page_gender') }}</label>
                                                <div class="dropdown bootstrap-select select-custom common-select">
                                                    <select class="selectpicker select-custom common-select" id="gender" name="gender" title="Genere">
                                                    <option selected value="male">{{ __('messages.customer_page_gender_male') }}</option>
                                                    <option value="female">{{ __('messages.customer_page_gender_fe_male') }}</option>
                                                </select>
                                            </div>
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
                                    <div class="col-md-4 form-group">
                                        <div class="filed-box">
                                            <label>{{ __('messages.postal_code') }}</label>
                                            <input class="form-control" type="number" id="postal_code"
                                                name="postal_code"  placeholder="{{ __('messages.postal_code') }}"
                                                maxlength="5" pattern="\d{5}"
                                                value="{{ old('postal_code') }}">
                                            @error('postal_code')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <div class="filed-box">
                                            <label>{{ __('messages.city') }}</label>
                                            <input class="form-control" type="text" id="city" name="city"
                                                placeholder="{{ __('messages.city') }}" value="{{ old('city') }}">
                                            @error('city')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                        <div class="col-md-4 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.province') }}</label>
                                                <input class="form-control" type="text" id="province"
                                                    name="province" placeholder="{{ __('messages.province') }}"
                                                    maxlength="2" pattern="[A-Z]{2}"
                                                    value="{{ old('province') }}">
                                                @error('province')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row gutters-spacers two-col">
                                        <div class="col-12 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.pateint_phone_number') }}</label>
                                                <input type="number" class="form-control" name="phone1" id="phone1"
                                                    value="{{ old('phone1') }}" placeholder="{{ __('messages.pateint_phone_number') }}">
                                                @error('phone1')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12 form-group">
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
                                    <div class="row gutters-spacers two-col">
                                    <div class="col-6 form-group">
                                        <div class="filed-box">

                                            <label>{{ __('messages.fiscal_Code') }}</label>
                                            <input class="form-control" name="fiscal_code" id="fiscal_code"
                                                placeholder="{{ __('messages.fiscal_Code') }}" value="{{ old('fiscal_code') }}">
                                            @error('fiscal_code')
                                                <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                        <!-- <div class="col-md-4 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.vat_Number') }}</label>
                                                <input class="form-control" type="text" id="vat_number"
                                                    name="vat_number" placeholder="{{ __('messages.vat_Number') }}"
                                                    value="{{ old('vat_number') }}">
                                                @error('vat_number')
                                                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div> -->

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

 <div id="delete_confirm" style="display:none !important;" role="dialog" tabindex="-1" aria-modal="true" class="alert-modal app-session-modal-window confirmatin-modal custom-modal custom-modal-button d-block fade center-modal dlt_popup">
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
        $(document).ready(function(){
                $("#form").validate({
                 rules: {
                    description: {
                          required: true,
                       },
                    postal_code:{
                        required: true,
                    }

                    },
                    messages: {
                        description:{
                        required: "{{__('messages.patient_validation_description')}}",
                        },
                        postal_code:{
                        required: "{{__('messages.patient_validation_postal_code')}}",
                        }
                    },
                });

            });


        // paginate tooltip
        // $(document).ready(function() {

        //     $('ul.pagination li:first-child').attr({
        //         'data-bs-toggle': 'tooltip',
        //         'data-bs-placement': "top",
        //         "title": "Previous"
        //     });
        //     $('ul.pagination li:last-child').attr({
        //         'data-bs-toggle': 'tooltip',
        //         'data-bs-placement': "top",
        //         "title": "Next"
        //     });



        // });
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


            $(document).on('click', '.edit', function() {
             
                $('#description-error').css("display","none");
                $('#postal_code-error').css("display","none");
                var id = $(this).attr("data-id");

                // $("tr").click(function(){
                   $(this).addClass("selected").siblings().removeClass("selected");
                // })

                $.ajax({
                    type: "post",
                    url: "{{ route('patient_edit') }}",
                    data: {
                        'id': id
                    },
                    success: function(response) {
                        console.log(response.data);

                        $('input[name="patient_id"]').val(response.data.id);
                        $('input[name="name"]').val(response.data.first_name);
                        $('input[name="surname"]').val(response.data.last_name);
                        $('input[name="description"]').val(response.data.company_name);
                        $('input[name="address"]').val(response.data.address_line_1);
                        $('input[name="postal_code"]').val(response.data.zip);
                        $('input[name="city"]').val(response.data.city);
                        $('input[name="province"]').val(response.data.state);
                        $('input[name="email_pec"]').val(response.data.email_pec);
                        $('input[name="phone1"]').val(response.data.phone1);
                        $('input[name="fiscal_code"]').val(response.data.fiscal_code);
                        $('input[name="vat_number"]').val(response.data.vat_number);
                        $('input[name="country"]').val(response.data.country);


                        $('input[name="date_of_birth"]').val(response.data.date_of_birth);
                        $('input[name="place_of_birth"]').val(response.data.place_of_birth);
                        $('input[name="province_of_birth"]').val(response.data.province_of_birth);
                        $('#gender').val(response.data.gender).change();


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
            $('#delete_confirm').removeClass('hide');
            $('.no_cancel').click(function(){
                $('#delete_confirm').modal('hide');
                $('#delete_confirm').addClass('hide');
                window.location.reload();

            })
            // $('#delete_confirm').modal('show');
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
