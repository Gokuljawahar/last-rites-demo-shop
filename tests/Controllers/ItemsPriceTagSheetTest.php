<?php

namespace Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class ItemsPriceTagSheetTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testNeedsLogin(): void
    {
        $this->get('items/priceTagSheet')->assertRedirect();
    }
}
