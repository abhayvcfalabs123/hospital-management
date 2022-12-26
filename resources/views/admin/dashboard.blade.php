@extends("layout.master")
@section("title")
About us | MyWebsite
@endsection

@section("content")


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
