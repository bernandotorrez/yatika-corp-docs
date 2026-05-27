<?php

use App\Jobs\RetryEmbeddingJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new RetryEmbeddingJob())->everyFiveMinutes();

Schedule::command('chatbot:optimize-index')->weekly();
