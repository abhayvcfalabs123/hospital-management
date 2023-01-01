@extends('layout.master')
@section('content')
    <app-product _nghost-fca-c138="" class="ng-star-inserted">
        <app-confirmation-model _ngcontent-fca-c138="">
            <!---->
        </app-confirmation-model>
        <div _ngcontent-fca-c138="" class="dashaboard-inner">
            <div _ngcontent-fca-c138="" class="sec-product-and-services">
                <div _ngcontent-fca-c138="" class="gutter-product-services">
                    <div _ngcontent-fca-c138="" class="column-md-8">
                        <div _ngcontent-fca-c138="" class="sec-inner">
                            <div _ngcontent-fca-c138="" class="header-toolbar d-lg-flex align-items-center">
                                <div _ngcontent-fca-c138="" class="header-title">
                                    <h2 _ngcontent-fca-c138="" class="title01">{{__('messages.services_Prodotti_e_Servizi')}}</h2>
                                </div>
                                <div _ngcontent-fca-c138="" class="product-services-toolbar ml-auto">
                                    <ul _ngcontent-fca-c138="" class="d-flex align-items-center flex-wrap">
                                        <li _ngcontent-fca-c138=""><a _ngcontent-fca-c138=""
                                                href="/products/product-category-layout"
                                                routerlink="product-category-layout" type="button"
                                                class="btn-services btn-categories-management"><img _ngcontent-fca-c138=""
                                                    src="/assets/new-design/category product_files/ic-categories-management.svg"
                                                    alt="">Gestione categorie </a></li>
                                        <li _ngcontent-fca-c138=""><a _ngcontent-fca-c138="" href="javascript:void(0)"
                                                class="btn-services btn-excel"><img _ngcontent-fca-c138=""
                                                    src="/assets/new-design/category product_files/ic-excel-sm.svg"
                                                    alt="">Scarica XLS</a></li>
                                        <li _ngcontent-fca-c138=""><a _ngcontent-fca-c138="" href="javascript:void(0)"
                                                class="btn-services btn-pdf"><img _ngcontent-fca-c138=""
                                                    src="/assets/new-design/category product_files/ic-pdf-sm.svg"
                                                    alt="">Scarica PDF</a></li>
                                        <li _ngcontent-fca-c138=""><a _ngcontent-fca-c138="" href="javascript:void(0)"
                                                class="btn-services btn-create-page"><img _ngcontent-fca-c138=""
                                                    src="/assets/new-design/category product_files/ic-new-product.svg"
                                                    alt="">Nuovo Prodotto</a></li>
                                        <li _ngcontent-fca-c138="" class="ic-bar text-center"><a _ngcontent-fca-c138=""
                                                href="javascript:void(0)"><img _ngcontent-fca-c138=""
                                                    src="/assets/new-design/category product_files/ic-bar.svg"
                                                    alt=""></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div _ngcontent-fca-c138="" class="sec-filter-search">
                                <div _ngcontent-fca-c138="" class="d-md-flex align-items-center">
                                    <div _ngcontent-fca-c138="" class="filter-area"><a _ngcontent-fca-c138=""
                                            href="javascript:void(0)"><img _ngcontent-fca-c138=""
                                                src="/assets/new-design/category product_files/ic-filter-sm.svg"
                                                alt=""></a></div>
                                    <div _ngcontent-fca-c138="" class="search-area">
                                        <div _ngcontent-fca-c138="" class="form-group m-0">
                                            <div _ngcontent-fca-c138="" class="search-filed position-relative"><input
                                                    _ngcontent-fca-c138="" id="top-customer" name="top-customer"
                                                    type="text" autocomplete="off"
                                                    class="form-control ng-valid ng-dirty ng-touched"
                                                    placeholder="Cerca"><button _ngcontent-fca-c138=""
                                                    class="btn-search"><img _ngcontent-fca-c138=""
                                                        src="/assets/new-design/category product_files/ic-search.svg"
                                                        alt=""></button></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div _ngcontent-fca-c138="" class="product-services-table-wrapper">
                                <div _ngcontent-fca-c138="" class="table-responsive">
                                    <table _ngcontent-fca-c138=""
                                        class="table table-bordered table-hover table-product-services">
                                        <thead _ngcontent-fca-c138="">
                                            <tr _ngcontent-fca-c138="">
                                                <th _ngcontent-fca-c138="">{{__('messages.services_code')}}</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_Descrizione')}}</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_Categoria')}} &gt; {{__('messages.services_sub')}}. {{__('messages.services_cat')}}.</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_Media_vendita')}}</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_Media_acquisto')}}</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_U_m')}}</th>
                                                <th _ngcontent-fca-c138="">{{__('messages.services_Giacenza')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody _ngcontent-fca-c138="">
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_asaSASA')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">164,16</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 457,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_FV-Farmaco_per_uso_veterinario')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">23,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">18,74</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 145,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_Gajendra_verify_item')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 600,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_Jayendra_New_product_Sync_In_Italy_Site')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">800,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">789,33</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 916,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_PRODUCT_AV_TS')}}
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">10,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_PRODUCT_SP_TS')}}
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">33,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 36,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_tesrtfgff')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 13,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_Testing_movement_product')}} 2 22</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 800,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_TK_Ticket')}}
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_tryujgi_aggiornamento')}} 13:46 </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium"> &gt;{{__('messages.services_test_y')}}
                                                        <!---->
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">vgg {{__('messages.services_vgg')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_vino_aglianico')}}
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> -10,00
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_wqeqweq')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">600,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""></td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_wwe')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">56,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">54,13</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138=""> 123</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_related_to_mobile_delivery')}} </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_caratteristiche')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138="">0089</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary">{{__('messages.services_Devraj')}}</div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium"> {{__('messages.services_BOVINI')}} &gt;
                                                        {{__('messages.services_testonissimo')}}
                                                        <!---->
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_Kg')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138="">07.02.2022</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary"></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium"> 11 &gt; {{__('messages.services_MIA_SRL')}}
                                                        <!---->
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_Nr')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138="">07.02.2022</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary"></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium">
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">Nr</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138="">07.02.2022</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary"></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium"> 9 &gt; {{__('messages.services_LUXURY_PHARMA_SRL')}}
                                                        <!---->
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">{{__('messages.services_Nr')}}</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <tr _ngcontent-fca-c138="" class="ng-star-inserted">
                                                <td _ngcontent-fca-c138="">07.02.2022</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="lead-text-primary"></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138="" class="font-weight-medium"> 8 &gt; {{__('messages.services_Etru_Jewellery_Srl')}}
                                                        <!---->
                                                        <!---->
                                                    </div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"><span
                                                            _ngcontent-fca-c138="">€</span><span
                                                            _ngcontent-fca-c138="">0,00</span></div>
                                                </td>
                                                <td _ngcontent-fca-c138="">Nr</td>
                                                <td _ngcontent-fca-c138="">
                                                    <div _ngcontent-fca-c138=""
                                                        class="d-flex align-items-center justify-content-end"> 0,00 </div>
                                                </td>
                                            </tr>
                                            <!---->
                                        </tbody>
                                    </table>
                                </div>
                                <div _ngcontent-fca-c138="" class="pull-right">
                                    <ngb-pagination _ngcontent-fca-c138="" role="navigation">
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                        <ul class="pagination">
                                            <li class="page-item disabled ng-star-inserted"><a aria-label="First"
                                                    href="" class="page-link" tabindex="-1"
                                                    aria-disabled="true"><span aria-hidden="true"
                                                        class="ng-star-inserted">««</span>
                                                    <!---->
                                                </a></li>
                                            <!---->
                                            <li class="page-item disabled ng-star-inserted"><a aria-label="Previous"
                                                    href="" class="page-link" tabindex="-1"
                                                    aria-disabled="true"><span aria-hidden="true"
                                                        class="ng-star-inserted">«</span>
                                                    <!---->
                                                </a></li>
                                            <!---->
                                            <li class="page-item active ng-star-inserted" aria-current="page">
                                                <!----><a href="" class="page-link ng-star-inserted"> 1 <span
                                                        class="visually-hidden ng-star-inserted">(current)</span>
                                                    <!---->
                                                    <!---->
                                                </a>
                                                <!---->
                                            </li>
                                            <li class="page-item ng-star-inserted">
                                                <!----><a href="" class="page-link ng-star-inserted"> 2
                                                    <!---->
                                                    <!---->
                                                </a>
                                                <!---->
                                            </li>
                                            <li class="page-item ng-star-inserted">
                                                <!----><a href="" class="page-link ng-star-inserted"> 3
                                                    <!---->
                                                    <!---->
                                                </a>
                                                <!---->
                                            </li>
                                            <!---->
                                            <!---->
                                            <li class="page-item ng-star-inserted"><a aria-label="Next" href=""
                                                    class="page-link"><span aria-hidden="true"
                                                        class="ng-star-inserted">»</span>
                                                    <!---->
                                                </a></li>
                                            <!---->
                                            <li class="page-item ng-star-inserted"><a aria-label="Last" href=""
                                                    class="page-link"><span aria-hidden="true"
                                                        class="ng-star-inserted">»»</span>
                                                    <!---->
                                                </a></li>
                                            <!---->
                                        </ul>
                                    </ngb-pagination>
                                </div>
                            </div>
                        </div>
                    </div>
                    <app-product-edit _ngcontent-fca-c138="" _nghost-fca-c137="">
                        <div _ngcontent-fca-c137="" class="column-md-4">
                            <div _ngcontent-fca-c137="" class="card-product-services">
                                <div _ngcontent-fca-c137="" class="block-header d-flex">
                                    <h3 _ngcontent-fca-c137="" class="px-0">{{__('messages.services_Nuovo_prodotto_o_servizio')}}</h3>
                                    <div _ngcontent-fca-c137="" class="ml-auto sec-details"><a _ngcontent-fca-c137=""
                                            href="javascript:void(0)" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Dettagli"><img _ngcontent-fca-c137=""
                                                src="assets/new-design/category product_files/ic-details.svg"
                                                alt=""></a></div>
                                </div>
                                <div _ngcontent-fca-c137="" class="payment-tabs">
                                    <div _ngcontent-fca-c137="" class="services-widget">
                                        <ul _ngcontent-fca-c137="" id="tabs" role="tablist"
                                            class="nav nav-tabs services-list align-items-center flex-wrap justify-content-xl-between">
                                            <li _ngcontent-fca-c137="" class="nav-item tab-w50"><a _ngcontent-fca-c137=""
                                                    id="tab-A" href="#pane-A" data-toggle="tab" role="tab"
                                                    class="tab-text active"><img _ngcontent-fca-c137=""
                                                        src="assets/new-design/images/ic-entrance.svg" alt="">
                                                    Nuovo prodotto o servizio </a></li>
                                            <!---->
                                        </ul>
                                    </div>
                                    <div _ngcontent-fca-c137="" id="content-1" role="tablist" class="tab-content">
                                        <div _ngcontent-fca-c137="" id="pane-A" role="tabpanel"
                                            aria-labelledby="tab-A" class="card tab-pane fade show active"
                                            style="box-shadow: none!important;">
                                            <div _ngcontent-fca-c137="" role="tab" id="heading-A"
                                                class="card-header">
                                                <h5 _ngcontent-fca-c137="" class="mb-0"><a _ngcontent-fca-c137=""
                                                        data-toggle="collapse" href="#collapse-A" aria-expanded="true"
                                                        aria-controls="collapse-A"><img _ngcontent-fca-c137=""
                                                            src="assets/new-design/images/ic-entrance.svg" alt="">
                                                        Nuovo prodotto o servizio </a></h5>
                                            </div>
                                            <div _ngcontent-fca-c137="" id="collapse-A" data-parent="#content-1"
                                                role="tabpanel" aria-labelledby="heading-A" class="collapse">
                                                <app-product-edit-details _ngcontent-fca-c137="" _nghost-fca-c134="">
                                                    <div _ngcontent-fca-c134="" class="mt-3">
                                                        <form _ngcontent-fca-c134="" novalidate="" method="post"
                                                            class="form-single product_edit_dtl_frm ng-untouched ng-pristine ng-invalid">
                                                            <div _ngcontent-fca-c134="" class="row">
                                                                <div _ngcontent-fca-c134="" class="col-12 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <textarea _ngcontent-fca-c134="" id="textarea-input" name="textarea-input" rows="3" required=""
                                                                            class="form-control ng-untouched ng-pristine ng-invalid" placeholder="Descrizione..">        </textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134=""
                                                                class="row gutters-spacers two-col">
                                                                <div _ngcontent-fca-c134="" class="col-md-6 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box"><label
                                                                            _ngcontent-fca-c134="">{{__('messages.services_Categoria_prodotto')}} <img
                                                                                _ngcontent-fca-c134=""
                                                                                src="/assets/new-design/category product_files/ic-plus-sm.svg"
                                                                                alt="" class="link-cursor">
                                                                            <!---->
                                                                        </label>
                                                                        <div _ngcontent-fca-c134=""
                                                                            class="dropdown bootstrap-select select-custom common-select">
                                                                            <app-type-ahead-wo-search
                                                                                _ngcontent-fca-c134="" _nghost-fca-c93="">
                                                                                <div _ngcontent-fca-c93="" ngbdropdown=""
                                                                                    placement="bottom-start"
                                                                                    class="chosen-container chosen-container-single chosen-with-drop dropdown"
                                                                                    style="width: 100%;"><a
                                                                                        _ngcontent-fca-c93=""
                                                                                        href="javascript:void(0)"
                                                                                        ngbdropdowntoggle=""
                                                                                        class="dropdown-toggle chosen-single chosen-default"
                                                                                        aria-expanded="false"><span
                                                                                            _ngcontent-fca-c93=""
                                                                                            style="width: 92%;"> {{__('messages.services_Seleziona')}}
                                                                                        </span>
                                                                                        <div _ngcontent-fca-c93=""><b
                                                                                                _ngcontent-fca-c93=""></b>
                                                                                        </div><i _ngcontent-fca-c93=""
                                                                                            class="fa fa-angle-down"></i>
                                                                                    </a>
                                                                                    <!---->
                                                                                    <ul _ngcontent-fca-c93=""
                                                                                        ngbdropdownmenu=""
                                                                                        class="dropdown-menu text-left m-w-auto list-scroll ng-star-inserted"
                                                                                        style="min-width: 100%;">
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_p_test')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_New_cat')}} 12</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">13</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">11</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">9</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">8</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">7</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_prova')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_Devsd')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_dddd')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <!---->
                                                                                    </ul>
                                                                                </div>
                                                                            </app-type-ahead-wo-search>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div _ngcontent-fca-c134="" class="col-md-6 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box"><label
                                                                            _ngcontent-fca-c134="">{{__('messages.services_Sottocategoria')}}<img
                                                                                _ngcontent-fca-c134=""
                                                                                src="/assets/new-design/category product_files/ic-plus-sm.svg"
                                                                                alt="" class="link-cursor">
                                                                            <!---->
                                                                        </label>
                                                                        <div _ngcontent-fca-c134=""
                                                                            class="dropdown bootstrap-select select-custom common-select">
                                                                            <app-type-ahead-wo-search
                                                                                _ngcontent-fca-c134="" _nghost-fca-c93="">
                                                                                <div _ngcontent-fca-c93="" ngbdropdown=""
                                                                                    placement="bottom-start"
                                                                                    class="chosen-container chosen-container-single chosen-with-drop dropdown"
                                                                                    style="width: 100%;"><a
                                                                                        _ngcontent-fca-c93=""
                                                                                        href="javascript:void(0)"
                                                                                        ngbdropdowntoggle=""
                                                                                        class="dropdown-toggle chosen-single chosen-default"
                                                                                        aria-expanded="false"><span
                                                                                            _ngcontent-fca-c93=""
                                                                                            style="width: 92%;"> {{__('messages.services_Seleziona')}}
                                                                                        </span>
                                                                                        <div _ngcontent-fca-c93=""><b
                                                                                                _ngcontent-fca-c93=""></b>
                                                                                        </div><i _ngcontent-fca-c93=""
                                                                                            class="fa fa-angle-down"></i>
                                                                                    </a>
                                                                                    <!---->
                                                                                    <ul _ngcontent-fca-c93=""
                                                                                        ngbdropdownmenu=""
                                                                                        class="dropdown-menu text-left m-w-auto list-scroll ng-star-inserted"
                                                                                        style="min-width: 100%;">
                                                                                        <!---->
                                                                                    </ul>
                                                                                </div>
                                                                            </app-type-ahead-wo-search>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134=""
                                                                class="row gutters-spacers three-col"><label
                                                                    _ngcontent-fca-c134="" class="cust-label">{{__('messages.services_Tipologia_e_importi_acquisto_e_vendita')}}</label>
                                                                <div _ngcontent-fca-c134=""
                                                                    class="col-md-6 form-group select-box-lg">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <div _ngcontent-fca-c134=""
                                                                            class="dropdown bootstrap-select select-custom common-select">
                                                                            <app-type-ahead-wo-search
                                                                                _ngcontent-fca-c134="" _nghost-fca-c93="">
                                                                                <div _ngcontent-fca-c93="" ngbdropdown=""
                                                                                    placement="bottom-start"
                                                                                    class="chosen-container chosen-container-single chosen-with-drop dropdown"
                                                                                    style="width: 100%;"><a
                                                                                        _ngcontent-fca-c93=""
                                                                                        href="javascript:void(0)"
                                                                                        ngbdropdowntoggle=""
                                                                                        class="dropdown-toggle chosen-single chosen-default"
                                                                                        aria-expanded="false"><span
                                                                                            _ngcontent-fca-c93=""
                                                                                            style="width: 92%;">{{__('messages.services_Prodotto_con_magazzino')}} </span>
                                                                                        <div _ngcontent-fca-c93=""><b
                                                                                                _ngcontent-fca-c93=""></b>
                                                                                        </div><i _ngcontent-fca-c93=""
                                                                                            class="fa fa-angle-down"></i>
                                                                                    </a>
                                                                                    <ul _ngcontent-fca-c93=""
                                                                                        ngbdropdownmenu=""
                                                                                        class="dropdown-menu text-left m-w-auto list-scroll ng-star-inserted"
                                                                                        style="min-width: 100%;">
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_Prodotto_con_magazzino')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">{{__('messages.services_Prodotto')}}</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Servizio</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Prodotto/Servizio
                                                                                                Sanitario</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Prodotto
                                                                                                con Lotto</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Prodotto
                                                                                                con Scadenza</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Prodotto
                                                                                                con Lotto e Scadenza</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <!---->
                                                                                    </ul>
                                                                                    <!---->
                                                                                </div>
                                                                            </app-type-ahead-wo-search>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div _ngcontent-fca-c134="" class="col-md-3 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box"><input
                                                                            _ngcontent-fca-c134="" id="price"
                                                                            name="price" type="number" min="0"
                                                                            class="form-control ng-untouched ng-pristine ng-valid"
                                                                            placeholder="Importo">
                                                                        <!---->
                                                                    </div>
                                                                </div>
                                                                <div _ngcontent-fca-c134="" class="col-md-3 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box"><input
                                                                            _ngcontent-fca-c134="" id="buy_price"
                                                                            name="buy_price" type="number"
                                                                            min="0"
                                                                            class="form-control ng-untouched ng-pristine ng-valid"
                                                                            placeholder="Prezzo di vendita">
                                                                        <!---->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134=""
                                                                class="row gutters-spacers three-col"><label
                                                                    _ngcontent-fca-c134="" class="frm_label">Unità di
                                                                    misura, aliquota e codice</label>
                                                                <div _ngcontent-fca-c134=""
                                                                    class="col-md-6 form-group select-box-lg">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <div _ngcontent-fca-c134=""
                                                                            class="dropdown bootstrap-select select-custom common-select">
                                                                            <app-type-ahead-wo-search
                                                                                _ngcontent-fca-c134="" _nghost-fca-c93="">
                                                                                <div _ngcontent-fca-c93="" ngbdropdown=""
                                                                                    placement="bottom-start"
                                                                                    class="chosen-container chosen-container-single chosen-with-drop dropdown"
                                                                                    style="width: 100%;"><a
                                                                                        _ngcontent-fca-c93=""
                                                                                        href="javascript:void(0)"
                                                                                        ngbdropdowntoggle=""
                                                                                        class="dropdown-toggle chosen-single chosen-default"
                                                                                        aria-expanded="false"><span
                                                                                            _ngcontent-fca-c93=""
                                                                                            style="width: 92%;">
                                                                                            caratteristiche </span>
                                                                                        <div _ngcontent-fca-c93=""><b
                                                                                                _ngcontent-fca-c93=""></b>
                                                                                        </div><i _ngcontent-fca-c93=""
                                                                                            class="fa fa-angle-down"></i>
                                                                                    </a>
                                                                                    <ul _ngcontent-fca-c93=""
                                                                                        ngbdropdownmenu=""
                                                                                        class="dropdown-menu text-left m-w-auto list-scroll ng-star-inserted"
                                                                                        style="min-width: 100%;">
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">caratteristiche</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Testing
                                                                                                45</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">condizione</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Test
                                                                                                From API</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">tipologia
                                                                                                vino</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Kg</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Mq</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Mt</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Nr</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Ore</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Pz</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Rt</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Lt</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Mc</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Qle</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Tn</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Ct</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Mtxcm</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Nr</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <!---->
                                                                                    </ul>
                                                                                    <!---->
                                                                                </div>
                                                                            </app-type-ahead-wo-search>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div _ngcontent-fca-c134=""
                                                                    class="col-md-3 form-group custom-vat">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <div _ngcontent-fca-c134=""
                                                                            class="dropdown bootstrap-select select-custom common-select vat-class-custom">
                                                                            <app-type-ahead-wo-search
                                                                                _ngcontent-fca-c134=""
                                                                                _nghost-fca-c93="">
                                                                                <div _ngcontent-fca-c93=""
                                                                                    ngbdropdown=""
                                                                                    placement="bottom-start"
                                                                                    class="chosen-container chosen-container-single chosen-with-drop dropdown"
                                                                                    style="width: 100%;"><a
                                                                                        _ngcontent-fca-c93=""
                                                                                        href="javascript:void(0)"
                                                                                        ngbdropdowntoggle=""
                                                                                        class="dropdown-toggle chosen-single chosen-default"
                                                                                        aria-expanded="false"><span
                                                                                            _ngcontent-fca-c93=""
                                                                                            style="width: 92%;"> 22%
                                                                                        </span>
                                                                                        <div _ngcontent-fca-c93=""><b
                                                                                                _ngcontent-fca-c93=""></b>
                                                                                        </div><i _ngcontent-fca-c93=""
                                                                                            class="fa fa-angle-down"></i>
                                                                                    </a>
                                                                                    <ul _ngcontent-fca-c93=""
                                                                                        ngbdropdownmenu=""
                                                                                        class="dropdown-menu text-left m-w-auto list-scroll ng-star-inserted"
                                                                                        style="min-width: 100%;">
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">22%</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Escluse
                                                                                                ex art. 15 (N1)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Esenti
                                                                                                (N4)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Regime
                                                                                                del margine / IVA non
                                                                                                esposta in fattura (N5)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">IVA
                                                                                                assolta in altro stato UE
                                                                                                (N7)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">10
                                                                                                %</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">4
                                                                                                %</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">5
                                                                                                %</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">ESENTE
                                                                                                IVA</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">NUOVA
                                                                                                ALIQUOTA</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                soggette (N2.2)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                soggette (N2.1)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - esportazioni
                                                                                                (N3.1)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - cessioni
                                                                                                intracomunitarie (N3.2)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - cessioni verso
                                                                                                San Marino (N3.3)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - operazioni
                                                                                                assimilate alle cessioni
                                                                                                all’esportazione (N3.4)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - a seguito di
                                                                                                dichiarazioni d’intento
                                                                                                (N3.5)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Non
                                                                                                imponibili - altre
                                                                                                operazioni che non
                                                                                                concorrono alla formazione
                                                                                                del plafond (N3.6)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - cessione di
                                                                                                rottami e altri materiali di
                                                                                                recupero</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - cessione di oro
                                                                                                e argento puro (N6.2)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - subappalto nel
                                                                                                settore edile (N6.3)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - cessione di
                                                                                                fabbricati (N6.4)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - cessione di
                                                                                                telefoni cellulari
                                                                                                (N6.5)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - cessione di
                                                                                                prodotti elettronici
                                                                                                (N6.6)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - prestazioni
                                                                                                comparto edile e settori
                                                                                                connessi (N6.7)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - operazioni
                                                                                                settore energetico
                                                                                                (N6.8)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">Inversione
                                                                                                contabile - altri casi
                                                                                                (N6.9)</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">IVA
                                                                                                NO RIT</a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <li _ngcontent-fca-c93=""
                                                                                            class="ng-star-inserted"><a
                                                                                                _ngcontent-fca-c93=""
                                                                                                href="javascript:void(0)"
                                                                                                class="ng-star-inserted">New
                                                                                            </a>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </li>
                                                                                        <!---->
                                                                                        <!---->
                                                                                    </ul>
                                                                                    <!---->
                                                                                </div>
                                                                            </app-type-ahead-wo-search>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div _ngcontent-fca-c134="" class="col-md-3 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box"><input
                                                                            _ngcontent-fca-c134="" id="pCode"
                                                                            name="pCode" type="text"
                                                                            autocomplete="off"
                                                                            class="form-control ng-untouched ng-pristine ng-valid"
                                                                            placeholder="Codice">
                                                                        <!---->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134="" class="row">
                                                                <div _ngcontent-fca-c134="" class="col-12 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <textarea _ngcontent-fca-c134="" id="notes" name="notes" rows="3"
                                                                            class="form-control ng-untouched ng-pristine ng-valid" placeholder="Note"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134="" class="row">
                                                                <div _ngcontent-fca-c134="" class="col-12 form-group">
                                                                    <div _ngcontent-fca-c134="" class="filed-box">
                                                                        <tag-input _ngcontent-fca-c134=""
                                                                            name="product_hashtag" theme="custom-theme"
                                                                            _nghost-fca-c130=""
                                                                            class="ng-tns-c130-1 ng-star-inserted ng-untouched ng-pristine ng-valid"
                                                                            tabindex="">
                                                                            <div _ngcontent-fca-c130=""
                                                                                class="ng2-tag-input ng-tns-c130-1 custom-theme"
                                                                                tabindex="-1">
                                                                                <div _ngcontent-fca-c130=""
                                                                                    class="ng2-tags-container ng-tns-c130-1">
                                                                                    <!---->
                                                                                    <tag-input-form _ngcontent-fca-c130=""
                                                                                        class="ng-tns-c130-1"
                                                                                        _nghost-fca-c125="">
                                                                                        <form _ngcontent-fca-c125=""
                                                                                            novalidate=""
                                                                                            class="ng-untouched ng-pristine ng-valid">
                                                                                            <input _ngcontent-fca-c125=""
                                                                                                type="text"
                                                                                                autocomplete="off"
                                                                                                minlength="1"
                                                                                                formcontrolname="item"
                                                                                                class="ng2-tag-input__text-input ng-untouched ng-pristine ng-valid"
                                                                                                tabindex=""
                                                                                                placeholder="Hashtag.."
                                                                                                aria-label="Hashtag..">
                                                                                        </form>
                                                                                    </tag-input-form>
                                                                                </div>
                                                                                <!---->
                                                                            </div>
                                                                            <!---->
                                                                        </tag-input>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div _ngcontent-fca-c134="" class="form-group"><button
                                                                    _ngcontent-fca-c134="" type="submit"
                                                                    class="btn-save w-100 ng-star-inserted"> Aggiorna
                                                                    prodotto </button>
                                                                <!---->
                                                                <!----> &nbsp;
                                                                <!---->
                                                            </div>
                                                        </form>
                                                    </div>
                                                </app-product-edit-details>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </app-product-edit>
                </div>
            </div>
        </div>
    </app-product>
@endsection
