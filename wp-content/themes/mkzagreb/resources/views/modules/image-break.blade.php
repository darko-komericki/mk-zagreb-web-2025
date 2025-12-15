@props(['data'])

@if ($data['imageLeft'] && $data['imageRight'])
    <x-image-break
        :image-left="$data['imageLeft']"
        :image-right="$data['imageRight']"
        :caption-left="$data['captionLeft']"
        :caption-right="$data['captionRight']"
    />
@endif
