@php
$carouselData = [
  "id" => "header-carousel",
  "height" => "410px",
  "controls" => true,
  "items" => [
    [
      "active" => true,
      "image" => "https://img.freepik.com/free-vector/mega-sale-offers-banner-template_1017-31299.jpg",
      "alt" => "Image",
      "caption" => [
        "title_small" => "10% Off Your First Order",
        "title_large" => "Fashionable Dress",
        "button" => [
          "text" => "Shop Now",
          "class" => "btn btn-light py-2 px-3",
          "url" => "#"
        ]
      ]
    ],
    [
      "active" => false,
      "image" => "https://img.freepik.com/premium-vector/sale-banner-with-blue-background-super-offer-banner-template_497837-1632.jpg",
      "alt" => "Image",
      "caption" => [
        "title_small" => "10% Off Your First Order",
        "title_large" => "Reasonable Price",
        "button" => [
          "text" => "Shop Now",
          "class" => "btn btn-light py-2 px-3",
          "url" => "#"
        ]
      ]
    ]
  ]
];
@endphp

<div class="container-fluid">
  <div class="row border-top px-xl-5">
    <div class="col-lg-12">
      <div id="{{ $carouselData['id'] }}" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          @foreach($carouselData['items'] as $item)
            <div class="carousel-item {{ $item['active'] ? 'active' : '' }}" style="height: {{ $carouselData['height'] }};">
              <img class="img-fluid" src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}">
            </div>
          @endforeach
        </div>

        @if($carouselData['controls'])
          <a class="carousel-control-prev" href="#{{ $carouselData['id'] }}" data-slide="prev">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
              <span class="carousel-control-prev-icon mb-n2"></span>
            </div>
          </a>
          <a class="carousel-control-next" href="#{{ $carouselData['id'] }}" data-slide="next">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
              <span class="carousel-control-next-icon mb-n2"></span>
            </div>
          </a>
        @endif
      </div>
    </div>
  </div>
</div>
