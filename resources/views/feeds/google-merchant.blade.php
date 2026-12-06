{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
<channel>
<title>{{ $brand }}</title>
<link>{{ url('/') }}</link>
<description>{{ $brand }}: besek bambu handmade untuk hantaran, hampers, dan kemasan.</description>
@foreach ($products as $product)
@php
  $images = seo_product_schema_images($product);
  $description = seo_description(strip_tags((string) $product->description) ?: $product->name, 5000);
@endphp
<item>
<g:id>{{ $product->id }}</g:id>
<g:title>{{ \Illuminate\Support\Str::limit($product->name, 150, '') }}</g:title>
<g:description>{{ $description }}</g:description>
<g:link>{{ route('shop.product', $product) }}</g:link>
<g:image_link>{{ $images[0] }}</g:image_link>
@foreach (array_slice($images, 1, 10) as $image)
<g:additional_image_link>{{ $image }}</g:additional_image_link>
@endforeach
<g:availability>{{ $product->stock > 0 ? 'in_stock' : 'out_of_stock' }}</g:availability>
<g:price>{{ number_format((float) $product->price, 2, '.', '') }} IDR</g:price>
<g:condition>new</g:condition>
<g:brand>{{ $brand }}</g:brand>
<g:identifier_exists>no</g:identifier_exists>
@if ($product->category)
<g:product_type>{{ $product->category->name }}</g:product_type>
@endif
@if ($product->weight)
<g:shipping_weight>{{ (int) $product->weight }} g</g:shipping_weight>
@endif
</item>
@endforeach
</channel>
</rss>
