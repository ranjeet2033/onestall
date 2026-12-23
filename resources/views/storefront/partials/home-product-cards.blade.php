@foreach($products as $prod)
    <x-product-card :product="$prod" />
@endforeach
