<?php

namespace Edugpt\PlagiarismDetector;
use Edugpt\Utils\StringUtils;
use PlagiarismHashes;
class PlagiarismFinder {

    protected $original_text = '';

    protected $sentences = [];

    protected $hashed_sentences = [];

    protected $previously_hashed = [];

    protected $detected_reuse = [];

    public function __construct($original_text){
        $this->original_text = $original_text;
    }

    public function processOriginal() {
        $this->sentences = $this->splitIntoSentences($this->original_text);
        $this->hashed_sentences = $this->hashSentences($this->sentences);
        $this->previously_hashed = (new PlagiarismHashes)->getByHashes(array_keys( $this->hashed_sentences));

    }

    public function highlightPlagiarism(): string {
        $highlightedText = [];

        // Convert the previously_hashed array to a more accessible format
        $hashedLookup = [];
        foreach ($this->previously_hashed as $hashInfo) {
            $hashedLookup[$hashInfo["text_hash"]] = $hashInfo["created_at"];
        }

        // Loop through each original sentence
        foreach ($this->sentences as $sentence) {
            // Determine the hash for the sentence
            $hash = StringUtils::eduGPTHash($sentence);

            // Check if the hash is in previously hashed
            if (isset($hashedLookup[$hash])) {
                $createdAt = $hashedLookup[$hash];
                // Highlight the sentence with a span tag and add the creation date
                $highlightedText[] = '<span class="highlighted" data-created-date="' . htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8') . '">' . $sentence . '</span>';
            } else {
                $highlightedText[] = $sentence;
            }
        }

        // Concatenate the sentences to reconstruct the original text
        return implode(' ', $highlightedText);
    }



    public function splitIntoSentences($text) {
        // Tokens to replace and restore specific characters or sequences
        $tokens = [
            '...' => 'ELLIPSES',
            // Add more as needed
        ]; // we might also support watermarks here also TOKENS CURRENT will get garbed by the clean up below

        // Replace specific sequences with tokens
        foreach ($tokens as $sequence => $token) {
            $text = str_replace($sequence, $token, $text);
        }

        // Remove all non-sentence ending punctuation and additional spaces
        $text = preg_replace('/[^a-zA-Z0-9 .!?]+/', '', $text);
        $text = preg_replace('/\s+/', ' ', $text);

        // Split text into sentences based on sentence-ending punctuation
        $sentences = preg_split('/(?<=[.!?])\s+/', $text);

        // Restore the specific sequences from tokens
        foreach ($tokens as $sequence => $token) {
            $sentences = array_map(function($sentence) use ($token, $sequence) {
                return str_replace($token, $sequence, $sentence);
            }, $sentences);
        }

        return array_filter($sentences); // This will remove any empty sentences.
    }

    /**
     * Hashes an array of sentences using sha256.
     *
     * @param array $sentences An array of sentences.
     * @return array An associative array where the sha256 hash is the key and the sentence is the value.
     */
    public function hashSentences(array $sentences): array {
        $hashes = [];

        foreach ($sentences as $sentence) {
            $hash = StringUtils::eduGPTHash($sentence);
            $hashes[$hash] = $sentence;
        }

        return $hashes;
    }










    public function storeHashedContent(array $sentences, $source = null) {

        foreach($sentences as $sentence) {
            try {
                (new PlagiarismHashes())->insertHashedRow($sentence, $source);

            } catch( \Throwable $t) {
               echo  $t->getMessage();
            }
        }

    }





    public function checkPlagiarism($content) {



        $stmt = $this->pdo->prepare("SELECT 1 FROM chatgpt_responses WHERE content_hash = ?");
        $stmt->execute([$hash]);

        return $stmt->fetchColumn();
    }
}
