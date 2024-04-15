<?php
require_once realpath(dirname(__FILE__)) . "/Action.class.php";
class Models extends Action{
	public function __construct(){
		parent::__construct('models'); 
	}

    public function getList(?string $order = NULL, int $limit = 999999) {
        return $this->query("SELECT * FROM $this->table ORDER BY id ASC LIMIT $limit");
    }


    
    public function getMaxOrder() {
        return $this->query("SELECT MAX(id) AS max_order FROM $this->table")->Fetch();
    }


}