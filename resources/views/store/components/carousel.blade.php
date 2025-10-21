@php
use App\Models\CarouselImage;
$carouselImages = CarouselImage::where('is_active', true)->orderBy('order')->get();
@endphp

<style>
.carousel-item {
  height: 410px;
}

@media (max-width: 767px) {
  .carousel-item {
    height: 250px;
  }
}

@media (max-width: 575px) {
  .carousel-item {
    height: 200px;
  }
}
</style>

<div class="container-fluid">
  <div class="row border-top px-xl-5">
    <div class="col-lg-12">
      <div id="header-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          @foreach($carouselImages as $index => $image)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
              <img class="img-fluid" src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $image->alt_text ?? $image->title }}">
            </div>
          @endforeach
        </div>

        @if($carouselImages->count() > 1)
          <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
              <span class="carousel-control-prev-icon mb-n2"></span>
            </div>
          </a>
          <a class="carousel-control-next" href="#header-carousel" data-slide="next">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
              <span class="carousel-control-next-icon mb-n2"></span>
            </div>
          </a>
        @endif
      </div>
    </div>
  </div>
</div>
