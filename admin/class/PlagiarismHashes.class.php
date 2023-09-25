<?php
use Edugpt\Utils\StringUtils;
class PlagiarismHashes extends Action{
	public function __construct(){
		parent::__construct('plagiarism_hashes');
	}

    public function checkPlagiarism(string $content) {
        $hash = StringUtils::SanitizeAndHash($content);
        return $this->getByHash($hash);
    }

    public function getByHash(string $hash) {
        return $this->query("SELECT * FROM $this->table WHERE text_hash='$hash'");
    }

    public function getByHashes(array $hashes) {

        $placeholders = rtrim(str_repeat('?,', count($hashes)), ',');

        $sql = "SELECT * FROM `{$this->table}` WHERE `text_hash` IN ($placeholders)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($hashes);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // fetch all results as associative arrays

        return $results ? $results : null;  // return null if no results
    }

    public function insertHashedRow(string $text, ?int $message_id = null) {

        $data = [];
        $data['text'] = $text;
        $data['text_hash'] = StringUtils::eduGPTHash($text);
        $data['message_id'] = $message_id;

        $this->insertRecord($this->table, $data);
    }







}