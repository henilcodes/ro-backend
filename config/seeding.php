<?php

return [
    // Download remote demo images into storage/app/public while seeding.
    'download_media' => (bool) env('SEED_DOWNLOAD_MEDIA', true),
];
