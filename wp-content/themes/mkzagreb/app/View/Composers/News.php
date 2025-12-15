<?php

namespace App\View\Composers;

use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;
use WP_Query;

class News extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var string[]
     */
    protected static $views = [
        'template-news',
    ];

    /**
     * Data to be passed to view before rendering.
     */
    public function with(): array
    {
        return array_merge(
            ['title' => get_the_title()],
            $this->getPaginatedPosts()
        );
    }

    /**
     * Get paginated posts from all categories.
     */
    public function getPaginatedPosts(): array
    {
        $perPage = get_option('posts_per_page', 10);
        $currentPage = max(1, get_query_var('paged', 1));

        $query = new WP_Query([
            'post_type' => 'post',
            'posts_per_page' => $perPage,
            'paged' => $currentPage,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        return [
            'posts' => Collection::make($query->posts),
            'pagination' => [
                'total' => (int) $query->found_posts,
                'perPage' => $perPage,
                'currentPage' => $currentPage,
                'lastPage' => (int) $query->max_num_pages,
                'hasPages' => $query->max_num_pages > 1,
            ],
        ];
    }
}
