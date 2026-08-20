<?php

class FormValidator {
  private $_db;
  private $_firstName;
  private $_lastName;
  private $_email;
  private $_password;

  private $_errorMessages = array();

  public function __construct($db){
    $this->_db = $db;
  }


  public function validateFirstName($firstName){
    if (!empty($firstName)) {
        //Check if string has numbers
        //if(ctype_alpha($firstName)){
        if (ctype_alpha(str_replace(' ', '', $firstName))){
          $this->_firstName = $firstName;
          return true;
          
        }
        else {
          $this->_errorMessages['firstName']['nl'] = 'Voornaam mag alleen letters bevatten';
          $this->_errorMessages['firstName']['en'] = 'Firstname may only contain letters';
          return false;

        }
        
    }
    else {
      $this->_errorMessages['firstName']['nl'] = 'Voornaam is niet ingevuld';
      $this->_errorMessages['firstName']['en'] = 'Firstname may not be empty';
      return false;
    }

  }
  public function validateLastName($lastName){
    if (!empty($lastName)) {
        //Check if string has numbers
        //if(ctype_alpha($lastName)){
        if (ctype_alpha(str_replace(' ', '', $lastName))){
          $this->_lastName = $lastName;
          return true;
          
        }
        else {
          $this->_errorMessages['lastName']['nl'] = 'Achternaam mag alleen letters bevatten';
          $this->_errorMessages['lastName']['en'] = 'Lastname may only contain letters';
          return false;

        }
    }
    else {
      $this->_errorMessages['lastName']['en'] = 'Lastname may not be empty';
      $this->_errorMessages['lastName']['nl'] = 'Achternaam is niet ingevuld';
      return false;
    }

  }
  public function validatePassword($password){
    /*if (!empty($password)) {
        $this->_password = $password;
        return true;
    }
    else {
      $this->_errorMessages['password'] = 'Password may not be empty';
      return false;
    }
    */

    //#### Check it's greater than 6 Characters
    if (strlen($password) < 6) {
        $this->_errorMessages['password'] = 'Password is too short (' . strlen($password) . '), please use 6 characters or more <a class="fancybox" href="#inline1" title="Password Requirements">Read our password policy</a>';
        return false;
    }

    //#### Test password has uppercase and lowercase letters
    if (preg_match("/^(?=.*[a-z])(?=.*[A-Z]).+$/", $password) !== 1) {
        $this->_errorMessages['password'] = 'Password does not contain a mix of uppercase & lowercase characters <a class="fancybox" href="#inline1" title="Password Requirements">Read our password policyy</a>';
        return false;

    }

    //#### Test password has mix of letters and numbers
    if (preg_match("/^((?=.*[a-z])|(?=.*[A-Z]))(?=.*\d).+$/", $password) !== 1) {
      $this->_errorMessages['password'] = 'Password does not contain a mix of letters and numbers <a class="fancybox" href="#inline1" title="Password Requirements">Read our password policy</a>';
      return false;

    }

    //#### Password looks good
    $this->_password = $password;
    return true;

  }
  public function validateEmail($email){
    if (!empty($email)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $this->_firstName = $firstName;
          return true;
        }
        else {
          $this->_errorMessages['email']['en'] = 'Invalid emailaddress';
          $this->_errorMessages['email']['nl'] = 'Ongeldig emailadres';
        }

    }
    else {
      $this->_errorMessages['email']['en'] = 'Email may not be empty';
      $this->_errorMessages['email']['nl'] = 'Email is niet ingevuld';
      return false;
    }

  }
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
}

?>
