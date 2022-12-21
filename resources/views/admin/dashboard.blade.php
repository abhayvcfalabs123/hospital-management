@extends("layout.master")
@section("title")
About us | MyWebsite
@endsection

@section("content")

<div class="dashaboard-inner">
    <div class="sec-category-product">
     <div class="row no-gutter">
        <div class="column-lg-8">
           <div class="category-product-area">
              <div class="header-toolbar d-lg-flex align-items-center">
                 <div class="header-title">
                    <h2 class="title01">GESTIONE CATEGORIE PRODOTTI</h2>
                 </div>
                 <div class="toolbar-button-group ml-auto">
                    <ul class="d-flex align-items-center flex-wrap">
                       <li class="col-auto"> <a href="" class="btn-item btn-create-page"><span><img src={{asset("admin/images/ic-gd-new.svg")}} alt="">Nuova Categoria</span></a></li>
                    </ul>
                 </div>
              </div>
           </div>

           <div class="category-product-list">
              <div class="item-category-product">
                 <div class="card-category-product">
                    <div class="card-category-product-header d-flex align-items-center">
                       <div class="card-category-title">
                          <span>NOME CATEGORIA</span>
                       </div>
                       <div class="card-category-action ml-auto">
                          <ul class="d-flex align-items-center">
                             <li><a href=""><img src={{asset("admin/images/ic-category-edit.svg")}} alt=""></a></li>
                             <li><a href=""><img src={{asset("admin/images/ic-category-delte.svg")}} alt=""></a></li>
                          </ul>
                       </div>
                    </div>
                    <div class="card-category-product-body">
                       <p class="category-text"><a href="">Sottocategoria 1</a></p>
                       <p class="category-text"><a href="">Sottocategoria 2</a></p>
                       <p class="category-text"><a href="">Sottocategoria 3</a></p>
                       <p class="category-text"><a href="">Sottocategoria 4</a></p>
                    </div>
                    <div class="card-category-product-footer d-flex">
                       <a href="" class="btn-new-subcategory ml-auto">
                          <img src={{asset("admin/images/ic-new-category.svg")}} alt=""> Nuova Sottocategoria
                       </a>
                    </div>
                 </div>
              </div>
              <div class="item-category-product">
                 <div class="card-category-product">
                    <div class="card-category-product-header d-flex align-items-center">
                       <div class="card-category-title">
                          <span>NOME CATEGORIA</span>
                       </div>
                       <div class="card-category-action ml-auto">
                          <ul class="d-flex align-items-center">
                             <li><a href=""><img src={{asset("admin/images/ic-category-edit.svg")}} alt=""></a></li>
                             <li><a href=""><img src={{asset("admin/images/ic-category-delte.svg")}} alt=""></a></li>
                          </ul>
                       </div>
                    </div>
                    <div class="card-category-product-body">
                       <p class="category-text"><a href="">Sottocategoria 1</a></p>
                       <p class="category-text"><a href="">Sottocategoria 2</a></p>
                       <p class="category-text"><a href="">Sottocategoria 3</a></p>
                       <p class="category-text"><a href="">Sottocategoria 4</a></p>
                    </div>
                    <div class="card-category-product-footer d-flex">
                       <a href="" class="btn-new-subcategory ml-auto">
                          <img src={{asset("admin/images/ic-new-category.svg")}} alt=""> Nuova Sottocategoria
                       </a>
                    </div>
                 </div>
              </div>
              <div class="item-category-product">
                 <div class="card-category-product">
                    <div class="card-category-product-header d-flex align-items-center">
                       <div class="card-category-title">
                          <span>NOME CATEGORIA</span>
                       </div>
                       <div class="card-category-action ml-auto">
                          <ul class="d-flex align-items-center">
                             <li><a href=""><img src={{asset("admin/images/ic-category-edit.svg")}} alt=""></a></li>
                             <li><a href=""><img src={{asset("admin/images/ic-category-delte.svg")}} alt=""></a></li>
                          </ul>
                       </div>
                    </div>
                    <div class="card-category-product-body">
                       <p class="category-text"><a href="">Sottocategoria 1</a></p>
                       <p class="category-text"><a href="">Sottocategoria 2</a></p>
                       <p class="category-text"><a href="">Sottocategoria 3</a></p>
                       <p class="category-text"><a href="">Sottocategoria 4</a></p>
                    </div>
                    <div class="card-category-product-footer d-flex">
                       <a href="" class="btn-new-subcategory ml-auto">
                          <img src={{asset("admin/images/ic-new-category.svg")}} alt=""> Nuova Sottocategoria
                       </a>
                    </div>
                 </div>
              </div>
              <div class="item-category-product">
                 <div class="card-category-product">
                    <div class="card-category-product-header d-flex align-items-center">
                       <div class="card-category-title">
                          <span>NOME CATEGORIA</span>
                       </div>
                       <div class="card-category-action ml-auto">
                          <ul class="d-flex align-items-center">
                             <li><a href=""><img src={{asset("admin/images/ic-category-edit.svg")}} alt=""></a></li>
                             <li><a href=""><img src={{asset("admin/images/ic-category-delte.svg")}} alt=""></a></li>
                          </ul>
                       </div>
                    </div>
                    <div class="card-category-product-body">
                       <p class="category-text"><a href="">Sottocategoria 1</a></p>
                       <p class="category-text"><a href="">Sottocategoria 2</a></p>
                       <p class="category-text"><a href="">Sottocategoria 3</a></p>
                       <p class="category-text"><a href="">Sottocategoria 4</a></p>
                    </div>
                    <div class="card-category-product-footer d-flex">
                       <a href="" class="btn-new-subcategory ml-auto">
                          <img src={{asset("admin/images/ic-new-category.svg")}} alt=""> Nuova Sottocategoria
                       </a>
                    </div>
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
              <form>
                 <div class="form-group">
                    <div class="input-filds">
                       <input type="text" class="form-control" placeholder="Nome">
                    </div>
                 </div>
                 <div class="form-group">
                    <button class="btn-save w-100">
                       SALVA CATEGORIA
                    </button>
                 </div>
                </form>
            </div>
           </div>
        </div>
     </div>
    </div>
  </div>
  {{-- toaster message --}}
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
