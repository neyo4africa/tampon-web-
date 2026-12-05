<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicFilesystemTest extends TestCase
{
    public function test_public_upload_disk_resolves_to_an_existing_directory(): void
    {
        $root = config('filesystems.disks.public.root');

        $this->assertIsString($root);
        $this->assertDirectoryExists($root);
    }
}
