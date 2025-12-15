@props(['data', 'excludeIds' => []])

@php
    $posts = collect(get_posts([
        'post_type' => 'post',
        'posts_per_page' => $data['count'],
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
        'post__not_in' => $excludeIds,
    ]));
@endphp

@if ($posts->isNotEmpty())
    <section class="py-20 bg-light">
        <div class="container mx-auto px-6">
            <h2 class="font-tektur text-3xl font-bold text-charcoal-900 mb-12">
                {{ $data['title'] }}
            </h2>
            <x-article-grid
                :posts="$posts"
                variant="dark"
                :columns="$data['columns']"
                :show-image="$data['showImages']"
            />
        </div>
    </section>
@endif
