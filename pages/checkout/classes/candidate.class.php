<?php



class Candidate {


  private $_db;
  private $_flightSchoolId;
  private $_first_name;
  private $_last_name;
  private $_dob;
  private $_id;
  private $_startTime;
  private $_endTime;
  private $_email;
  private $_country;
  private $_city;
  private $_phone;
  private $_zipCode;
  private $_address;



  public function __construct($db){
    $this->_db = $db;
    //$this->_userId = $userId;
     $base_url = 'http://192.168.68.133';

  }

  public function setPropertiesFromDB() {
    $userQuery = $this->_db -> prepare('SELECT id, first_name, last_name, dob, flight_school_id FROM flight_school_customers WHERE id=?');
    $userQuery -> execute(array($this->_id));
    $user = $userQuery -> fetch(PDO::FETCH_ASSOC);

    $this->_id= $user['id'];
    $this->_first_name= $user['first_name'];
    $this->_last_name= $user['last_name'];
    $this->_dob = $user['dob'];
    $this->_flightSchoolId = $user['flight_school_id'];
   
  }

    public function setProperties($first_name,$last_name,$dob,$flightSchoolId) {

    $this->_first_name = $first_name;
    $this->_last_name = $last_name;
    $this->_dob = $dob;
    $this->_flightSchoolId = $flightSchoolId;
  }

  public function save() {

    //$query = 'UPDATE flight_data SET duration = ?, fuel_correction = ?, divert_duration = ?, fuel_taxi = ?, final_reserve_duration = ?, fuel_extra = ? WHERE id= ?';
    $query = 'UPDATE flight_school_customers set first_name = ?, last_name = ?, dob = ?, flight_school_id WHERE id=?';

    $update[] = $this->_first_name;
    $update[] = $this->_last_name;
    $update[] = $this->_dob;
    $update[] = $this->_flightSchoolId;
    $update[] = $this->_id;

    $stmt = $this->_db->prepare($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
      $this->_message = 'Candidate updated succesfully';
      //return $message;
    }
    else {
      $this->_message = 'Something went wrong';
    }
  }

  
  public function insertToDB() {

    $query = 'INSERT INTO flight_school_customers SET first_name = ?, last_name = ?, dob =?, flight_school_id = ?';
    
    $update[] = $this->_first_name;
    $update[] = $this->_last_name;
    $update[] = $this->_dob;
    $update[] = $this->_flightSchoolId;

    $stmt = $this->_db-> prepare ($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
    }
    else {
      $this->_message = 'Something went wrong';
    }
  }

  


  public function setFlightSchoolId($flightSchoolId){
    $this->_flightSchoolId = $flightSchoolId;
  }
  public function setFirstName($first_name){
    $this->_first_name = $first_name;
  }
  public function setLastName($last_name){
    $this->_last_name = $last_name;
  }
  public function setEmail($email){
    $this->_email = $email;
  }
  public function setCountry($country){
    $this->_country = $country;
  }
  public function setCity($city){
    $this->_city = $city;
  }
  public function setPhone($phone){
    $this->_phone = $phone;
  }
  public function setDob($dob){
    $this->_dob = $dob;
  }
  public function setId($id){
    $this->_id = $id;
  }
  public function setStartTime($startTime){
    $this->_startTime = $startTime;
    $this->_endTime = $startTime+1800;
  }


  public function getFlightSchoolId(){
    return $this->_flightSchoolId;
  }
  public function getFirstName(){
    return $this->_first_name;
  }
  public function getLastName(){
    return $this->_last_name;
  }
  public function getFullName(){
    return $this->_first_name . ' ' . $this->_last_name;
  }
  public function getEmail(){
    return $this->_email;
  }
  public function getZipCode(){
    return $this->_zipCode;
  }
  public function getAddress(){
    return $this->_address;
  }
  public function getCountry(){
    return $this->_country;
  }
  public function getCity(){
    return $this->_city;
  }
  public function getPhone(){
    return $this->_phone;
  }
  public function getDob($format = ''){
    if ($format == 'd-m-Y') {
      return date("d-m-Y", strtotime($this->_dob));
    }
    else {
      return $this->_dob;
    }
  }
  public function getId(){
    return $this->_id;
  }
  public function getStartTime($format = ''){
      
       if (!empty($format)) {
          return date($format, $this->_startTime);
       }
       else {
          return $this->_startTime;
       }
  }
  public function getEndTime($format = ''){
     
      if (!empty($format)) {
          return date($format, $this->_endTime);
       }
       else {
          return $this->_endTime;
       }
  }
  

}

 ?>
