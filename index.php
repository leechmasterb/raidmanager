<?php
@header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
@header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
@header("Cache-Control: no-store, no-cache, must-revalidate");
@header("Cache-Control: post-check=0, pre-check=0", false);
@header("Pragma: no-cache");
@header("Access-Control-Allow-Origin: *");

error_reporting(E_ALL);

function getUrl() {
    return "http://raidmanager.leechlabs.org";
}

function getBaseFolder() {
    
    
}

function d($str) {
    // echo "".$str."<br><br>";
}

d("hello php");

function getProtocol() {
    $protocol = null;
    if (	isset($_SERVER['HTTPS']) &&
        ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
        isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
        $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
            $protocol = 'https://';
        } else {
            $protocol = 'http://';
        }
        return $protocol;
}

function getIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function isLocal() {
    $hostName = getIp();
    if(str_contains($hostName, "192.168.31.129") || str_contains($hostName, "localhost") || str_contains($hostName, "127.0.0.1")) {
        return true;
    }
    return false;
}

function checkModificationDate($dir, $lastTime){
    $ffs = scandir($dir);
    $i = 0;
    foreach ( $ffs as $ff ){
        if ( $ff != '.' && $ff != '..' ){
            if ( strlen($ff)>=5 ) {
                if ( substr($ff, -4)) {
                    $list[] = $ff;
                    //echo dirname($ff) . $ff . "<br/>";
                    $path = $dir.'/'.$ff;
                    $fileDate= date("F d Y H:i:s.",   filemtime($path));
                    $time = (int)(strtotime($fileDate));
                    //echo $path."Last modified: ".$time."<br/>";
                    if(str_contains($path, "css_cache_") || str_contains($path, "js_cache_") || str_contains($path, "time_cache.txt")) {
                        //echo "skip file: \"".$path."\"<br/>";
                    } else {
                        if($time > $lastTime) {
                            $lastTime = $time;
                            //echo "newer file: ".$path."Last modified: ".$time."<br/>";
                            //echo $time."<br/>";
                        }
                    }
                }
            }
            if( is_dir($dir.'/'.$ff) )
                $lastTime = checkModificationDate($dir.'/'.$ff, $lastTime);
        }
    }
    return $lastTime;
}

function getFilePath($dir, $fileName){
    $ffs = scandir($dir);
    $i = 0;
    foreach ( $ffs as $ff ){
        if ( $ff != '.' && $ff != '..' ){
            if ( strlen($ff)>=5 ) {
                if ( substr($ff, -4)) {
                    $list[] = $ff;
                    //echo dirname($ff) . $ff . "<br/>";
                    $path = $dir.'/'.$ff;
                    if((str_contains($path, $fileName) && $fileName != "") ||  $fileName == $ff) {
                        //echo "found inner: ".$path." fileName: ".$fileName."</br>";
                        return $path;
                    }
                }
            }
            $result = null;
            if( is_dir($dir.'/'.$ff) )
                $result = getFilePath($dir.'/'.$ff, $fileName);
                if($result != null) {
                    //echo "found within loop: ".$result." fileName: ".$fileName."</br>";
                    return $result;
                }
        }
    }
    return null;
}

function getDirContents($dir){
    $results = array();
    $files = scandir($dir);
    foreach($files as $key => $value){
        if(!is_dir($dir. DIRECTORY_SEPARATOR .$value)){
            $results[] = $value;
        } else if(is_dir($dir. DIRECTORY_SEPARATOR .$value)) {
            $results[] = $value;
            getDirContents($dir. DIRECTORY_SEPARATOR .$value);
        }
    }
}

function readLines($textFilePath) {
    d("readLines: \"".$textFilePath."\"");
    
    $newPath =$textFilePath;
    
    if(str_starts_with($textFilePath, "http:") || str_starts_with($textFilePath, "https:")) {
        if(str_starts_with($textFilePath, "http://turdjs.leechlabs.org") || str_starts_with($textFilePath, "https://turdjs.leechlabs.org")) {
            $baseUrl = "/home/spceza0n0o4t/public_html/turdjs";
            $strNew = str_replace("http://turdjs.leechlabs.org", $baseUrl, $textFilePath);
            $strNew = str_replace("https://turdjs.leechlabs.org", $baseUrl, $strNew);
            $newPath = $strNew;
        } else {
            $newPath = $textFilePath;
        }
    }
    d("readLines newPath: \"".$newPath."\"");
    
    $lines = array();
    $handle = @fopen($newPath, "r");
    if ($handle) {
        while (($buffer = fgets($handle, 4096)) !== false) {
            $lines[] = $buffer;
        }
        if (!feof($handle)) {
            //echo "Error: unexpected fgets() fail</br>";
        }
        fclose($handle);
    }
    //echo "read #".count($lines)."</br>";
    return $lines;
}

/*
 function readLines($textFilePath) {
 d("readLines: \"".$textFilePath."\"");
 $lines = array();
 $handle = @fopen($textFilePath, "r");
 if ($handle) {
 while (($buffer = fgets($handle, 4096)) !== false) {
 $lines[] = $buffer;
 }
 if (!feof($handle)) {
 //echo "Error: unexpected fgets() fail</br>";
 }
 fclose($handle);
 }
 //echo "read #".count($lines)."</br>";
 return $lines;
 }
 */

function extractPart($line, $start, $end) {
    $result = null;
    $dstart = strpos($line, $start);
    if($dstart !== false) {
        $dend = strpos($line, $end);
        $result = substr($line, $dstart+strlen($start),  ($dend-($dstart+strlen($start))));
    }
    return $result;
}

function getCacheFiles($dir){
    $results = array();
    $files = scandir($dir);
    foreach($files as $key => $value){
        if(!is_dir($dir. DIRECTORY_SEPARATOR .$value)){
            if(str_contains($value, "_cache_")) {
                $results[] = $value;
            }
        }
    }
    return $results;
}

function getFileRemote($fileUrl) {
    d("getFileRemote: \"".$fileUrl."\"");
    /*
     $file = fopen ($fileUrl, "r");
     if (!$file) {
     echo "<p>Unable to open remote file.\n";
     exit;
     }
     */
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $fileUrl);
    curl_setopt($ch, CURLOPT_VERBOSE, 1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_AUTOREFERER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    
    curl_setopt($ch, CURLOPT_REFERER, getUrl());
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $result = curl_exec($ch);
    if($result === false)
    {
        d( 'Curl error: ' . curl_error($ch));
    }
    else
    {
        d( 'Operation completed without any errors');
    }
    //d("curl result: \"".$result."\"");
    curl_close($ch);
    
    return $result;
}

function getFileLocal($filePath) {
    d("getFileLocal: \"".$filePath."\"");
    return file_get_contents($filePath);
}

function getFile($path) {
    d("getFile: \"".$path."\"");
    if(str_starts_with($path, "http:") || str_starts_with($path, "https:")) {
        if(str_starts_with($path, "http://turdjs.leechlabs.org") || str_starts_with($path, "https://turdjs.leechlabs.org")) {
            $baseUrl = "/home/spceza0n0o4t/public_html/turdjs";
            $strNew = str_replace("http://turdjs.leechlabs.org", $baseUrl, $path);
            $strNew = str_replace("https://turdjs.leechlabs.org", $baseUrl, $strNew);
            return getFileLocal($strNew);
        } else {
            return getFileRemote($path);
        }
    } else {
        return getFileLocal($path);
    }
}

function sanitize($line) {
    d("sanitize before: \"".$line."\"");
    $rest = str_replace("turdjs.loadLibrary(", "", $line);
    $rest = str_replace("turdjs.importPackage(", "", $line);
    //$rest = str_replace("turdjs.loadFile(", "", $line);
    $commaIndex = strpos($rest, ",");
    $rest = substr($rest, 2, $commaIndex-3);
    d("sanitize after: \"".$rest."\"");
    return $rest;
}

$createCache = false;
/*
 if(isset($_GET["update"])) {
 $timeStamp = checkModificationDate(dirname(__FILE__), 0);
 //echo "check files last modification: ".$timeStamp."</br>";
 } else {
 //echo "up to date</br>";
 }
 */


$rpos = strrpos(__FILE__, "/");

//echo "file: \"".__FILE__."\"<br>";
//echo "rpos: \"".$rpos."\"<br>";

$indexFile = substr(__FILE__, $rpos+1, strlen(__FILE__) - $rpos);
//echo "indexFile: \"".$indexFile."\"";


$timeStamp = checkModificationDate(dirname(__FILE__), 0);


$filePath = dirname(__FILE__)."/scripts/";
$compareTime = intval(getFile($filePath."/time_cache.txt"));

//echo "compareTime: \"".$compareTime."\"";

if($compareTime < $timeStamp) {
    $createCache = true;
    $files = getCacheFiles($filePath);
    //echo "count files: \"".count($files)."\"";
    for($i = 0; $i < count($files); $i++) {
        unlink($filePath."/".$files[$i]);
    }
}

$siteCss = null;
$siteJs = null;

d("createCache: \"".$createCache."\"");


if($createCache) {
    
    //$filePath= substr(__FILE__, 0, strlen(__FILE__) - strlen($indexFile));
    $filePath = dirname(__FILE__);
    //echo "filePath: ".$filePath."</br>";
    
    $appFile = getFilePath(dirname(__FILE__), "app.html");
    //echo "appFile: ".$appFile."</br>";
    
    $scriptFile = getFilePath(dirname(__FILE__), "script_list.js");
    $scriptPath = dirname($scriptFile);
    //echo "scriptPath: ".$scriptFile."</br>";
    
    
    //echo "scriptIP: ".getProtocol().getIp()."</br>";
    
    $turdDistribution = null;
    $turdVersion = null;
    
    if($appFile != null) {
        
        $appLines = readLines($appFile);
        for($i = 0; $i < count($appLines); $i++) {
            $line = $appLines[$i];
            $temp = extractPart($line, "turdjs.distribution=\"", "\";");
            if($temp != null) {
                //echo "temp: ".$temp."</br>";
                $turdDistribution = $temp;
            }
            $temp =  extractPart($line, "turdjs.version=\"", "\";");
            if($temp != null) {
                //echo "temp: ".$temp."</br>";
                $turdVersion = $temp;
            }
        }
        
        /*
         $appCode = getFile($appFile);
         d("appCode: \"".$appCode."\"");
         foreach(preg_split("/((\r?\n)|(\r\n?))/", $appCode) as $line){
         d("line: \"".$line."\"");
         $temp = extractPart($line, "turdjs.distribution=\"", "\";");
         if($temp != null) {
         d( "temp: ".$temp."</br>");
         $turdDistribution = $temp;
         }
         $temp =  extractPart($line, "turdjs.version=\"", "\";");
         if($temp != null) {
         d("temp: ".$temp."</br>");
         $turdVersion = $temp;
         }
         }
         */
    }
    //error_reporting(E_ALL);
    
    
    d("is local: \"".isLocal()."\"");
    if(isLocal()) {
        $turdUrl = getProtocol().getIp()."/turdjs/".$turdDistribution."/".$turdVersion."/";
    } else {
        $turdUrl = "https://turdjs.leechlabs.org/".$turdDistribution."/".$turdVersion."/";
    }
    d("turdUrl: ".$turdUrl);
    
    $cacheScripts = true;
    $jsFolder = "";
    $cssFolder = "";
    $siteCss = "";
    $siteJs = "";
    
    $siteJs .= getFile($turdUrl."turd.js");
    
    //d("turdContent: \"".$siteJs."\"");
    
    $siteDir = dirname(__FILE__);
    
    if($scriptFile != null) {
        $scriptLines = readLines($scriptFile);
        
        for($i = 0; $i < count($scriptLines); $i++) {
            $line = $scriptLines[$i];
            if(str_contains($line, "var turdjs = window.turdjs")) {
                //echo "line: ".$line."</br>";
                $jsFolder = extractPart($line, "j=\"", "\",s");
                $cssFolder =  extractPart($line, "s=\"", "\",c");
                $allowCaching = extractPart($line, "c=turdjs.allowCaching=", ";");
                //echo "jsFolder: \"".$jsFolder."\" cssFolder: \"".$cssFolder."\" caching: \"".$allowCaching."\"</br>";
                if($allowCaching == "false") {
                    $cacheScripts = false;
                    break;
                }
            }
            if(str_contains($line, "turdjs.loadLibrary(")) {
                $libraryName =  extractPart($line, "turdjs.loadLibrary(\"", "\",c");
                //$libraryName = sanitize($line);
                
                
                //d("libraryName: \"".$libraryName."\"");
                $libaryLoc = $turdUrl."lib/".$libraryName.".js";
                
                //d("lib loc: \"".$libaryLoc."\"");
                
                $libraryLines = readLines($turdUrl."lib/".$libraryName.".js");
                $libraryPath = "";
                for($j = 0; $j < count($libraryLines); $j++) {
                    //d($libraryLines[$j]);
                    $libPath = extractPart($libraryLines[$j], "//#f-b-", "-#");
                    if($libPath != "") {
                        //d( "libPath: \"".$libPath."\"");
                        $libraryPath = $libPath."";
                    }
                    $libFileList = extractPart($libraryLines[$j], "//#l-b-", "-#");
                    if($libFileList != "") {
                        //d( "fileList: \"".$libFileList."\"");
                        $fileList = explode(",",$libFileList);
                        for($k = 0; $k < count($fileList); $k++) {
                            $fileName = $fileList[$k];
                            //d("fileName: \"".$fileName."\"");
                            if(str_contains($fileName, ".css")) {
                                $tempCss = getFile($turdUrl."lib/".$libraryName."/".$libraryPath.$fileName);
                                $tempCss = str_replace("../", $turdUrl."lib/".$libraryName."/".$libraryPath, $tempCss);
                            } else if(str_contains($fileName, ".js")) {
                                $siteJs .= getFile($turdUrl."lib/".$libraryName."/".$libraryPath.$fileName);
                            }
                        }
                    }
                }
                
                //$packagePath = extractPart($line, "//#f-b-", "-#");
                // echo "packagePath: \"".$packagePath."\"";
                
            }
            
            if(str_contains($line, "turdjs.importPackage(")) {
                $packageName =  extractPart($line, "turdjs.importPackage(\"", "\",c");
                //$packageName = sanitize($line);
                d("packageName: ".$packageName);
                $packageFile = $turdUrl."js/"."import_package_".$packageName.".js";
                d("packageFile: \"".$packageFile."\"");
                d("turdUrl:\"".$packageFile."\"");
                $packageList = getFile($packageFile);
                d("packageList: ".$packageList);
                $packageLines = readLines($packageFile);
                
                for($j = 0; $j < count($packageLines); $j++) {
                    d("packageLines: ".$packageLines[$j]);
                    $fileName = extractPart($packageLines[$j], "turdjs.loadLibraryFile(p+\"", "\",ch);");
                    if($fileName != "") {
                        d("fileName: \"".$fileName."\"");
                        if(str_contains($fileName, ".css")) {
                            d("filePath: \"".$turdUrl."css/".$packageName."/".$fileName."\"");
                            $siteCss .= getFile($turdUrl."css/".$packageName."/".$fileName);
                        } else if(str_contains($fileName, ".js")) {
                            d("filePath: \"".$turdUrl."js/".$packageName."/".$fileName."\"");
                            $siteJs .= getFile($turdUrl."js/".$packageName."/".$fileName);
                        }
                    }
                }
                
                /*
                 foreach(preg_split("/((\r?\n)|(\r\n?))/", $packageList) as $line){
                 d($line);
                 $fileName = extractPart($line, "turdjs.loadLibraryFile(p+\"", "\",ch);");
                 if($fileName != "") {
                 if(str_contains($fileName, ".css")) {
                 d("file: \"".$turdUrl."css/".$packageName."/".$fileName."\"");
                 $siteCss .= getFile($turdUrl."css/".$packageName."/".$fileName);
                 } else if(str_contains($fileName, ".js")) {
                 d("file: \"".$turdUrl."js/".$packageName."/".$fileName."\"");
                 $siteJs .= getFile($turdUrl."js/".$packageName."/".$fileName);
                 }
                 }
                 }
                 */
                
            }
            
            if(str_contains($line, "turdjs.loadFile(s+")) {
                $cssFile = extractPart($line, "turdjs.loadFile(s+\"", "\",c);");
                //$cssFile = sanitize($line);
                //echo "cssFile: \"".$cssFile."\"</br>";
                $filePath = $siteDir.str_replace(".", "", $cssFolder).$cssFile;
                //echo "filePath: \"".$filePath."\"</br>";
                $siteCss .= getFile($filePath);
            }
            
            if(str_contains($line, "turdjs.loadFile(j+")) {
                $jsFile = extractPart($line, "turdjs.loadFile(j+\"", "\",c);");
                //$jsFile = sanitize($line);
                //echo "jsFile: \"".$jsFile."\"</br>";
                $filePath = $siteDir.str_replace(".", "", $jsFolder).$jsFile;
                //echo "filePath: \"".$filePath."\"</br>";
                $siteJs .= getFile($filePath);
            }
            
            //echo "line: ".$line."</br>";
            
        }
    }
    
    // echo "css: \"".$siteCss."\"";
    //echo "css: \"".$siteJs."\"";
    
    
    $siteJs .= "turdjs.finish();";
    
    $siteCss = str_replace("../../", "./", $siteCss);
    $filePath = dirname(__FILE__)."/scripts/";
    $timeStamp = checkModificationDate(dirname(__FILE__), 0);
    
    //echo "filePath: ".$filePath;
    $cssFile = fopen($filePath."css_cache_".$timeStamp.".css", "w");
    $jsFile = fopen($filePath."js_cache_".$timeStamp.".js", "w");
    
    fwrite($cssFile, $siteCss);
    fclose($cssFile);
    
    fwrite($jsFile, $siteJs);
    fclose($jsFile);
    
    $timeStampFile = fopen($filePath."time_cache.txt", "w");
    fwrite($timeStampFile, $timeStamp);
    fclose($timeStampFile);
    
} else {
    $filePath = dirname(__FILE__)."/scripts/";
    $timeStamp = intval(getFile($filePath."/time_cache.txt"));
    $siteCss = getFile($filePath."css_cache_".$timeStamp.".css");
    $siteJs = getFile($filePath."js_cache_".$timeStamp.".js");
}


$appHtml = getFile("./app.html");

$appHtml = str_replace('<style>.replaceMinified</style>', "<style>".$siteCss."</style>",  $appHtml);
$appHtml = str_replace('<script type="text/javascript" charset="utf-8" >var replaceMinified;</script>', '<script type="text/javascript" charset="utf-8" >'.$siteJs."</script>",  $appHtml);

echo $appHtml;


?>