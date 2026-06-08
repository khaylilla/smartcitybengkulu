<?php

namespace App\Services\SocialFetchers;

class InstagramFetcher
{
    public function fetchTrending()
    {
        // MOCK: Replace with Instagram Graph API calls
        return [
            ['platform' => 'Instagram', 'caption' => 'Berita: Kegiatan Publik oleh bengkulusatu', 'img' => 'https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?q=80', 'video' => null, 'url' => 'https://www.instagram.com/bengkulusatu', 'author' => 'bengkulusatu'],
            ['platform' => 'Instagram', 'caption' => 'Personal post', 'img' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80', 'video' => null, 'url' => 'https://www.instagram.com/normal', 'author' => 'normal'],
        ];
    }
}
