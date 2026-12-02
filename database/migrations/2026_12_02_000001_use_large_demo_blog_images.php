<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The demo blog posts used small card thumbnails (397x260 and smaller) that looked blurry on the
 * blog list and post pages. Switch posts that still have one of those demo images to a large one.
 * Posts with an image someone uploaded or picked are left alone.
 */
return new class extends Migration
{
    private const MAP = [
        'assets/images/blog/blog-4.png' => 'assets/images/blog/blog-post-details.jpg',
        'assets/images/blog/blog-5.png' => 'assets/images/blog/blog-list-2.png',
        'assets/images/blog/blog-1.png' => 'assets/images/blog/post-2.jpg',
        'assets/images/blog/blog-2.png' => 'assets/images/blog/post-1.jpg',
        'assets/images/blog/blog-6.png' => 'assets/images/blog/post-3.jpg',
        'assets/images/blog/blog-3.png' => 'assets/images/blog/blog-post-details.jpg',
        'assets/images/blog/blog-7.png' => 'assets/images/blog/blog-list-2.png',
        'assets/images/blog/blog-8.png' => 'assets/images/blog/post-2.jpg',
        'assets/images/blog/blog-9.png' => 'assets/images/blog/blog-list-1.png',
        'assets/images/blog/blog-10.png' => 'assets/images/blog/blog-list-3.png',
    ];

    public function up(): void
    {
        foreach (self::MAP as $old => $new) {
            DB::table('posts')->where('image', $old)->update(['image' => $new]);
        }

        // the demo product-tags post shared its image with another post: give it its own
        DB::table('posts')
            ->where('title', 'How to Add Product Tags, Attributes, and Categories to WooCommerce')
            ->where('image', 'assets/images/blog/blog-list-2.png')
            ->update(['image' => 'assets/images/blog/blog-list-3.png']);
    }

    public function down(): void
    {
        // nothing to undo: the old thumbnails are still available to pick in the admin
    }
};
