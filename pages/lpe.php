<?php

if($language == 'nl') {
    $lpePreparationButton = strtoupper('LPE voorbereidingscursus boeken');
    $lpePlacementTestButton = strtoupper('LPE placementtest boeken');
}
else {
    $lpePreparationButton = 'Book the LPE preparationcourse';
    $lpePlacementTestButton = 'Book the LPE placementtest';

}

//<a href="'.$base_url.'/website/enrolmentForms/lpeRegister.php?type=lpe&lang='.$language.'" class="fancybox fancybox.iframe lpeRegisterButton">'.$page_item['lpe-exam']['button_text'].'</a>
echo '<div class="row content-row" id="lpe-exam">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3>'.strtoupper($page_item['lpe-exam']['title'] ?? 'LPE EXAM').'</h3>
	<div class="content">
			'.($page_item['lpe-exam']['content'] ?? 'Content not available.').'

			<a href="https://checkout.atc-comm.com/lpe-exam" class="lpeRegisterButton">'.($page_item['lpe-exam']['button_text'] ?? '').'</a>
	</div>
	
		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row on-site-group content-row" id="on-site-group">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
		<div class="row">
			<div class="col-8">
				<h3>'.strtoupper($page_item['on-site-group']['title'] ?? 'ON SITE GROUP EXAM').'</h3>
				<div class="content">'.($page_item['on-site-group']['content'] ?? 'Content not available.').'</div>
				<a class="fancybox" href="#group_window_inline">'.($page_item['on-site-group']['button_text'] ?? '').'</a>
			</div>
			<div class="col-4">
				<a class="fancybox" href="#group_window_inline">'.($page_item['on-site-group']['button_text'] ?? '').'</a>
			</div>
		</div>
	</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row content-row" id="placement-test" >
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3>'.strtoupper($page_item['placement-test']['title'] ?? 'PLACEMENT TEST').'</h3>
	<div class="content">'.($page_item['placement-test']['content'] ?? 'Content not available.').'</div>
	<a href="https://checkout.atc-comm.com/lpe-placement-test" class="lpeRegisterButton">'.$lpePlacementTestButton.'</a>
	
		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row lpe-exam-tips-row content-row" id="exam-tips">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3>LPE EXAM TIPS</h3>
	<div class="content">
		'.($page_item['exam-tips']['content'] ?? 'Content not available.').'	
	</div>
	
		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row content-row" id="aviation-language-training" >
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3>'.strtoupper($page_item['aviation-language-training']['title'] ?? 'AVIATION LANGUAGE TRAINING').'</h3>
	<div class="content">'.($page_item['aviation-language-training']['content'] ?? 'Content not available.').'</div>
	
		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row content-row online-preperation-course-row" id="online-preperation-course">
	<div class="col-1">&nbsp;</div>
	<div class="col-10" >
	<h3>'.strtoupper($page_item['online-preperation-course']['title'] ?? 'ONLINE PREPARATION COURSE').'</h3>
	<div class="content">
	'.($page_item['online-preperation-course']['content'] ?? 'Content not available.').'
	<a href="https://checkout.atc-comm.com/lpe-preparation-course" class="lpeRegisterButton">'.$lpePreparationButton.'</a>
	</div>
	
		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div id="group_window_inline">
		<h3>LPE EXAM GROUP</h3>
		<form class="free_demo_form" action="'.$base_url.'/lpe" method="POST" >
		    <div class="g-recaptcha" data-sitekey="Y4YOqvV63oCyl8CCbMY47iRJ0"></div>
			<label>Firstname</label>
			<input type="text" placeholder="Firstname" name="firstname">
			<label>Lastname</label>
			<input type="text" placeholder="Lastname" name="lastname">			
			<label>Email</label>
			<input type="text" placeholder="email" name="email">
			<label>Bericht</label>
			<textarea name="content"></textarea>
			
			<input type="submit"  name="group_exam" value="SEND">
		</form>
	
	</div>

';
?>