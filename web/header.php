<link href="http://blesshim.cf/style.css" rel="stylesheet" type="text/css">
<script src="https://code.jquery.com/jquery-1.10.2.js"></script>
<div class="heading">
<!--<span class="name">
 בלסינג
</span>-->
    <?php
     session_start();
     if((!isset($_SESSION['username'])) && (isset($_COOKIE['user_login']))) {
	    include "config.php";
	    require_once("functions.php");
		parse_str($_COOKIE["user_login"]);
		$usr = mysqli_real_escape_string($con, $usr);
		// פענוח
		$decode = new password();
		$p = $decode->decode($p);
		if(mysqli_num_rows($con->query("SELECT `ID` FROM `users` WHERE `Username` = '$usr' AND `Password` = '$p' LIMIT 1;")) == 1) {
          $make_sessions = $con->query("SELECT `ID` FROM `users` WHERE `Username` = '$usr' AND `Password` = '$p' LIMIT 1;");
		  $usernameD = mysqli_fetch_array($make_sessions);
		  $userID = $usernameD['ID'];
          $user = new user();
          $user->refreshSessions($userID, TRUE);
	}
}
 echo "<!--".$_SERVER['PHP_SELF']."-->"; 
// $_SESSION['username'] = "omri";
    ?>

    <ul>
      <li><a class="active" href="/index.php">בלסינג</a></li>
      <?php if(isset($_SESSION['username'])) {?><li><a href="/add.php">צור דף ברכות</a><?php }?></li>
        <?php if(isset($_SESSION['username'])) {?><li><a href="/logout.php">התנתק</a><?php }?></li>
      <?php if(!isset($_SESSION['username'])) {?><li><a href="/login">התחברות</a></li>
      <li><a href="#register">הרשמה</a></li>
      <?php }?>
    </ul>
</div>
<?php
    if(!isset($_SESSION['username'])) {
?>
<link rel="stylesheet" href="http://blesshim.cf/register.css" type="text/css" />
<script>
    /*$(document).ready(function () {
    $("#register").hide();
    });
    $("#registerShow").click(function () {
    $("#register").show("slow");
    });*/
    
    $(document).ready(function () {
        $(document).keydown(function (e) {
            if (e.keyCode == 27) {
                $("#register").hide("slow", function () {
                    window.location.replace("#close");
                    $("#register").show("slow");
                });
            }
        })
    });
</script>
            <div id="register" class="modalDialog">
                 <div>
            <a href="#close" title="Close" class="close">X</a>
        	    <h1>הרשמה לאתר</h1>
            <div class="form-register">
                <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                    <table id="inputs">
                        <tr>
                            <td><span class="explain">בחר שם משתמש</span><input type="text" name="username" placeholder="שם משתמש..." <?php if(isset($_POST['username'])) { echo 'value="'.$_POST['username'].'"'; }?>/></td>
                            <td><span class="explain">הקלד את כתובת המייל שלך</span><input type="email" name="email" placeholder="כתובת מייל..." <?php if(isset($_POST['email'])) { echo 'value="'.$_POST['email'].'"'; }?>/></td>
                        </tr>
                        <tr>
                            <td><span class="explain">בחר סיסמה</span><input type="password" name="password" placeholder="סיסמה" /></td>
                            <td><span class="explain">כתוב שוב את הסיסמה</span><input type="password" name="password_again" placeholder="סיסמה שוב" /></td>
                        </tr>    
                    </table>
                    <input type="submit" name="reg_btn" value="הרשמה" class="reg" />
                </form>
                <?php
                    if(isset($_POST['reg_btn'])) {
                        $username = $_POST['username'];
                        $password = $_POST['password'];
                        $password_again = $_POST['password_again'];
                        $email = $_POST['email'];
                        $IP = $_SERVER['REMOTE_ADDR'];
                        echo "<!--", print_r($_POST), "-->";
                        
                        require_once "functions.php";
                        date_default_timezone_set('Asia/Tel_Aviv');
                        $date = date("d/m/Y H:i");
                        $user = new user();
                        $reg_func = $user->register($username, $password, $password_again, $email, "", $IP, $date);
                        if($reg_func == true) {
                            echo '<div class="login-msg success"><strong>הצלחה:</strong> נרשמת בהצלחה לבלסים. מיד תועבר לעמוד הראשי</div>'."\n";
                            echo '<meta http-equiv="refresh" content="1;'.$_SERVER['HTTP_REFERER'].'">';
                            echo $userID;
                        }
                        else {
                            echo '<div class="login-msg error"><strong>שגיאה:</strong> '.$_SESSION['error_msg'].'</div>';
                            unset($_SESSION['error_msg']);
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>
<?php } else { echo '<link rel="stylesheet" type="text/css" href="http://blesshim.cf/blessing.css" />'; } ?>