<?php

declare(strict_types=1);

use Pollora\Harness\Profile;
use Pollora\Harness\Rector\Preset;
use Rector\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector;

return Preset::configure(__DIR__, Profile::Core)
    ->withSkip([
        PrivatizeFinalClassPropertyRector::class, // Builder::build() reads properties with get_object_vars() from the parent scope, so protected cannot become private.
    ]);
