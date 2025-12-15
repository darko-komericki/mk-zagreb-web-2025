{{--
  Template Name: Home
--}}

@extends('layouts.app')

@if ($hero['image'])
    @push('preload')
        @if ($hero['imageId'])
            <link
              rel="preload"
              as="image"
              href="{{ $hero['image'] }}"
              imagesrcset="{{ wp_get_attachment_image_srcset($hero['imageId'], 'full') }}"
              imagesizes="100vw"
              fetchpriority="high"
            >
        @else
            <link rel="preload" as="image" href="{{ $hero['image'] }}" fetchpriority="high">
        @endif
    @endpush
@endif

@section('main-class', '')

@section('content')
    {{-- Fixed Hero Section --}}
    <x-hero :title="$hero['title']" :subtitle="$hero['subtitle']" :image="$hero['image']" :image-id="$hero['imageId']" :image-caption="$hero['imageCaption']" :overlay="$hero['overlay']" :align="$hero['align']" :height="$hero['height']"
        :show-scroll="$hero['showScroll']">
        @include('partials.hero-posts', ['posts' => $latestPosts])
    </x-hero>

    {{-- Dynamic Modules --}}
    @foreach ($modules as $module)
        @include('modules.' . str_replace('_', '-', $module['type']), [
            'data' => $module['data'],
            'excludeIds' => $heroPostIds,
        ])
    @endforeach
@endsection
