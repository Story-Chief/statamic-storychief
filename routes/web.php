<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Route;
use StoryChief\StoryChief\Controllers\WebhookController as StoryChiefWebhookController;
use StoryChief\StoryChief\Middleware\HmacCheckMiddleware as StoryChiefHmacCheckMiddleware;

$csrfMiddleware = class_exists(PreventRequestForgery::class)
  ? PreventRequestForgery::class
  : 'Illuminate\Foundation\Http\Middleware\VerifyCsrfToken';

Route::post(
  config('statamic.routes.action') . '/StoryChief/webhook',
  [StoryChiefWebhookController::class, 'handle']
)
  ->withoutMiddleware([
      $csrfMiddleware,
      TrimStrings::class,
  ])
  ->middleware(
    [
      StoryChiefHmacCheckMiddleware::class,
    ]
  );
