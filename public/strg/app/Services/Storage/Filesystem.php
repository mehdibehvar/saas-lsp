<?php

namespace App\Services\Storage;

use App\Contract\Service;
use League\Flysystem\Adapter\Local;
use League\Flysystem\Filesystem as Flysystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 *
 * @property-read Flysystem $storage
 */
class Filesystem implements Service
{
    protected $storage;

    public function init()
    {
        $adapter = function () {
            return new Local(
                config('fileSystem.path')
            );
        };

        $this->storage = new Flysystem($adapter(), []);
    }

    public function write($path, UploadedFile $file, array $config = [])
    {
        $contents = file_get_contents($file->getPathname());
        $this->storage->write($path, $contents, $config);
    }

    public function createDir($dirname, array $config = [])
    {
        $this->storage->createDir($dirname, $config);
    }

    public function deleteDir($dirname)
    {
        $this->storage->deleteDir($dirname);
    }

    public function delete($path)
    {
        return $this->storage->delete($path);
    }

    public function getMetadata($path)
    {
        return $this->storage->getMetadata($path);
    }
}
