<?php
session_cache_limiter('nocache');
	session_start();
if(isset($_COOKIE['error'])){
	$logerr_url = "https://jibango.co.jp/logout_dammy.php";
	header("Location: {$logerr_url}");
	}
//error_reporting(0); // エラーを非表示
//include "Warning.php"; // エラーを非表示


$msg="";
if (isset($_POST["login"])) {
	if($_POST['luckyNo']==""){
        $msg="input strings";
    }else{
                    require_once dirname(__FILE__) . '/securimage/securimage.php';
                    $securimage = new Securimage();
                    if($securimage->check($_POST['captcha_code']) == false){
	                   // 画像認証エラー
                    }else{
	                       // 画像認証OK
        if(preg_match("/^[a-zA-Z0-9]+$/",$_POST['luckyNo'])){
        $_SESSION["luckyNo"]=$_POST["luckyNo"];
        $count_url="https://jibango.co.jp/count.php";
        header("Location: {$count_url}");
        exit;    
        }else{
        $msg="Input with one-byte alphanumeric characters";
        }
    }
    }
    }
    
?>
<!DOCTYPE html>	
<html lang="ja">
<head>
    <link rel="shortcut icon" href="pictures/fabicon.ico">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">		
    <title>Jibango</title>
</head>
<body>
<header>
     <div id="logo"> 
        <img src="https://jibango.co.jp/pictures/fabicon.gif" border="0" alt="Jibango" align="absmiddle">
    Jibango
    </div>
</header>
<main>
    <br>
<form action="" method="POST">
   
    
    <ul>
         <li>
              <a href="#" onclick="document.getElementById('captcha').src = '/securimage/securimage_show.php?' + Math.random(); return false;">new image</a>
            <img id="captcha" src="/securimage/securimage_show.php">
        
            <p>→　<input type="text" size= "14" name="captcha_code"></p>
           
             
        </li><br><br>
        <li>
        
        </li><br>
        
            
        
        <li>
            <!--<label>&lang;&nbsp;e.g.&nbsp;JibanGoro&nbsp;&rang;</label>-->
            <label>Input any word(name).</label><br>
			<input type="text" size="24" name="luckyNo" maxlength="20" value=""/>
        </li><br><br><br>
        
        <li>
            <input type="submit" name="login" value="submit">
        </li><br>
        <li>
            <?=htmlspecialchars($msg, ENT_QUOTES); ?>
        </li><br>
       
    </ul>
	</form><br>		
    <!--<p id="exit"><a href="https://jibango.co.jp/index.html"><span id="silver">exit</span></a></p><br><br>-->
	
   <!-- <p id="switch">
    <span id="ss_gmo_img_wrapper_100-50_image_ja">
<a href="https://jp.globalsign.com/" target="_blank" rel="nofollow">
<img alt="SSL　GMOグローバルサインのサイトシール" border="0" id="ss_img" src="//seal.globalsign.com/SiteSeal/images/gs_noscript_100-50_ja.gif">
</a>
</span>
<script type="text/javascript" src="//seal.globalsign.com/SiteSeal/gmogs_image_100-50_ja.js" defer="defer"></script>
</p>-->
    
</main>
<footer>
</footer>
</body>
</html>