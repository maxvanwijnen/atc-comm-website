<?php

/**GET MENU INfO FROM DB**/
$faqQuery = $db -> prepare('SELECT id,question,answer,category,language FROM faq where language =?');
 
 //	Run query
$faqQuery-> execute(array($language));

$faq = $faqQuery-> fetchAll(PDO::FETCH_ASSOC);

echo '
<div class="row topper">
<div class="col-1">&nbsp;</div>
<div class="col-7" >
		<ul id="home_info">
			<li>
				<h3><img src="'.$website.'/website/images/icon/icon_tower_blue_small.png" alt="tower">'.$page_item['rt-training']['title'].'</h3>
				'.$page_item['rt-training']['content'].'
				<a href="'.$base_url.'/rt-training/'.$language.'">'.$page_item['rt-training']['button_text'].'</a>
			</li>
			<li>
				<h3><img src="'.$website.'/website/images/icon/icon_tower_blue_small.png" alt="tower">'.$page_item['lpe-exam']['title'].'</h3>
				'.$page_item['lpe-exam']['content'].'
				<a href="'.$base_url.'/lpe/'.$language.'/#lpe-exam">'.$page_item['lpe-exam']['button_text'].'</a>
			</li>
			<li>
				<h3><img src="'.$website.'/website/images/icon/icon_tower_blue_small.png" alt="tower">'.$page_item['english-screening']['title'].'</h3>
				'.$page_item['english-screening']['content'].'
				<a href="'.$base_url.'/lpe/'.$language.'/#aviation-language-training">'.$page_item['english-screening']['button_text'].'</a>
			</li>
		</ul>
	
</div>

<div class="col-3">
<div class="fb-page" data-href="https://www.facebook.com/ATC-COMM-Aviation-Communication-181436028533599/" data-tabs="timeline" data-width="400" data-height="600" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="false" style="margin-top:10px;"></div>
</div>
<div class="col-1">&nbsp;</div>
</div>';
echo '<div class="row faq_row">
<div class="col-1">&nbsp;</div>
<div class="col-10">
<h3>FAQ</h3>
<ul class="faq_list">
<li><h4>RT Courses</h4></li>';
foreach($faq as $faq_rt){
	if($faq_rt['category'] == 'rt-courses'){
		echo '<li><span class="toggler">'.$faq_rt['question'].'</span><p>'.$faq_rt['answer'].'</p></li>';
	}
}
echo '

</ul>
<ul class="faq_list">
<li><h4>LPE exam</h4></li>';
foreach($faq as $faq_lpe){
	if($faq_lpe['category'] == 'lpe-exam'){
		echo '<li><span class="toggler">'.$faq_lpe['question'].'</span><p>'.$faq_lpe['answer'].'</p></li>';
	}
}
echo '</ul>
</div>
<div class="col-1">&nbsp;</div>
</div>';



?>