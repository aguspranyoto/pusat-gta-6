<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sitemap:generate')
    ->everySixHours()
    ->withoutOverlapping();
