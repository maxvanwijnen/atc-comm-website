<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}

//Delete Faq item
if(isset($_GET['object'])){
	$sql = "DELETE FROM faq WHERE id = ?";

		$stmt = $db->prepare($sql);
		$stmt->execute(array($_GET['object'] ?? ''));

		$affected_rows = $stmt->rowCount();


		if($affected_rows == 1){
			echo '<span class="actionMessage goodMessage">Vraag verwijderd</span>';
		}
}

/**GET LPE FROM DB**/
$faqQuery = $db -> prepare('SELECT id,question,answer,category,language FROM faq WHERE language =?');
//	Run query
$faqQuery-> execute(array($_GET['lang'] ?? ''));
$faq = $faqQuery-> fetchAll(PDO::FETCH_ASSOC);


if(isset($_POST['save'])){
	//Create new entry
	if(empty($_POST['id'])){
		$sql = "INSERT INTO faq SET language = ?,
				category = ?,
				question = ?,
				answer = ?";


		$stmt = $db->prepare($sql);
		$stmt->execute(array($_POST['language'] ?? '',$_POST['category'] ?? '',$_POST['question'] ?? '',$_POST['answer'] ?? ''));

		$Lastid = $db->lastInsertId();
		$affected_rows = $stmt->rowCount();

		if($affected_rows == 1){
			echo '<span class="actionMessage goodMessage">Vraag aangemaakt</span>';
			$_GET['item'] = $Lastid;
		}


	}
	//Update existing
	else {
		$sql = "UPDATE faq SET language = ?,
				category = ?,
				question = ?,
				answer = ?
				WHERE id = ?";


		$stmt = $db->prepare($sql);
		$stmt->execute(array($_POST['language'] ?? '',$_POST['category'] ?? '',$_POST['question'] ?? '',$_POST['answer'] ?? '',$_POST['id'] ?? ''));
		$affected_rows = $stmt->rowCount();

		if($affected_rows == 1){
			echo '<span class="actionMessage goodMessage">Vraag opgeslagen</span>';
		}
	}

}



if(isset($_GET['item'])){

	/**GET LPE-ITEMS FROM DB**/
	$questionQuery = $db -> prepare('SELECT id,language,category,question,answer FROM faq WHERE id =?');
	//	Run query
	$questionQuery-> execute(array($_GET['item']));
	$question = $questionQuery-> fetch(PDO::FETCH_ASSOC);

	echo '<div class="row>"><a class="blueButton" href="'.$base_url.'/website/admin/login.php?page=faqEditor&lang='.$_GET['lang'].'">Terug</a>';
	echo '<div class="editorAreaCenter">';
	//print_r($pageItems);
	echo '<form class="editorForm"  method="POST" action="'.$base_url.'/website/admin/login.php?page=faqEditor&lang='.$_GET['lang'].'&item='.$_GET['item'].'">
	<ul>
		<li>
			<label>Language</label>
			<input type="text" name="language" value="'.$question['language'].'">
			<input type="hidden" name="id" value="'.$question['id'].'">
		</li><li>
			<label>Category</label>
			<input type="text" name="category" value="'.$question['category'].'">
		</li><li>
				<label>Question</label>
				<input type="text" name="question" value="'.$question['question'].'">
		</li><li>
				<label>Answer</label>
			<textarea name="answer">'.$question['answer'].'</textarea>
		</li><li>
			<input type="submit" value="Opslaan" name="save">
			<input type="button" value="Verwijderen" name="deleteCustomer" class="delete" onClick="confirmDeleteFaq('.$question['id'].',\'faqEditor\')">
		</li>
	</ul>
			</form>
			';
	echo '</div>';

}
else {


		echo '<a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a>';
		echo '<a href="'.$base_url.'/website/admin/login.php?page=faqEditor&lang=nl" class="blueButton">NL</a><a href="'.$base_url.'/website/admin/login.php?page=faqEditor&lang=en" class="blueButton">EN</a><a href="'.$base_url.'/website/admin/login.php?page=faqEditor&item=new" class="blueButton">Nieuw</a>';
		echo '<table class="faq">
		<tr><th>Question</th><th>Category</th><th>Language</th></tr>';
		foreach ($faq as $key => $faqItem) {
		echo '<tr>
				<td><a href="'.$base_url.'/website/admin/login.php?page=faqEditor&item='.$faqItem['id'].'">'.$faqItem['question'].'</a></td><td>'.$faqItem['category'].'</td><td>'.$faqItem['language'].'</td>
			</tr>';
		}
		echo '</table>';


}


?>
