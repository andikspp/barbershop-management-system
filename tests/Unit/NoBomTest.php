<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * File PHP/Blade yang diawali UTF-8 BOM (EF BB BF) akan mencetak 3 byte itu
 * ke setiap response. Akibatnya file download (mis. export .xlsx) jadi rusak
 * dan Excel menolak membukanya.
 */
class NoBomTest extends TestCase
{
    public function test_source_files_have_no_utf8_bom(): void
    {
        $root = dirname(__DIR__, 2);
        $withBom = [];

        foreach (['app', 'bootstrap', 'config', 'database', 'resources', 'routes', 'tests'] as $dir) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$root}/{$dir}", RecursiveDirectoryIterator::SKIP_DOTS));

            foreach ($iterator as $file) {
                if (! $file->isFile() || ! preg_match('/\.(php|js|css)$/', $file->getFilename())) {
                    continue;
                }
                if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR)) {
                    continue;
                }

                $handle = fopen($file->getPathname(), 'rb');
                $head = fread($handle, 3);
                fclose($handle);

                if ($head === "\xEF\xBB\xBF") {
                    $withBom[] = substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }

        $this->assertSame([], $withBom, "File berikut diawali UTF-8 BOM, simpan ulang sebagai 'UTF-8' (tanpa BOM):\n".implode("\n", $withBom));
    }
}
