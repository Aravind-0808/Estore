<div class="container-fluid py-5">
  <div class="row">
    <div class="col">
      <div class="logo-scroller overflow-hidden position-relative">
        <div class="scroller__inner d-flex flex-nowrap">

          {{-- First loop --}}
          @foreach($brands as $brand)
            <div class="vendor-item border p-4 mx-3 flex-shrink-0">
              <img src="{{ asset('/storage/'.$brand['img_url']) }}" alt="{{ $brand['name'] }}">
            </div>
          @endforeach

          {{-- Duplicate loop for smooth infinite scroll --}}
          @foreach($brands as $brand)
            <div class="vendor-item border p-4 mx-3 flex-shrink-0">
              <img src="{{ asset('/storage/'.$brand['img_url']) }}" alt="{{ $brand['name'] }}">
            </div>
          @endforeach

        </div>
      </div>
    </div>
  </div>
</div>
