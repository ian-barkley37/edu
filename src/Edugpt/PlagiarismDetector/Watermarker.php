<?php

namespace Edugpt\PlagiarismDetector;

class Watermarker {
    private $watermarkChars = ['', '', ''];  // Invisible characters for watermarking

    public function addWatermark($content) {
        $randomIndex = array_rand($this->watermarkChars);
        $randomChar = $this->watermarkChars[$randomIndex];
        return $content . $randomChar;
    }

    public function storeResponse($sentence) {
        $watermarkedContent = $this->addWatermark($content);
        $hash = hash('sha256', $watermarkedContent);

        $db = new PlagiarismHashes();

        $stmt = $this->pdo->prepare("INSERT IGNORE INTO chatgpt_responses (content_hash, original_content) VALUES (?, ?)");
        $stmt->execute([$hash, $watermarkedContent]);

        return $watermarkedContent;
    }
}
