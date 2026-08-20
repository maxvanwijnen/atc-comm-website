<?php



class Flightschool {


  private $_db;
  private $_flightSchoolId;
  private $_name;
  private $_phone;
  private $_address;
  private $_city;
  private $_country;
  private $_firstName;
  private $_lastName;
  private $_email;
  private $_password;
  private $_active;
  private $_activationKey;
  private $_activationTime;
  private $_creationTime;





  public function __construct($db){
    $this->_db = $db;
    //$this->_userId = $userId;
     $base_url = 'http://booking-test.atc-comm.com';

  }

  public function setPropertiesFromDB() {
    $userQuery = $this->_db -> prepare('SELECT id,name, phone, address, city, country, first_name, last_name, email, password, active, activation_key, activation_time, creation_time FROM flight_schools WHERE id=?');
    $userQuery -> execute(array($this->_flightSchoolId));
    $user = $userQuery -> fetch(PDO::FETCH_ASSOC);

    $this->_id= $user['id'];
    $this->_name= $user['name'];
    $this->_address = $user['address'];
    $this->_city= $user['city'];
    $this->_country= $user['country'];
    $this->_firstName = $user['first_name'];
    $this->_lastName= $user['last_name'];
    $this->_phone = $user['phone'];
    $this->_email = $user['email'];
    $this->_password= $user['active'];
    $this->_activationKey= $user['activation_key'];
    $this->_activationTime= $user['activation_time'];
    $this->_creationTime= $user['creation_time'];
  }
    public function setProperties($name,$address,$city,$country,$firstName,$lastName,$email,$password) {

    $this->_name = $name;
    $this->_address = $address;
    $this->_city = $city;
    $this->_country = $country;
    $this->_email = $email;
    $this->_firstName = $firstName;
    $this->_lastName = $lastName;
    $this->_password = $password;
  }

  public function save() {

    //$query = 'UPDATE flight_data SET duration = ?, fuel_correction = ?, divert_duration = ?, fuel_taxi = ?, final_reserve_duration = ?, fuel_extra = ? WHERE id= ?';
    $query = 'UPDATE flight_schools set name = ?, address = ?, city = ?, country = ?, email = ?, first_name = ?, last_name = ?,active = ? WHERE id=?';

    $update[] = $this->_name;
    $update[] = $this->_address;
    $update[] = $this->_city;
    $update[] = $this->_country;
    $update[] = $this->_email;
    $update[] = $this->_firstName;
    $update[] = $this->_lastName;
    $update[] = $this->_active;

    $update[] = $this->_flightSchoolId;

    $stmt = $this->_db->prepare($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
      $this->_message = 'Saved succesfully';
      //return true;
    }
    else {
      $this->_message = 'Something went wrong';
     //return false;
    }
  }

  public function emailInDB(){
    $query = 'SELECT count(*) FROM flight_schools WHERE email = ?';
    //$query = 'INSERT INTO users SET password = ?';

    $select[] = $this->_email;

    $stmt = $this->_db-> prepare ($query);
      /* to go
    if($stmt->execute($select))
    {
      $this->_message = 'This email address is already registered';

    }
    else {
      $this->_message = 'Something went wrong';
    }
    */
  }
  public function insertToDB() {

    $query = 'INSERT INTO flight_schools SET name = ?, phone =?, address = ?, city = ?, country = ?, email = ?, password = ?, first_name = ?, last_name = ?,active = ?, activation_key = ?, creation_time = ?';
    
    $update[] = $this->_name;
    $update[] = $this->_phone;
    $update[] = $this->_address;
    $update[] = $this->_city;
    $update[] = $this->_country;
    $update[] = $this->_email;
    $update[] = $this->_password;
    $update[] = $this->_firstName;
    $update[] = $this->_lastName;
    $update[] = $this->_active;
    $activation_id = md5(md5(uniqid()));
    $update[] = $activation_id;
    $update[] = time();

    $stmt = $this->_db-> prepare ($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
     

    
      /**EMAIL to Customer**/
      $customer_mail = new PHPMailer;
      $customer_mail->From = 'info@atc-comm.com';
      $customer_mail->FromName = 'Info';
      $customer_mail->AddAddress($this->_email, $this->_firstName.' '.$this->_lastName);  // Add a recipient
                     // Name is optional

      $customer_mail->IsHTML(true);                                  // Set email format to HTML

      $customer_mail->Subject = 'Welcome to ATC-COMM';
      //$customer_mail->Body    = '<h1>Welcome to ATC-COMM</h1><p>Please activate your account by clicking te link below</p><a href="http://192.168.68.133/activate/'.$id.'/'.$activation_id.'">Activate my account</a>';


      $customer_mail->Body    = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><h1>Welcome to ATC-COMM</h1><p>Dear '.$this->_firstName.' '.$this->_lastName.'</p><p>Please activate your account by clicking the link below</p><a href="http://192.168.68.133/activate/'.$id.'/'.$activation_id.'">Activate my account</a>

      <p>Met vriendelijke groet,<br />
      Richard Meinders<br />
      ATC-Communication</p>
      </div><div style="width:94%; background-color:#f4f4f4; padding:2%; border-radius:4px;"><p>
      <strong>ATC-Comm</strong><br>
      Aviation Communication and ICAO aviation language testing<br>
      JAR training facility RT NL-RTF-301/1<br>
      Dutch Chamber of Commerce Number 0112 1749<br>
      info@atc-comm.com<br>
      www.atc-comm.com<br>
      +31 (0) 514 - 533 755<br>
      +31 (0)6 - 549 11905<br>
      Straatweg 17 8531 PX<br>
      Lemmer The Netherlands<br>
      </p></div>


      <p style="font-size:0.7em;">
      This e-mail and any attachment is intended for the addressee(s) only. If you have received this e-mail by mistake please notify the sender by return e-mail, and delete this e-mail. Unauthorised use, disclosure or copying of this e-mail and any attachment is prohibited. Opinions, conclusions and other information in this message that do not relate to the official business of Air Traffic Control – Communication (ATC-Comm) shall be understood as neither given nor endorsed by it. ATC-Comm shall not be liable for the incorrect or incomplete transmission of this e-mail or any attachment, nor responsible for any delay in receipt.
      </p>
      ';




      $customer_mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

      if(!$customer_mail->Send()) {
         echo 'Message could not be sent.';
         echo 'Mailer Error: ' . $customer_mail->ErrorInfo;
         exit;
      }
      else {
        $this->_message = 'Your account was created succesfully<br>An activation email has been sent to your emailaddress';
        return true;
      }


      /**EMAIL to atc-comm**/
      $atc_mail = new PHPMailer;
      $atc_mail->From = 'info@atc-comm.com';
      $atc_mail->FromName = 'Info';
      $atc_mail->AddAddress('maxvanwijnen@gmail.com', 'Max van Wijnen');  // Add a recipient
      $atc_mail->AddAddress('info@atc-comm.com', 'Richard Meinders');  // Add a recipient
                     // Name is optional

      $atc_mail->IsHTML(true);                                  // Set email format to HTML

      $atc_mail->Subject = 'Nieuwe aanmelding ontvangen | RTAudio';
      $atc_mail->Body    = '<h1>Nieuwe vliegschool</h1><p>Een nieuwe klant heeft zich aangemeld voor bij bij booking-test.atc-comm.com</p>';
      $atc_mail->AltBody = 'Een nieuwe vliegschool heeft zich aangemeld voor booking-test.atc-comm.com in om dit account te activeren';

      if(!$atc_mail->Send()) {
         echo 'Message could not be sent.';
         echo 'Mailer Error: ' . $customer_mail->ErrorInfo;
         exit;
      }
  

    }
    else {
      $this->_message = 'Something went wrong';
    }
  }

  public function activate($hashedActivationKey){

    if(empty($this->_flightSchoolId)) {
      return 'User not set correctly';
    }
    else if (empty($this->_activationKey)) {
      return 'Activation Key is not set for this account';

    }
    else if($this->_activationKey == '12344321'){
      return 'Account already activated';
    }
    else {
      $query = 'UPDATE flight_schools SET active = ?, activation_key = ?, activation_time = ? WHERE id = ? AND activation_key = ? AND active = 0';
      //$query = 'INSERT INTO users SET password = ?';

      $update[] = 1;
      $update[] = '12344321';
      $update[] = time();
      $update[] = $this->_flightSchoolId;
      $update[] = $this->_activationKey;
      

      $stmt = $this->_db-> prepare ($query);

      if($stmt->execute($update))
      {
        if($stmt->rowCount()>0){
          $_SESSION['message_account'] = 'Your account has been activated';
          $_SESSION['good_bad_message'] = 'good';
          return true;
        }
        else {
          $_SESSION['message_account'] = 'Account has already been activated';
          $_SESSION['good_bad_message'] = 'bad';
          return true;
        }
      }
      else
      {
        $_SESSION['message_account'] = 'Something went wrong';
        $_SESSION['good_bad_message'] = 'bad';
        return false;
      }

    }
    
  }


  public function setFlightSchoolId($flightSchoolId){
    $this->_flightSchoolId = $flightSchoolId;
  }
  public function setName($name){
    $this->_name = $name;
  }
  public function setPhone($phone){
    $this->_phone = $phone;
  }
  public function setCity($city){
    $this->_city = $city;
  }
  public function setCountry($country){
    $this->_country = $country;
  }
  public function setAddress($address){
    $this->_address = $address;
  }
  public function setFirstName($firstName){
    $this->_firstName = $firstName;
  }
  public function setLastName($lastName){
    $this->_lastName = $lastName;
  }
  public function setEmail($email){
    $this->_email = $email;
  }
    public function setPassword($password){
    $this->_password = $password;
  }
  public function setActive($active){
    $this->_active = $active;
  }
  public function seActivationKey($activationKey){
    $this->_activationKey = $activationKey;
  }
 

  public function getFlightSchoolId(){
    return $this->_flightSchoolId;
  }
  public function getName(){
    return $this->_name;
  }
  public function getPhone(){
    return $this->_phone;
  }
  public function getCity(){
    return $this->_city;
  }
  public function getAddress(){
    return $this->_address;
  }
  public function getCountry(){
    return $this->_country;
  }
  public function getFirstName(){
    return $this->_firstName;
  }
  public function getLastName(){
    return $this->_lastName;
  }
  public function getEmail(){
    return $this->_email;
  }
  public function getPassword(){
    return $this->_password;
  }
  public function getActive(){
    return $this->_active;
  }
  public function getActivationKey(){
    return $this->_activationKey;
  }
  

}

 ?>
