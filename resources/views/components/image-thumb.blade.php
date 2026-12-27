@props(['url' => null, 'alt' => ''])
@if($url)
  <img src="{{ $url }}" alt="{{ $alt }}" class="img-thumb">
@else
  <span class="img-thumb img-thumb-empty" title="Image nahi lagi"><x-btn-icon name="photo" /></span>
@endif
