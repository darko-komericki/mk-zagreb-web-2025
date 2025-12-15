<?php

namespace App\View\Composers;

use App\Fields\HeroFields;
use App\Fields\ModulesFields;
use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;

class Home extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var string[]
     */
    protected static $views = [
        'template-home',
    ];

    /**
     * Data to be passed to view before rendering.
     */
    public function with(): array
    {
        $latestPosts = $this->latestPosts();
        $postId = get_queried_object_id();

        return [
            'hero' => $this->hero(),
            'latestPosts' => $latestPosts,
            'heroPostIds' => $latestPosts->pluck('ID')->toArray(),
            'modules' => ModulesFields::get($postId),
        ];
    }

    /**
     * Get hero section data.
     */
    public function hero(): array
    {
        return HeroFields::get(get_queried_object_id());
    }

    /**
     * Get latest posts.
     */
    public function latestPosts(int $count = 3): Collection
    {
        return Collection::make(get_posts([
            'post_type' => 'post',
            'posts_per_page' => $count,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        ]));
    }
}
