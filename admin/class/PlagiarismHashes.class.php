<?php
use Edugpt\Utils\StringUtils;
use Edugpt\PlagiarismDetector\PlagiarismFinder;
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

        $sql = "SELECT
	messages.created_at as created_at, 
	plagiarism_hashes.text_hash as text_hash
FROM
	plagiarism_hashes
	INNER JOIN
	messages
	ON 
		plagiarism_hashes.message_id = messages.id WHERE text_hash IN ($placeholders)";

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

    public function fillFromMessage($message) {
        try {
            $finder =  new PlagiarismFinder($message->content);
            $finder->processSentences();
            foreach($finder->getSentences() as $sentence) {

                if(strlen($sentence) < 20) {
                    //if the string is too short we are not going to log it in the DB
                    continue;
                }

                $data = [];
                $data['text'] = $sentence;
                $data['text_hash'] = StringUtils::eduGPTHash($sentence);
                $data['message_id'] = $message->id;
            }

            $this->insertRecord($this->table, $data);
        } catch(Throwable $t) {
            //ignore the duplicates
        }

    }

    public function largestMessageIdIndexed() {
        $sql = "SELECT MAX(message_id) AS largest_message_id FROM `{$this->table}`";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        $results = $stmt->fetch(PDO::FETCH_ASSOC);  // fetch the result as an associative array

        return $results ? $results['largest_message_id'] : null;  // return the specific column value or null if no results
    }




}