<?php	

	@header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
	@header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
	@header("Cache-Control: no-store, no-cache, must-revalidate");
	@header("Cache-Control: post-check=0, pre-check=0", false);
	@header("Pragma: no-cache");
	@header("Access-Control-Allow-Origin: *");
	
	session_start();	
	$path = substr(__FILE__, 0, strlen(__FILE__)-strlen("counter.php"));	
	$fileName = "counter_data.txt";
	$filePath = $path.$fileName;
	
	$content = 0;
	If(ISSET($_SESSION["counted"])) {
		$content = intval(file_get_contents("./".$fileName));		
	} else {	
		$count = intval(file_get_contents("./".$fileName));	
		$fp = fopen($filePath, "w");				
		if($count == 0) {
			$num = "0";
		} else {
			$num = "1";
		}
		//echo "new count: \"".$num."\" from path: \"".$filePath."\"<br>";	
		$num = intval($count);
		if($num == 0) {
			$num = 1;
		} else {
			$num = $num + 1;
		}
		$content = "".$num."";
		echo "new content: \"".$content."\"";
		if (flock($fp, LOCK_EX)) {	
			fwrite($fp, $content);
			fflush($fp);
			flock($fp, LOCK_UN);  
		}
		fclose($fp);
		$_SESSION["counted"] = true;
	}
	echo "{count:".$content."}";

?>