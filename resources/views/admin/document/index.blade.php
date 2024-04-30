@extends("layout.master")
<link rel="stylesheet" href={{asset("admin/css/delete-confirm-popup.css") }}>
<style>
   .invoices-no-gutter .column-9 {
    width: calc(100% - 410px);
    flex: 0 0 auto;
}
</style>

 @section("title") {{__('messages.document_title_Patient')}} | {{__('messages.title')}} @endsection @section("content")
<div class="dashaboard-inner">
   <div class="sec-invoices-documents">
      <div class="header-toolbar d-lg-flex align-items-center">
         <div class="header-title">
            <h2 class="title01">{{ __('messages.document_title') }}</h2>
         </div>
         <div class="toolbar-button-group ml-auto">
            <div class="d-flex align-items-center">
               <div class="d-flex align-items-center flex-wrap invoices-button-list">
                  <div class="invoices-button-item custom_pointer">
                     <a class="btn-item btn-create-page" href="{{route('document-create', [$companyData->last_type_of_document_loaded_id])}}">
                     <span>
                     <img src="/admin/images/iocn-add.svg" alt="">{{ __('messages.document_new_document') }}</span>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="invoices-no-gutter">
         <div class="column-9">
            <div class="card-invoices">
               <div class="invoices-header-toolbar invoice_header_toolbar">
                  <div class="d-lg-flex align-items-center">
                     <div class="col-sm-4 custom_dropdown_document" style="padding-left:0px">
                        <div class="custom_drop">
                           <select class="form-control" name="documentType" id="documentTypeId">
                              @foreach($documentTypes as $doc)
                              <option value="{{$doc->id}}" <?Php if($doc->id ==
                                 $companyData->last_type_of_document_loaded_id){echo 'selected';} ?> >{{$doc->name}}
                              </option>
                              @endforeach
                           </select>
                        </div>
                     </div>
                     <div class="invoices-header-list ml-auto">
                        <!-- <div class="d-flex align-items-center">
                           <div class="invoices-hd-item">
                               <a class="btn-single btn-go-out custom_pointer">
                           <img src="/admin/images/ic-go-out.svg" alt=""> Entrate </a>
                           </div>
                           <div class="invoices-hd-item">
                           <a class="btn-single btn-come-in custom_pointer">
                                   <img src="/admin/images/ic-come-in.svg" alt=""> Uscite </a>
                           </div>
                           <div class="invoices-hd-item">
                               <a class="btn-single btn-excel-sm custom_pointer">
                                   <img src="/admin/images/excel-xm.svg" alt=""> Scarica XLS </a>
                           </div>
                           <div class="invoices-hd-item">
                           <a class="btn-single btn-pdf-xm custom_pointer">
                           <img src="/admin/images/pdf-xm.svg" alt=""> Scarica PDF </a>
                           </div>
                           </div> -->
                     </div>
                  </div>
               </div>
               <div class="section-payments-monthgrid sec-monthgrid-invoices" style="margin-bottom:15px;">
                  <div class="payments-header custom_monthbar_document">
                     <div>
                        <ul class="d-flex">
                           @foreach($monthTotal as $m)

                           <li onClick="window.location.href =  `{{route('document', [Request::segment(3), $m['m'], Request::segment(5), 1])}}` " class="columnheader <?php   if (Request::segment(4) == $m['m'])
      echo 'active'; ?>">
                              <a  style="padding-bottom: 25px" href="{{route('document', [Request::segment(3), $m['m'], Request::segment(5), 1])}}"
                                 class="text-pag div">
                              {{$m['m'] == 1 ? __('messages.document_month_jan') : ''}}
                              {{$m['m'] == 2 ? __('messages.document_month_feb') : ''}}
                              {{$m['m'] == 3 ? __('messages.document_month_march') : ''}}
                              {{$m['m'] == 4 ? __('messages.document_month_april') : ''}}
                              {{$m['m'] == 5 ? __('messages.document_month_may') : ''}}
                              {{$m['m'] == 6 ? __('messages.document_month_june') : ''}}
                              {{$m['m'] == 7 ? __('messages.document_month_july') : ''}}
                              {{$m['m'] == 8 ? __('messages.document_month_aug') : ''}}
                              {{$m['m'] == 9 ? __('messages.document_month_sep') : ''}}
                              {{$m['m'] == 10 ? __('messages.document_month_oct') : ''}}
                              {{$m['m'] == 11 ? __('messages.document_month_nov') : ''}}
                              {{$m['m'] == 12 ? __('messages.document_month_dec') : ''}}
                              </a>
                              <div class="w-100 div">
                                 @if(!($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                 <div  class="blank-border">
                                    <img  src="/admin/images/das-line.svg" alt="">
                                 </div>
                                 @endif
                                 @if(($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                 <div class="btn-two-color progress div">
                                    <div role="progressbar" placement="top" data-toggle="tooltip" title="{{number_format($m['total_paid'], 2)}} {{__('messages.document_month_paid')}}" aria-valuemin="0"
                                       aria-valuemax="100" class="green-border progress-bar" style="width: {{$m['total_paid_per']}}%;">
                                    </div>
                                    <div role="progressbar" data-toggle="tooltip" title="{{number_format($m['total_to_paid'], 2)}} {{__('messages.document_month_to_paid')}}" placement="top" tooltipclass="Tooltip-info" aria-valuemin="0"
                                       aria-valuemax="100" class="red-border progress-bar" style="width: {{$m['total_to_paid_per']}}%;"></div>
                                 </div>
                                 @endif
                              </div>
                           </li>
                           @endforeach
                           <li class="columnyear">
                              <span class="text-pag">{{ __('messages.document_ANNO') }}</span>
                              <select id="yearId">
                                 <option <?php if (Request::segment(5) == 2028)
   echo 'selected'; ?> value="2028">2028</option>
                                 <option <?php if (Request::segment(5) == 2027)
   echo 'selected'; ?> value="2027">2027</option>
                                 <option <?php if (Request::segment(5) == 2026)
   echo 'selected'; ?> value="2026">2026</option>
                                 <option <?php if (Request::segment(5) == 2025)
   echo 'selected'; ?> value="2025">2025</option>
                                 <option <?php if (Request::segment(5) == 2024)
   echo 'selected'; ?> value="2024">2024</option>
                                 <option <?php if (Request::segment(5) == 2023)
   echo 'selected'; ?> value="2023">2023</option>
                                 <option <?php if (Request::segment(5) == 2022)
   echo 'selected'; ?> value="2022">2022</option>
                              </select>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="documents-table-wrapper">
                  <div class="table-responsive">
                     <table id="tab1" class="table table-bordered table-hover table-documents">
                        <thead>
                           <tr>
                              <th>{{__('messages.document_table_Numero')}}</th>
                              <th>{{__('messages.document_table_Data')}}</th>
                              <th>{{__('messages.document_table_Soggetto')}}</th>
                              <th>{{__('messages.document_table_Totale')}}</th>
                              <th>{{__('messages.document_Da_pagare')}}</th>
                              <th>{{__('messages.document_table_Stato')}}</th>
                              <!-- <th>{{__('messages.document_table_SDI')}}</th> -->
                           </tr>
                        </thead>
                        <tbody>
                           <?php $index = 0; ?>
                           @foreach($documentsData as $d)

                           <tr class="{{$index == 0 ? 'selected' : ''}} div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                              <td> {{$d->document_number}} / {{$d->document_suffix}}</td>
                              <td>{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                              <td>
                                 <a class="doc_customer_custom">{{$d->first_name}} {{$d->last_name}}</a>
                              </td>
                              <td>{{$d->TotalToPaid}} €</td>
                              <td class="nagitive-text custom_red_color div"> {{$d->TotalToPaid - $d->TotalPaid}} € </td>
                              <td class="text-center div">
                                 <i class="custom_pointer" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.document_list_paid_icon_tooltip')}}">
                                 <img  src="/admin/images/ic-check-progress.svg">
                                 </i>
                              </td>
                              <!-- <td class="text-center div">
                              </td> -->
                           </tr>
                           <?php   $index++; ?>
                           @endforeach
                           @if(count($documentsData) == 0)
                           <tr class="active div">
                              <td colspan="7">{{__('messages.No_records_found')}}</td>
                           </tr>
                           @endif
                        </tbody>
                     </table>



                     <?php

$total_records = $documentTotalCount[0]->total;
$limit = 30;
$total_pages = ceil($total_records / $limit);

$current_page = (int) Request::segment(6); // Assuming the page number is the 5th segment in the URL

// Check for invalid or out-of-bounds current page
if ($current_page < 1 || $current_page > $total_pages) {
  $current_page = 1; // Set to first page if invalid
}

// Disable previous button on the first page
$disabled_previous = $current_page === 1 ? 'disabled' : '';

// Disable next button on the last page
$disabled_next = $current_page === $total_pages ? 'disabled' : '';

?>

@if ($total_records > 30)
<nav aria-label="Page navigation example">
  <ul class="pagination">
    <li class="page-item <?php echo $disabled_previous; ?>">
      <a class="page-link" href="{{ route('document', [Request::segment(3), Request::segment(4), Request::segment(5), $current_page - 1]) }}" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>

    <?php
    // Show first few pages
    for ($i = 1; $i <= min(5, $total_pages); $i++) : ?>
      <li class="page-item <?php echo ($current_page === $i) ? 'active' : ''; ?>">
        <a class="page-link" href="{{ route('document', [Request::segment(3), Request::segment(4), Request::segment(5), $i]) }}">{{ $i }}</a>
      </li>
    <?php endfor; ?>

    <?php
    // Show ellipsis if there are more than 7 pages and current page is not near the beginning or end
    if ($total_pages > 7  && $current_page < $total_pages - 3) : ?>
      <li class="page-item disabled"><a class="page-link">...</a></li>
    <?php endif; ?>

    <?php
    // Show some pages around the current page (excluding already shown ones)
    $window_start = max($current_page - 2, 6); // Ensure at least 2 pages before current
    $window_end = min($current_page + 2, $total_pages - 1); // Ensure at least 2 pages after current
    for ($i = $window_start; $i <= $window_end; $i++) :
      if ($i > 5 && $i < $total_pages - 4) continue; // Skip already shown pages within the window
    ?>
      <li class="page-item <?php echo ($current_page === $i) ? 'active' : ''; ?>">
        <a class="page-link" href="{{ route('document', [Request::segment(3), Request::segment(4), Request::segment(5), $i]) }}">{{ $i }}</a>
      </li>
    <?php endfor; ?>

    <?php
    // Show last few pages
    for ($i = max($total_pages - 4, 1); $i <= $total_pages; $i++) :
      if ($i < 6 && $i > 3) continue; // Skip already shown pages within the window
    ?>
      <li class="page-item <?php echo ($current_page === $i) ? 'active' : ''; ?>">
        <a class="page-link" href="{{ route('document', [Request::segment(3), Request::segment(4), Request::segment(5), $i]) }}">{{ $i }}</a>
      </li>
    <?php endfor; ?>
    

    <li class="page-item <?php echo $disabled_next; ?>">
      <a class="page-link" href="{{ route('document', [Request::segment(3), Request::segment(4), Request::segment(5), $current_page + 1]) }}" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  </ul

    </nav>
  @endif


<div class="float-data row custom_page_style"></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="column-3" id="docSidebar" style="height: 100%; ">

         </div>

      </div>
   </div>
</div>
      {{-- confirm delete pop modal --}}

      <div style="display:none !important;" id="delete_confirm" role="dialog" tabindex="-1" aria-modal="true" class="alert-modal app-session-modal-window confirmatin-modal custom-modal custom-modal-button d-block fade center-modal dlt_popup">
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


<script>

$(document).on('click', '.document_delete', function() {

            var id = $(this).val();
            $('#delete_confirm').modal('show');
            $('#delete_confirm').removeClass('hide');
            $('.no_cancel').click(function(){
               $('#delete_confirm').addClass('hide');
               $('#delete_confirm').modal('hide');
            })
            // console.log(id);
            $('#delete_confirm').modal('show');
            $('.delete_ok').click(function() {
                $('#delete_confirm').modal('hide');
                $.ajax({
                    type: "post",
                    url: "{{ route('document_delete') }}",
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

   $(function () {
       $("#documentTypeId").change(function (e) {
           window.location.href = "{{route('change-document')}}?id=" + $("#documentTypeId").val();
       })

       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request::segment(3)
       }};
   let month = {{ Request::segment(4)}};
   let page = 1;
   window.location.href = `/admin/document/${doc}/${month}/${year}/1`;
       })

   $(".documentRow").click(function (e) {
      let id = $(this).attr("data-id");

         $('#tab1 tr').removeClass("selected");
                   $(this).addClass("selected");

      getADetails(id);

    });
         /*******************************************/

         @if(count($documentsData) > 0)
         let IdInStorage =  window.localStorage.getItem('_page');
         window.localStorage.removeItem('_page');
         if(IdInStorage){
            getADetails(IdInStorage);
         } else {
            getADetails({{$documentsData[0]->id}});
         }
         @endif
   })


   function getADetails(id){

         $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
           url: '/admin/document_detail/'+id,
           type: 'get',
           success: function(response){
             $("#docSidebar").html(response);
             $("#docSidebar").show();
           }
         });
   }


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



@endsection
