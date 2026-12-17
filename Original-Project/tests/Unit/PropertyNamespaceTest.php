<?php

use App\Livewire\Admin\Properties\PropertyForm;

it('keeps the property component directory casing aligned with its namespace', function () {
    $directories = array_values(array_filter(
        scandir(dirname(__DIR__, 2).'/app/Livewire/Admin'),
        fn (string $directory): bool => strcasecmp($directory, 'properties') === 0,
    ));

    $componentPath = (new ReflectionClass(PropertyForm::class))->getFileName();

    expect($directories)->toBe(['Properties'])
        ->and($componentPath)->toContain(DIRECTORY_SEPARATOR.'Admin'.DIRECTORY_SEPARATOR.'Properties'.DIRECTORY_SEPARATOR);
});
