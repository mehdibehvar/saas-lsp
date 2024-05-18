<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Media\Services\Contracts\Security;

interface FileSecurityValidatorServiceContract
{
    public function isUploadedFile(): self;

    public function amwScanner(array $options = []): self;

    public function doubleExtension(): self;

    public function getImageSize(): self;

    public function checkMagicType(): self;

    public function generateByImagick(): self;

    public function convertToPBM(): self;
}
