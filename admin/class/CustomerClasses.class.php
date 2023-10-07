<?php
require_once realpath(dirname(__FILE__)) . "/Action.class.php";

class CustomerClasses extends Action {

    public function __construct() {
        parent::__construct('customer_classes'); // Assuming you have a table called 'customer_classes'
    }

    public function getClassesByCustomerId(int $customerId) {
        return $this->query("
            SELECT 
    grade_levels.grade_name, 
    customer_classes.customer_id, 
    subjects.subject_name, 
    methodologies.methodology_name, 
    language_varieties.variety_name, 
    platforms.platform_name
FROM 
    customer_classes
INNER JOIN grade_levels 
    ON customer_classes.grade_id = grade_levels.grade_id
INNER JOIN language_varieties 
    ON customer_classes.variety_id = language_varieties.variety_id
INNER JOIN methodologies 
    ON customer_classes.methodology_id = methodologies.methodology_id
INNER JOIN subjects 
    ON customer_classes.subject_id = subjects.subject_id
INNER JOIN platforms 
    ON customer_classes.platform_id = platforms.platform_id
WHERE 
    customer_classes.id = $customerId;
        ")->fetchAll();
    }

    public function getGradeLevels() {
        return $this->query("SELECT * FROM grade_levels")->fetchAll();
    }

    public function getSubjects() {
        return $this->query("SELECT * FROM subjects")->fetchAll();
    }

    public function getLanguageVarieties() {
        return $this->query("SELECT * FROM language_varieties")->fetchAll();
    }

    public function getPlatforms() {
        return $this->query("SELECT * FROM platforms")->fetchAll();
    }

    public function getMethodologies() {
        return $this->query("SELECT * FROM methodologies")->fetchAll();
    }
}
