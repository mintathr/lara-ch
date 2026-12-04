<?php

namespace Tests\Feature;

use Tests\TestCase;

class WordPressBlogSectionTest extends TestCase
{
    public function test_homepage_exposes_wordpress_posts_for_blog_section(): void
    {
        $response = $this->get(route('webskkl'));

        $response->assertOk();
        $response->assertViewHas('posts');
        $this->assertNotEmpty($response->original->getData()['posts']);
    }
}
