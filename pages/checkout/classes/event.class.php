<?php

class Event {
  private $_db;
  private $_start_event;
  private $_end_event;
  private $_title;
  private $_type;
  private $_customer_id;
  private $_flight_rules = null;
  private $_flight_rules_lock = null;
  private $_id;

  private $_errorMessages = array();

  public function __construct($db){
    $this->_db = $db;
  }

  public function setFromDBById($id){
    $query = "SELECT id, start_event, end_event,title, type, customer_id, flight_rules, flight_rules_lock FROM events WHERE id = ?"; 
    $events = $this->_db->prepare($query); 
    $events->execute(array($id)); 

    $event= $events-> fetch(PDO::FETCH_ASSOC);

    $this->_start_event = $event['start_event'];
    $this->_end_event = $event['end_event'];
    $this->_title = $event['title'];
    $this->_type = $event['type'];
    $this->_customer_id = $event['customer_id'];
    $this->_flight_rules = $event['flight_rules'];
    $this->_flight_rules_lock = $event['flight_rules_lock'];
    $this->_id = $event['id'];

  }
  public function remove()
  {
    if (!empty($this->_id)) {
      $query = "DELETE FROM events WHERE id=?";
       $statement = $this->_db->prepare($query);
       $statement->execute(array($this->_id));

    }
    
  }

  public function save($value='')
  {
      if ($this->_flight_rules === null && $this->_flight_rules_lock === null) {
        $query = "
         UPDATE events 
         SET title=:title, start_event=:start_event, end_event=:end_event ,type=:type, customer_id=:customer_id
         WHERE id=:id
        ";
        $statement = $this->_db->prepare($query);
        $statement->execute(
         array(
          ':title'  => $this->_title,
          ':start_event' => $this->_start_event,
          ':end_event' => $this->_end_event,
          ':type' => $this->_type,
          ':customer_id' => $this->_customer_id,
          ':id'   => $this->_id
         )
        );
        return;
      }

      $query = "
       UPDATE events 
       SET title=:title, start_event=:start_event, end_event=:end_event ,type=:type, customer_id=:customer_id, flight_rules=:flight_rules, flight_rules_lock=:flight_rules_lock
       WHERE id=:id
      ";
   $statement = $this->_db->prepare($query);
   $statement->execute(
    array(
     ':title'  => $this->_title,
     ':start_event' => $this->_start_event,
     ':end_event' => $this->_end_event,
     ':type' => $this->_type,
     ':customer_id' => $this->_customer_id,
     ':flight_rules' => $this->_flight_rules,
     ':flight_rules_lock' => $this->_flight_rules_lock,
     ':id'   => $this->_id
    )
   );
  }
  public function insert()
  {
      if ($this->_flight_rules === null && $this->_flight_rules_lock === null) {
        $query = "
         INSERT INTO events
         (title, start_event, end_event,type,customer_id) 
         VALUES (:title, :start_event, :end_event, :type, :customer_id)
         ";
         $statement = $this->_db->prepare($query);
         $statement->execute(
          array(
           ':title'  => $this->_title,
           ':start_event' => $this->_start_event,
           ':end_event' => $this->_end_event,
           ':type' => $this->_type,
           ':customer_id' => $this->_customer_id

          )
         );

         return $this->_db->lastInsertId();
      }

      $query = "
       INSERT INTO events
       (title, start_event, end_event,type,customer_id,flight_rules,flight_rules_lock) 
       VALUES (:title, :start_event, :end_event, :type, :customer_id, :flight_rules, :flight_rules_lock)
       ";
       $statement = $this->_db->prepare($query);
       $statement->execute(
        array(
         ':title'  => $this->_title,
         ':start_event' => $this->_start_event,
         ':end_event' => $this->_end_event,
         ':type' => $this->_type,
         ':customer_id' => $this->_customer_id,
         ':flight_rules' => $this->_flight_rules,
         ':flight_rules_lock' => $this->_flight_rules_lock

        )
       );

       return $this->_db->lastInsertId();


  }
  
  public function setStartEvent($startEvent){
    $this->_start_event = $startEvent;
  }
  public function setEndEvent($endEvent){
    $this->_end_event = $endEvent;
  }
  public function setTitle($title){
    $this->_title = $title;
  }
  public function setType($type){
    $this->_type = $type;
  }
  public function setCustomerId($customerId){
    $this->_customer_id = $customerId;
  }
  public function setFlightRules($flightRules){
    $this->_flight_rules = $flightRules;
  }
  public function setFlightRulesLock($flightRulesLock){
    $this->_flight_rules_lock = $flightRulesLock;
  }

  public function getEndEvent($format = ''){
    if ($format == 'timestamp') {
      $endEvent = strtotime($this->_end_event);
    }
    else if(!empty($format)){
      $endEvent = date($format,strtotime($this->_end_event));
    }
    else{
      $endEvent = $this->_end_event;
    }
    return $endEvent;
  }
  public function getStartEvent($format = ''){
    if ($format == 'timestamp') {
      $startEvent = strtotime($this->_start_event);
    }
    else if(!empty($format)){
      $startEvent = date($format,strtotime($this->_start_event));
    }
    else {
      $startEvent = $this->_start_event;
    }
    return $startEvent;
  }

  public function getTitle(){
    return $this->_title;
  }
  public function getType(){
    return $this->_type;
  }
  public function getCustomerId(){
    return $this->_customer_id;
  }
  public function getFlightRules(){
    return $this->_flight_rules;
  }
  public function getFlightRulesLock(){
    return $this->_flight_rules_lock;
  }
 /*
  public function freeAccount($email) {
    $query = $this->_db->prepare('SELECT count(*) as count FROM users WHERE email = ?');
  	$query->execute(array($email));
  	$users = $query->fetch(PDO::FETCH_ASSOC);
  	if ($users['count'] > 0) {
  		$this->_errorMessages['email'] = 'Emailaddress already registered';
      return false;
  	}
    else {
      return true;
    }
  }





public function getErrorMessages() {
    return  $this->_errorMessages;
 }
 */
}


?>
