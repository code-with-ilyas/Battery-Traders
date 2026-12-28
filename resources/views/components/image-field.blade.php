@props(['label', 'url' => null, 'alt' => '', 'fit' => 'cover'])
<div class="img-field {{ $attributes->get('class') }}">
  <label class="label">{{ $label }}</label>
  <label class="img-box" data-image-box title="Image choose karen">
    <input type="file" name="image" accept="image/*" data-image-input aria-label="{{ $label }}">
    <img data-image-preview src="{{ $url }}" alt="{{ $alt }}" class="{{ $fit === 'contain' ? 'img-fit-contain' : '' }}" @if(!$url) hidden @endif>
    <span data-image-empty class="img-empty" @if($url) hidden @endif>
      <x-btn-icon name="photo" />
      <strong>Image choose karen</strong>
      <small>Yahan click karke image lagayen</small>
    </span>
    <span data-image-change class="img-change" @if(!$url) hidden @endif><x-btn-icon name="upload" /> Change</span>
  </label>
  @if($url)
    <label class="img-remove"><input type="checkbox" name="remove_image" value="1"> Image remove karen</label>
  @endif
</div>
