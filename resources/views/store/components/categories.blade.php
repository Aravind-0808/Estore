<style>
.cat-img img {
  width: 100px;
  height: 100px;
  object-fit: cover;
}

@media (max-width: 575px) {
  .cat-img {
    width: 80px;
    height: 80px;
  }
  .cat-img img {
    width: 80px;
    height: 80px;
  }
  .cat-item {
    padding: 0.75rem;
  }
}
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        @foreach($categories as $categorie)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4 d-flex align-items-stretch">
                <div class="cat-item d-flex flex-column align-items-center border h-100 p-3 shadow-sm bg-white rounded">
                    <a href="{{ route('store.shop', ['category_id' => $categorie['id']]) }}" class="cat-img mb-3 d-flex align-items-center justify-content-center">
                        <img class="img-fluid" src="{{ asset('storage/'.$categorie['img_url']) }}" alt="{{ $categorie['name'] }}">
                    </a>
                    <h6 class="text-center font-weight-bold mb-1">
                        <a href="{{ route('store.shop', ['category_id' => $categorie['id']]) }}" class="text-dark">{{ $categorie['name'] }}</a>
                    </h6>
                </div>
            </div>
        @endforeach
    </div>
</div>
