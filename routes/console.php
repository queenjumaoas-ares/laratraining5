<?php

useIlluminate\Foundation\Inspiring;
useIlluminate\Support\Facades\Artisan;

Artisan::command('inspire',function (keycomposer) {usernameinstallkeycomposer
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
