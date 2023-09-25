<?php
namespace Edugpt\PlagiarismDetector;

use PHPUnit\Framework\TestCase;
use Edugpt\Utils\StringUtils;

require_once(__DIR__ . '/../../../inc/includes.php');
class PlagiarismFinderTest extends TestCase {

    private $finder;

    protected function setUp(): void {
        $this->finder = new PlagiarismFinder($this->getStory());
    }

    protected function getStory() {
        return 'Ian leaned back in his chair, stroking his chin thoughtfully. "You know," he began, "what if we created an AI website like no other?" Shae, always intrigued by innovation, raised an eyebrow. "An AI that not only answers questions but understands human nuance," she mused. Chris, typing furiously, interjected, "Let\'s make it adaptive; it should learn and evolve with every interaction!" Weeks turned into months, and after countless iterations and gallons of coffee, the trio had a prototype. Ian declared, "This AI will revolutionize the digital world!" Shae, looking at their creation, remarked, "We didn\'t just build an AI. We birthed a new era of digital consciousness." Chris, ever the philosopher, pondered aloud, "In a way, haven\'t we just mirrored the essence of humanity... in code?"';
    }

    public function testSplitIntoSentences()
    {
        $expectedSentences = [
            'Ian leaned back in his chair stroking his chin thoughtfully.',
            'You know he began what if we created an AI website like no other?',
            'Shae always intrigued by innovation raised an eyebrow.',
            'An AI that not only answers questions but understands human nuance she mused.',
            'Chris typing furiously interjected Lets make it adaptive it should learn and evolve with every interaction!',
            'Weeks turned into months and after countless iterations and gallons of coffee the trio had a prototype.',
            'Ian declared This AI will revolutionize the digital world!',
            'Shae looking at their creation remarked We didnt just build an AI.',
            'We birthed a new era of digital consciousness.',
            'Chris ever the philosopher pondered aloud In a way havent we just mirrored the essence of humanity... in code?'
        ];

        $result = $this->finder->splitIntoSentences($this->getStory());

        $this->assertCount(count($expectedSentences), $result, "The number of sentences split does not match the expected count.");

        foreach ($expectedSentences as $index => $expectedSentence) {
            $this->assertEquals($expectedSentence, $result[$index], "Mismatch on sentence $index: Expected \"$expectedSentence\" but got \"{$result[$index]}\".");
        }

    }

    public function testHashSentences() {
        $sentences = [
            "This is the first sentence.",
            "This is the second sentence.",
            "Here's another sentence!"
        ];

        $hashedSentences = $this->finder->hashSentences($sentences);

        // Check the count of the returned hashed sentences
        $this->assertCount(count($sentences), $hashedSentences, "The number of hashed sentences does not match the expected count.");

        // Check each hashed sentence
        foreach ($sentences as $sentence) {
            $hash = StringUtils::eduGPTHash($sentence);

            // Check if the hash exists as a key in the returned array
            $this->assertArrayHasKey($hash, $hashedSentences, "Hash for sentence \"$sentence\" not found.");

            // Check if the corresponding value matches the sentence
            $this->assertEquals($sentence, $hashedSentences[$hash], "Mismatch for hash $hash: Expected sentence \"$sentence\" but got \"{$hashedSentences[$hash]}\".");
        }
    }


    public function testProcessOriginal() {

        $this->finder->processOriginal();
        var_dump($this->finder->highlightPlagiarism());
        die;
    }


}
