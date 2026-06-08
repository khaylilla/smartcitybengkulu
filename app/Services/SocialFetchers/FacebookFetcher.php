<?php

namespace App\Services\SocialFetchers;

class FacebookFetcher
{
    public function fetchTrending()
    {
        // MOCK: Replace with Facebook Graph API calls
        return [
            ['platform' => 'Facebook', 'caption' => 'Diskusi Publik oleh Bengkulukota', 'img' => 'https://images.unsplash.com/photo-1520975917768-1f0c3c3c3c3c?q=80', 'video' => null, 'url' => 'https://www.facebook.com/Bengkulukota', 'author' => 'Bengkulukota'],
            ['platform' => 'Facebook', 'caption' => 'User comment thread', 'img' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80', 'video' => null, 'url' => 'https://www.facebook.com/random', 'author' => 'randomfb'],
        ];
    }
}
