{{-- add customer model --}}
        <div class="modal fade document_edit_modal" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="addCustomerModal"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" >
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Customer</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div >
                            <div class="card-product-services">
                                <div class="block-header d-flex">
                                    <h3 class="px-0">Patient</h3>
                                    <div class="ml-auto sec-details">

                                    </div>
                                </div>
                                <form id="form">
                                @csrf
                                <div class="form-single">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <div class="filed-box">
                                                {{-- <input type="hidden" name="patient_id" id="patient_id" value=""> --}}
                                                <label>{{ __('messages.description') }}</label>
                                                <input class="form-control" name="description" id="description"
                                                    value="{{ old('description') }}" placeholder="{{ __('messages.description') }}">

                                                    <div class="alert alert-danger mt-1 mb-1" style="display: none;"></div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.address') }}</label>
                                                <input class="form-control" name="address" id="address"
                                                    value="{{ old('address') }}" placeholder="{{ __('messages.address') }}">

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

                                            </div>
                                        </div>

                                        <div class="col-md-6 form-group">
                                            <div class="filed-box">
                                                <label>{{ __('messages.city') }}</label>
                                                <input class="form-control" type="text" id="city" name="city"
                                                    placeholder="{{ __('messages.city') }}" value="{{ old('city') }}">

                                            </div>
                                        </div>
                                        <div class="row gutters-spacers two-col">
                                            <div class="col-md-6 form-group">
                                                <div class="filed-box">
                                                    <label>{{ __('messages.province') }}</label>
                                                    <input class="form-control" type="text" id="province"
                                                        name="province" placeholder="{{ __('messages.province') }}"
                                                        value="{{ old('province') }}">

                                                </div>
                                            </div>

                                            <div class="col-md-6 form-group">
                                                <div class="filed-box">
                                                    <label>{{ __('messages.pec_Email') }}</label>
                                                    <input class="form-control" type="email" id="email_pec"
                                                        name="email_pec" value="{{ old('email_pec') }}" placeholder="{{ __('messages.pec_Email') }}">

                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-12 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.esc_ei') }}</label>
                                                <input class="form-control" name="es_code" id="es_code"
                                                    value="{{ old('es_code') }}" placeholder="{{ __('messages.esc_ei') }}">

                                            </div>
                                        </div>

                                        <div class="col-12 form-group">
                                            <div class="filed-box">

                                                <label>{{ __('messages.fiscal_Code') }}</label>
                                                <input class="form-control" name="fiscal_code" id="fiscal_code"
                                                    placeholder="{{ __('messages.fiscal_Code') }}" value="{{ old('fiscal_code') }}">

                                            </div>
                                        </div>

                                        <div class="row gutters-spacers two-col">
                                            <div class="col-md-6 form-group">
                                                <div class="filed-box">
                                                    <label>{{ __('messages.vat_Number') }}</label>
                                                    <input class="form-control" type="text" id="vat_number"
                                                        name="vat_number" placeholder="{{ __('messages.vat_number') }}"
                                                        value="{{ old('vat_number') }}">

                                                </div>
                                            </div>

                                            <div class="col-md-6 form-group">
                                                <div class="filed-box">
                                                    <label>{{ __('messages.country') }}(IT)</label>
                                                    <input class="form-control" type="text" id="country" name="country"
                                                        placeholder="{{ __('messages.country') }}IT" value="{{ old('country') }}">
                                                          </div>
                                            </div>

                                        </div>



                                    </div>
                                    {{-- <div class="modal-footer">
                                        <button type="button" class="btn btn-primary">Save changes</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                      </div> --}}

                                            <div class="form-group">
                                                <button type="submit" id="saveBtn" class="btn-save w-100">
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