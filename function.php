<?php
function bloginfo($cmd) {
	if($cmd == 'url') {
		if(defined('INDEX') && INDEX == 1) {
			echo '.';
		}else{
			echo '..';
		}
	}
}
?>