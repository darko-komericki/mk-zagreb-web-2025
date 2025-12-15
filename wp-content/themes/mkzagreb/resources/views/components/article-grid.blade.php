@props([
  'posts',
  'variant' => 'dark',
  'columns' => 3,
  'showImage' => false,
])

@if($posts->isNotEmpty())
  <div {{ $attributes->merge(['class' => "article-grid article-grid--{$columns}-cols"]) }}>
    @foreach($posts as $post)
      @include('partials.article-card', ['post' => $post, 'variant' => $variant, 'showImage' => $showImage])
    @endforeach
  </div>
@endif
