{{-- add customer model --}}
        <div class="modal fade document_edit_modal" id="addCustomerModal"  role="dialog" aria-labelledby="addCustomerModal"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" >
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('messages.add_customer') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div >
                            <div class="card-product-services">
                                <div class="block-header d-flex">
                                    <h3 class="px-0">{{ __('messages.customer') }}</h3>
                                    <div class="ml-auto sec-details">

                                    </div>
                                </div>
                                <form id="form">
                                @csrf
                                <div class="form-single">
                                    <div class="row">


                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_last_name') }}</label>
                                                <input class="form-control" type="text" id="last_name"
                                                    name="last_name" placeholder="{{ __('messages.customer_last_name') }}"
                                                    value="{{ old('last_name') }}">

                                            </div>
                                        </div>

                                        
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                {{-- <input type="hidden" name="patient_id" id="patient_id" value=""> --}}
                                                <label>{{ __('messages.customer_first_name') }}</label>
                                                <input class="form-control" name="first_name" id="first_name"
                                                    value="{{ old('first_name') }}" placeholder="{{ __('messages.customer_first_name') }}">

                                                    <div class="alert alert-danger mt-1 mb-1" style="display: none;"></div>

                                            </div>
                                        </div>
                                     
                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_date_of_birth') }}</label>
                                                <input type="date" class="form-control disableInput" name="date_of_birth" id="date_of_birth"
                                                    value="{{ old('date_of_birth') }}" placeholder="{{ __('messages.customer_date_of_birth') }}">

                                                    <div class="alert alert-danger mt-1 mb-1" style="display: none;"></div>

                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.customer_place_of_birth') }}</label>
                                                <input class="form-control" type="text" id="place_of_birth"
                                                    name="place_of_birth" placeholder="{{ __('messages.customer_place_of_birth') }}"
                                                    value="{{ old('place_of_birth') }}">

                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                {{-- <input type="hidden" name="patient_id" id="patient_id" value=""> --}}
                                                <label>{{ __('messages.customer_province_of_birth') }}</label>
                                                <input class="form-control" name="province_of_birth" id="province_of_birth"
                                                    value="{{ old('province_of_birth') }}" placeholder="{{ __('messages.customer_province_of_birth') }}">

                                                    <div class="alert alert-danger mt-1 mb-1" style="display: none;"></div>

                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.gender') }}</label>
                                                <select class="selectpicker select-custom common-select" id="gender" name="gender"
                                                    title="{{ __('messages.gender') }}">
                                                    <option value="male" {{ old('gender') == "male" ? 'selected' : '' }}>{{ __('messages.male') }}</option>
                                                    <option value="female" {{ old('gender') == "female" ? 'selected' : '' }}>{{ __('messages.female') }}</option>
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.address') }}</label>
                                                <input class="form-control" name="address" id="address"
                                                    value="{{ old('address') }}" placeholder="{{ __('messages.address') }}">

                                            </div>
                                        </div>

                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.postal_code') }}</label>
                                                <input class="form-control" type="text" id="postal_code"
                                                    name="postal_code" placeholder="{{ __('messages.postal_code') }}"
                                                    maxlength="5" pattern="\d{5}"
                                                    value="{{ old('postal_code') }}">

                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-4 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.city') }}</label>
                                                <input class="form-control" type="text" id="city" name="city"
                                                    placeholder="{{ __('messages.city') }}" value="{{ old('city') }}">

                                            </div>
                                        </div>

                                        <div class="col-md-4 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.province') }}</label>
                                                <input class="form-control" type="text" id="province"
                                                    name="province" placeholder="{{ __('messages.province') }}"
                                                    maxlength="2" pattern="[A-Z]{2}"
                                                    value="{{ old('province') }}">

                                            </div>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.country') }}(IT)</label>
                                                <input class="form-control" value="IT" type="text" id="country" name="country"
                                                    maxlength="2" pattern="[A-Z]{2}"
                                                    placeholder="{{ __('messages.country') }}IT" value="{{ old('country') }}">
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.pec_Email') }}</label>
                                                <input class="form-control" type="email" id="email_pec"
                                                    name="email_pec" value="{{ old('email_pec') }}" placeholder="{{ __('messages.pec_Email') }}">

                                            </div>
                                        </div>

                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.pateint_phone_number') }}</label>
                                                <input class="form-control" name="phone1" id="phone1"
                                                    value="{{ old('phone1') }}" placeholder="{{ __('messages.pateint_phone_number') }}">

                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.fiscal_Code') }}</label>

                                                <div style="display:flex;">
                                                <input class="form-control" name="fiscal_code" style="width: 90%;" id="fiscal_code"
                                                    placeholder="{{ __('messages.fiscal_Code') }}" value="{{ old('fiscal_code') }}">

                                                    <span class="icon" id="createFiscalCode" style="margin-left: 10px;
    margin-top: 6px;
    cursor: pointer;"><img src="/admin/images/create-fiscale.svg" alt="icon"></span>
                                                </div>
                                              
                                            </div>
                                        </div>
                                        

                                        <!-- <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.vat_Number') }}</label>
                                                <input class="form-control" type="text" id="vat_number"
                                                    name="vat_number" placeholder="{{ __('messages.vat_Number') }}"
                                                    value="{{ old('vat_number') }}">

                                            </div>
                                        </div> -->

                                    </div>




                                            <div class="form-group">
                                                <button type="submit" id="saveCustBtn" class="btn-save w-100">
                                                    {{ __('messages.s&u') }}
                                                </button>
                                            </div>



                            </form>
                            </div>
                        </div>


                    </div>
                    {{-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                    </div> --}}
                </div>
            </div>
        </div>
        {{-- end add customer model --}}
