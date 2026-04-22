<?php

namespace App\Services;
use Illuminate\Support\Str;
use App\Models\Application;

class ScoringService
{
    private array $keywords = ['passion', 'innovation', 'team', 'react', 'laravel', 'fullstack', 'motivé', 'expérience'];
    
    public function calculateScore(array $data): int
    {
        $score = 0;
        
        $message = strtolower($data['motivation_message']);
        foreach ($this->keywords as $keyword) {
            if (str_contains($message, strtolower($keyword))) {
                $score++;
                break;
            }
        }
        if (!empty($data['portfolio'])) {
            $score++;
        }
        if (filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $score++;
        }
        
        return $score;
    }
}