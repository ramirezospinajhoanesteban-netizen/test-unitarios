<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/StringHelper.php';

class StringHelperTest extends TestCase
{

    private $helper;

    protected function setUp(): void
    {

        $this->helper = new StringHelper();
    }

    // truncate

    public function testTruncateTextoLargo()
    {

        $this->assertEquals(
            "Hola...",
            $this->helper->truncate(
                "Hola mundo",
                4
            )
        );
    }

    public function testTruncateTextoCorto()
    {

        $this->assertEquals(
            "Hola",
            $this->helper->truncate(
                "Hola",
                10
            )
        );
    }

    public function testTruncateMaxLengthInvalido()
    {

        $this->expectException(Exception::class);

        $this->helper->truncate(
            "Hola",
            0
        );
    }

    // toSlug

    public function testToSlugCorrecto()
    {

        $this->assertEquals(
            "hola-mundo-2024",
            $this->helper->toSlug(
                "Hola Mundo 2024"
            )
        );
    }

    public function testToSlugCaracteresEspeciales()
    {

        $this->assertEquals(
            "nodejs-php",
            $this->helper->toSlug(
                "Node.js & PHP"
            )
        );
    }

    // countWords

    public function testCountWordsCorrecto()
    {

        $this->assertEquals(
            4,
            $this->helper->countWords(
                "Hola mundo desde PHPUnit"
            )
        );
    }

    public function testCountWordsVacio()
    {

        $this->assertEquals(
            0,
            $this->helper->countWords(
                "      "
            )
        );
    }
}
