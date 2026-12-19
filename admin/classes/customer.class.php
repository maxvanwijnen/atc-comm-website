<?php



class Customer {

	private $_id = '';
	private $_firstName = '';
	private $_lastName = '';
	private $_email = '';
	private $_address = '';
	private $_city = '';
	private $_country = '';
	private $_zipcode = '';
	private $_phoneNumber = '';
	private $_db;
	private $_type;
	private $_synced;

	function __construct($db){
		$this->_db = $db;
	}

	public function setAllFromDB($id) {

		if ($this->_type == 'rt') {
			$table = 'rt_customers';
		}
		elseif ($this->_type == 'lpe') {
			$table = 'lpe_customers';
		}

		$customerQuery = $this->_db -> prepare('SELECT *
		FROM '.$table.' 
		WHERE id = ?');
		//	Run query
		$customerQuery-> execute(array($id));
		$customer = $customerQuery-> fetchAll(PDO::FETCH_ASSOC);
		//print_r($customer);
		foreach ($customer as $key => $value) {

		$this->_firstName = $value['firstName'];
		$this->_lastName = $value['lastName'];
		$this->_email = $value['email'];
		$this->_country = $value['country'];
		$this->_address = $value['address'];
		$this->_zipcode = $value['zipCode'];
		$this->_phoneNumber = $value['phoneNumber'];
		$this->_city = $value['city'];
		$this->_id = $value['id'];
		$this->_synced = $value['synced'];
		
		}
	}


	public function syncToMoneyBird(){


		$customerJson = '
		"firstname":"'.$this->_firstName.'",
		"lastname":"'.$this->_lastName.'",
		"email":"'.$this->_email.'",
		"country":"'.$this->_country.'",
		"address1":"'.$this->_address.'",
		"zipcode":"'.$this->_zipcode.'",
		"phone":"'.$this->_phoneNumber.'",
		"city":"'.$this->_city.'",
		"customer_id":"'.$this->_type.'-'.$this->_id.'-001'.'"';

		//echo $customerJson;
		
		//atc-comm 	
		//account: 159091655122617490
		//token: 7c9fbfd0eb5b5fb2483201e5d92ec7c4584ceb2df03bce5e425ab6bfe3f5b3dc

		/*test*/
		//account: 261768800929580259			
		//token:	700e811daedf56661bc18b1efb79ea1f49ae5658eadcb9c8e4658fd710f65314

		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, 'https://moneybird.com/api/v2/159091655122617490/contacts.json');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"contact\":{\"firstname\":\"Jeannette\",\"lastname\":\"van Wijnen\"}}");
		curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"contact\":{".$customerJson."}}");
		curl_setopt($ch, CURLOPT_POST, 1);

		$headers = array();
		$headers[] = 'Content-Type: application/json';
		$headers[] = 'Authorization: Bearer d3fb470123c7125553a2436cd31304cf7ef435603e5fc95a6311ea99ddca34ff';
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$result = curl_exec($ch);
		if (curl_errno($ch)) {
		    //return 'Error:' . curl_error($ch);
		}
		else{
			
			//return $result;
			if (strpos($result, 'error') !== false) {
    			return '<div class="sync_message sync_failed">'.$result.'</div>';
			}	
			else {
				$this->setSynced('true');
				if($this->updateSynced()){
					return '<div class="sync_message sync_success">Klant successvol naar MoneyBird gesynchroniseerd</div>';
				}
			}

		}
		curl_close($ch);

	}	
	private function getMoneybirdAdministrationId(){
		return '159091655122617490';
	}

	private function getMoneybirdToken(){
		return 'd3fb470123c7125553a2436cd31304cf7ef435603e5fc95a6311ea99ddca34ff';
	}

	private function decodeMoneybirdResponse($result){
		$decoded = json_decode($result, true);
		return is_array($decoded) ? $decoded : array();
	}

	private function formatMoneybirdError($fallbackMessage, $response){
		if (!empty($response['error'])) {
			return $fallbackMessage . ': ' . $response['error'];
		}

		if (!empty($response['data']['error'])) {
			return $fallbackMessage . ': ' . $response['data']['error'];
		}

		if (!empty($response['data']['errors']) && is_array($response['data']['errors'])) {
			return $fallbackMessage . ': ' . json_encode($response['data']['errors']);
		}

		if (!empty($response['body'])) {
			return $fallbackMessage . ': ' . $response['body'];
		}

		return $fallbackMessage;
	}

	private function moneybirdRequest($method, $url, $payload = null){
		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

		if ($payload !== null) {
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
		}

		$headers = array();
		$headers[] = 'Accept: application/json';
		$headers[] = 'Content-Type: application/json';
		$headers[] = 'Authorization: Bearer ' . $this->getMoneybirdToken();
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$result = curl_exec($ch);
		$error = curl_error($ch);
		$statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		return array(
			'success' => empty($error) && $statusCode >= 200 && $statusCode < 300,
			'status_code' => $statusCode,
			'body' => $result,
			'error' => $error,
			'data' => $this->decodeMoneybirdResponse($result)
		);
	}

	private function buildMoneybirdContactPayload($customerId){
		$contact = array(
			'firstname' => $this->_firstName,
			'lastname' => $this->_lastName,
			'country' => $this->_country,
			'address1' => $this->_address,
			'zipcode' => $this->_zipcode,
			'phone' => $this->_phoneNumber,
			'city' => $this->_city,
			'customer_id' => $customerId
		);

		if ($this->_email !== null && trim((string) $this->_email) !== '') {
			$contact['email'] = $this->_email;
		}

		return array(
			'contact' => $contact
		);
	}

	private function findMoneybirdContactByCustomerId($customerId){
		$url = 'https://moneybird.com/api/v2/' . $this->getMoneybirdAdministrationId() . '/contacts/customer_id/' . rawurlencode($customerId) . '.json';
		$response = $this->moneybirdRequest('GET', $url);

		if ($response['success']) {
			return array(
				'success' => true,
				'found' => true,
				'contact' => $response['data']
			);
		}

		if ($response['status_code'] === 404) {
			return array(
				'success' => true,
				'found' => false,
				'contact' => array()
			);
		}

		return array(
			'success' => false,
			'found' => false,
			'message' => $this->formatMoneybirdError('MoneyBird contact ophalen mislukt', $response)
		);
	}

	private function createMoneybirdContactByCustomerId($customerId){
		$url = 'https://moneybird.com/api/v2/' . $this->getMoneybirdAdministrationId() . '/contacts.json';
		$response = $this->moneybirdRequest('POST', $url, $this->buildMoneybirdContactPayload($customerId));

		if ($response['success']) {
			return array(
				'success' => true,
				'contact' => $response['data']
			);
		}

		return array(
			'success' => false,
			'message' => $this->formatMoneybirdError('MoneyBird contact aanmaken mislukt', $response)
		);
	}

	private function updateMoneybirdContact($contactId, $customerId){
		$url = 'https://moneybird.com/api/v2/' . $this->getMoneybirdAdministrationId() . '/contacts/' . rawurlencode($contactId) . '.json';
		$response = $this->moneybirdRequest('PATCH', $url, $this->buildMoneybirdContactPayload($customerId));

		if ($response['success']) {
			return array(
				'success' => true,
				'contact' => $response['data']
			);
		}

		return array(
			'success' => false,
			'message' => $this->formatMoneybirdError('MoneyBird contact bijwerken mislukt', $response)
		);
	}

	private function extractMoneybirdNotes($contact){
		$notes = array();

		if (empty($contact['notes']) || !is_array($contact['notes'])) {
			return $notes;
		}

		foreach ($contact['notes'] as $note) {
			if (is_array($note) && isset($note['note'])) {
				$notes[] = trim($note['note']);
			}
			elseif (is_string($note)) {
				$notes[] = trim($note);
			}
		}

		return $notes;
	}

	private function addMoneybirdContactNote($contactId, $note){
		if (empty($note)) {
			return array('success' => true);
		}

		$url = 'https://moneybird.com/api/v2/' . $this->getMoneybirdAdministrationId() . '/contacts/' . rawurlencode($contactId) . '/notes.json';
		$response = $this->moneybirdRequest('POST', $url, array('note' => array('note' => $note)));

		if ($response['success']) {
			return array('success' => true);
		}

		return array(
			'success' => false,
			'message' => $this->formatMoneybirdError('MoneyBird note toevoegen mislukt', $response)
		);
	}

	public function syncExamCandidateToMoneyBird($customerId, $note = ''){
		$lookupResult = $this->findMoneybirdContactByCustomerId($customerId);
		if (!$lookupResult['success']) {
			return array(
				'success' => false,
				'message' => $lookupResult['message']
			);
		}

		$created = false;
		$updated = false;
		$contact = $lookupResult['contact'];
		$currentNotes = $this->extractMoneybirdNotes($contact);

		if (!$lookupResult['found']) {
			$createResult = $this->createMoneybirdContactByCustomerId($customerId);
			if (!$createResult['success']) {
				return array(
					'success' => false,
					'message' => $createResult['message']
				);
			}

			$contact = $createResult['contact'];
			$currentNotes = $this->extractMoneybirdNotes($contact);
			$created = true;
		}
		else {
			$updateResult = $this->updateMoneybirdContact($contact['id'], $customerId);
			if (!$updateResult['success']) {
				return array(
					'success' => false,
					'message' => $updateResult['message']
				);
			}

			$contact = $updateResult['contact'];
			$updatedNotes = $this->extractMoneybirdNotes($contact);
			if (!empty($updatedNotes)) {
				$currentNotes = $updatedNotes;
			}
			$updated = true;
		}

		$noteAdded = false;
		$noteAlreadyPresent = false;
		if (!empty($note)) {
			if (in_array(trim($note), $currentNotes, true)) {
				$noteAlreadyPresent = true;
			}
			else {
				$noteResult = $this->addMoneybirdContactNote($contact['id'], $note);
				if (!$noteResult['success']) {
					return array(
						'success' => false,
						'message' => $noteResult['message']
					);
				}
				$noteAdded = true;
			}
		}

		if ($created) {
			$message = 'Klant succesvol naar MoneyBird gesynchroniseerd';
		}
		elseif ($updated) {
			$message = 'Klant succesvol bijgewerkt in MoneyBird';
		}
		else {
			$message = 'Klant bestaat al in MoneyBird';
		}
		if ($noteAdded) {
			$message .= ' en examenomschrijving toegevoegd';
		}
		elseif (!empty($note) && $noteAlreadyPresent) {
			$message .= ' met bestaande examenomschrijving';
		}

		return array(
			'success' => true,
			'message' => $message,
			'contact_id' => isset($contact['id']) ? $contact['id'] : '',
			'created' => $created,
			'updated' => $updated,
			'note_added' => $noteAdded,
			'note_already_present' => $noteAlreadyPresent
		);
	}

	public function setId($id){
		$this->_id = $id;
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
	public function setAddress($address){
		$this->_address = $address;
	}
	public function setCity($city){
		$this->_city = $city;
	}
	public function setCountry($country){
		$this->_country = $country;
	}
	public function setZipCode($zipcode){
		$this->_zipcode = $zipcode;
	}
	public function setPhoneNumber($phoneNumber){
		$this->_phoneNumber = $phoneNumber;
	}
	public function setType($type){
		$this->_type = $type;
	}
	public function setSynced($synced){
		$this->_synced = $synced;
	}

	


	public function getId(){
		return $this->_id;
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
	public function getaddress(){
		return $this->_address;
	}
	public function getCity(){
		return $this->_city;
	}
	public function getCountry(){
		return $this->_country;
	}
	public function getZipCode(){
		return $this->_zipcode;
	}
	public function getSynced(){
		return $this->_synced;
	}
	public function getPhoneNumber(){
		return $this->_phoneNumber;
	}
	public function getType(){
		return $this->_type;
	}

	public function updateSynced(){
		if (!empty($this->_type) && !empty($this->_synced) && !empty($this->_id)) {
			$sql = "UPDATE ".$this->_type."_customers SET synced = ? WHERE id = ?";
			$stmt = $this->_db->prepare($sql);
			$stmt->execute(array($this->_synced,$this->_id));
			$affected_rows = $stmt->rowCount();

			if($affected_rows == 1){
				return true;
			}
			else {
				return false;
			}
		}
	}


}
?>