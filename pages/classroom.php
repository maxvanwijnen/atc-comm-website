<?php
if(($_POST['placement_test_send'] ?? '') == 'Login' OR ($_POST['lpe_send'] ?? '') == 'Continue'){

	$usr = 'user7';
	$pwd = 'user7';

	if(isset($_POST['placement_test_send']) AND ($_POST['username'] ?? '') == $usr AND ($_POST['password'] ?? '') == $pwd){
		$msg = '';
		header('Location:https://www.oxfordenglishtesting.com/login');

	}
	else if(isset($_POST['lpe_send']) AND !empty($_POST['prepaidCode'])){
		/**GET CURRENT MEMBER**/
	$lpe_code_info = $db -> prepare('SELECT id,code FROM lpe_customers WHERE code = ?');

	//	Run query
	$lpe_code_info -> execute(array($_POST['prepaidCode'] ?? ''));

	$lpe_code = $lpe_code_info-> fetch(PDO::FETCH_ASSOC);
	$count = $lpe_code_info -> rowCount();

	if($count > 0){
		header('Location:https://app.ilpt.net/sign-up');
	}
	else{
		$msg = 'Prepaidcode niet geldig';
		}

	}

	//return '<div class="loginMessage">'.$msg.'</div>';
    
}
//	<p><a href="ts3server://ts3.creativehosting.nl?port=10029&password=welcome">'.$page_item['rt-training-application']['button_text'].'</a></p>

// Hoofdcontent

echo '<div class="row classroomRow">
	<div class="col-1">&nbsp;</div>
	<div class="col-10 content">
		<ul id="classroom">
			<li>
				<h3>'.$page_item['rt-training-application']['title'].'</h3>
				<h4>Remote RT Training Course</h4>
				<p><a href="http://rt-training.atc-comm.com" target="_BLANK">'.$page_item['rt-training-application']['content'].'</a></p>
			</li>
			<li>
				<h3>'.$page_item['rt-training-sound-files']['title'].'</h3>
				<h4><a href="http://rtaudio.atc-comm.com" target="_BLANK">'.$page_item['rt-training-sound-files']['button_text'].'</a></h4>
				<p><a href="http://rtaudio.atc-comm.com" target="_BLANK">'.$page_item['rt-training-sound-files']['content'].'</a></p>
			</li>
			<li>
				<h3>'.$page_item['language-placement-test']['title'].'</h3>
				<p><a class="fancybox" href="#placement-test-send-window">'.$page_item['language-placement-test']['content'].'</a></p>
			</li>
			<li>
				<h3>'.$page_item['lpe-exam']['title'].'</h3>
				<p><a class="fancybox" href="#lpe-exam-send-window">'.$page_item['lpe-exam']['content'].'</a></p>
			</li>
		</ul>
	</div>
	<div class="col-1">&nbsp;</div>
</div>';

// Login popup

echo '<div id="placement-test-send-window">
		<h3>Please log in to continue</h3>
		<form class="classroom_form" action="'.$base_url.'/'.$language.'/classroom" method="POST" >
			<label>Username</label>
			<input type="text" placeholder="username" name="username">
			<label>Password</label>
			<input type="password" placeholder="password" name="password">

			<input type="submit"  name="placement_test_send" value="Login">
		</form>
	</div>';

// Prepaidcode popup

echo '<div id="lpe-exam-send-window">
		<h3>Enter your prepaidcode to continue</h3>';
echo $msg;
echo '<form class="classroom_form" action="'.$base_url.'/'.$language.'/classroom" method="POST" >
			<label>Prepaidcode</label>
			<input type="text" placeholder="prepaidcode" name="prepaidCode">

			<input type="submit"  name="lpe_send" value="Continue">
		</form>
	</div>';

?>
