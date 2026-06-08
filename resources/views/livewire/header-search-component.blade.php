<div>
<div class="modal fade" id="search" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
       
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="d-flex" role="search" action="{{route('product.search')}}">
          <input class="form-control me-2" type="search"  name="q" placeholder="Search" aria-label="Search" value="{{$q}}">
          <button class="btn btn-search" type="submit">Search</button>
        </form>
      </div>
   
    </div>
  </div>
</div>
  
</div>




