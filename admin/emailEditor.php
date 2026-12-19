<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}

if(empty($_GET['item'])){
	$_GET['item'] = '1';
}



if(isset($_POST['save'])){
	$sql = "UPDATE mails SET content = ?,
				subject = ?
				WHERE id = ?";

	$stmt = $db->prepare($sql);
	$stmt->execute(array($_POST['content'],$_POST['subject'],$_POST['id']));
	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		echo '<span class="actionMessage goodMessage">Pagina opgeslagen</span>';
	}
}


/**Query to create menu **/
/**GET LPE-ITEMS FROM DB **/
$mailItemsQuery = $db -> prepare('SELECT id,name,type FROM mails');
//	Run query
$mailItemsQuery-> execute(array());
$mailItems = $mailItemsQuery-> fetchAll(PDO::FETCH_ASSOC);

$menuItems = '';
foreach ($mailItems as $key => $item) {
	$menuItems .= '<li><a href="'.$base_url.'/website/admin/login.php?page=emails&lang='.$_GET['lang'].'&item='.$item['id'].'">'.$item['name'].'</a></li>';
}
echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a></div>';
//echo '<a href="'.$base_url.'/website/admin/login.php?page=mailEditor&lang=nl" class="blueButton">NL</a><a href="'.$base_url.'/website/admin/login.php?page=pageEditorRT&lang=en" class="blueButton">EN</a></div>';
echo '<ul class="verticalMenu">
	<li><strong>'.($lpe['name'] ?? 'Email Editor').'</strong></li>
	'.$menuItems.'
</ul>';


if(isset($_GET['item'])){

	/**Query to show items in editor**/
	/**GET LPE-ITEMS FROM DB**/
	$emailQuery = $db -> prepare('SELECT id,type,name,content,subject FROM mails WHERE id =?');
	//	Run query
	$emailQuery-> execute(array($_GET['item']));
	$email = $emailQuery-> fetch(PDO::FETCH_ASSOC);




	echo '<div class="editorArea">';
	//print_r($pageItems);
	echo '<form class="editorForm" method="POST" action="'.$base_url.'/website/admin/login.php?page=emails&item='.$_GET['item'].'">
	<ul>
		<li>
			<label>Email</label>
			<input type="text" name="name" value="'.$email['name'].'" disabled>
			<label>Soort Email</label>
			<input type="text" name="type" value="'.$email['type'].'" disabled>
			<label>Onderwerp</label>
			<input type="text" name="subject" value="'.$email['subject'].'">
			<input type="hidden" name="id" value="'.$email['id'].'">
		</li><li>
				<label>Bericht</label>
			<textarea id="editor1" name="content">'.$email['content'].'</textarea>
		</li>
		<li>
<input type="submit" value="Opslaan" name="save">
		</li>
	</ul>
			</form>';
	echo '</div>

	';
}

?>
<script>
 CKEDITOR.replace( 'editor1', {
    customConfig: '/custom/ckeditor_config.js'
});
 </script>
