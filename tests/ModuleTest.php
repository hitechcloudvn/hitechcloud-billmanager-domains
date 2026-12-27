<?php

declare(strict_types=1);

namespace HiTechCloud\BillManager\Domains\Tests;

use HiTechCloud\BillManager\Testing\RegistrarModuleTestCase;

final class ModuleTest extends RegistrarModuleTestCase
{
    protected function group(): string
    {
        return 'domains';
    }

    protected function entry(): string
    {
        return dirname(__DIR__) . '/processing/pmhitechclouddomains';
    }
}
