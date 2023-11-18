<?php

namespace Edugpt\PlagiarismDetector;

use PDO;
use PHPUnit\Framework\TestCase;

class WatermarkerTest extends TestCase {

    private $watermarker;

    protected function setUp(): void {
        $this->watermarker = new Watermarker($this->pdo);
    }

    public function testAddWatermark() {
        $content = "Sample content";
        $watermarkedContent = $this->watermarker->addWatermark($content);

        $this->assertNotEquals($content, $watermarkedContent);
    }

    // Add other tests for the Watermarker class
}
