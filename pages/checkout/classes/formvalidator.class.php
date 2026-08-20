<?php

class FormValidator {
  private $_db;
  private $_firstName;
  private $_lastName;
  private $_email;
  private $_password;
  private $_name;


  private $_errorMessages = array();

  public function __construct($db){
    $this->_db = $db;
  }

  

  public function validateFirstName($firstName){
    if (!empty($firstName)) {
        $this->_firstName = $firstName;
        return true;
    }
    else {
      $this->_errorMessages['firstName'] = 'Firstname may not be empty';
      return false;
    }

  }
  public function validateLastName($lastName){
    if (!empty($lastName)) {
        $this->_lastName = $lastName;
        return true;
    }
    else {
      $this->_errorMessages['lastName'] = 'Lastname may not be empty';
      return false;
    }

  }
  public function validateName($name){
    if (!empty($name)) {
        $this->_name = $name;
        return true;
    }
    else {
      $this->_errorMessages['name'] = 'Company name may not be empty';
      return false;
    }

  }
  public function validatePassword($password,$password2){
    /*if (!empty($password)) {
        $this->_password = $password;
        return true;
    }
    else {
      $this->_errorMessages['password'] = 'Password may not be empty';
      return false;
    }
    */
    if ($password != $password2) {
        $this->_errorMessages['password'] = 'Passwords do not match. Please try again';
        return false;
    }

    //#### Check it's greater than 6 Characters
    if (strlen($password) < 6) {
        $this->_errorMessages['password'] = 'Password is too short (' . strlen($password) . '), please use 6 characters or more.';
        return false;
    }

    //#### Test password has uppercase and lowercase letters
   /* if (preg_match("/^(?=.*[a-z])(?=.*[A-Z]).+$/", $password) !== 1) {
        $this->_errorMessages['password'] = 'Password does not contain a mix of uppercase & lowercase characters.';
        return false;

    }
  */
    //#### Test password has mix of letters and numbers
    if (preg_match("/^((?=.*[a-z])|(?=.*[A-Z]))(?=.*\d).+$/", $password) !== 1) {
      $this->_errorMessages['password'] = 'Password does not contain a mix of letters and numbers.';
      return false;

    }

    //#### Password looks good
    $this->_password = $password;
    return true;

  }
  public function validateEmail($email){
    if (!empty($email)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
          return true;
        }
        else {
          $this->_errorMessages['email'] = 'Invalid email address';
        }

    }
    else {
      $this->_errorMessages['email'] = 'Email may not be empty';
      return false;
    }

  }
  public function availableAccount($email) {
    $query = $this->_db->prepare('SELECT count(*) as count FROM flight_schools WHERE email = ?');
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
}

?>
