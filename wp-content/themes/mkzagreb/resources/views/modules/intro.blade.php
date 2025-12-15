@props(['data'])

@php
    $content = $data['content'];
    // Replace [image1], [image2], [image3] placeholders with actual images
    foreach ($data['images'] as $index => $imageUrl) {
        $placeholder = '[image' . ($index + 1) . ']';
        $imgTag = '<img src="' . esc_url($imageUrl) . '" alt="" class="intro-text__image">';
        $content = str_replace($placeholder, $imgTag, $content);
    }
@endphp

<section class="intro-section">
    <div class="container mx-auto px-6 py-20">
        <div class="intro-text">
            {!! $content !!}
        </div>
    </div>
</section>
