<?php
session_start();
include "web/config.php";
include "web/functions.php";
?>
<!DOCTYPE html>
<html lang="he">
    <head>
<?php
include "web/header.php";
?>
        <meta charset="utf-8" />
        <title>בלסים - ברך חבר</title>
    </head>
    <body class="center">
        <span class="name">
             בלסים
        </span>
        <br />

        <p id="description">
            באתר בלסינג תוכלו להכין דף ברכות לחבר, אותו תוכלו לשלוח לחברים
            ולארגן מגוון ברכות לחבר החוגג אירוע בר מצווה, חתונה או יום הולדת!
            <br />
            פתחו דף ברכות חדש, שלחו את הקישור לחברים וכשכולם מסיימים לכתוב את הברכות תוכלו להעביר ממצב עריכה ל"פרסום".
        </p>
            <br />
                <?php if(!isset($_SESSION['username'])) {?>
            <div class="index-login">
                <span class="index-login-title">התחברות משתמשים</span>
                <br /><br />
                <form action="index.php" method="post">
                  <input type="text" name="username" placeholder="שם משתמש" id="index-login" /><br />
                  <input type="password" name="password" placeholder="סיסמה" id="index-login" /><br />
                  <!--<input type="checkbox" name="remember_me" value="זכור אותי" checked id="remember-me-input"><span id="remember-me-span">זכור אותי</span>-->
                  <input type="submit" name="login" value="התחבר" id="index-submit">
                </form>
                <?php
                    if(isset($_POST['login'])) {
                        $username = $_POST['username'];
                        $password = $_POST['password'];
                        $error = FALSE;
                        try {
                            if(empty($username) || empty($password)) {
                                throw new Exception ("אחת מהשדות ריקים");
                            }
                        } catch (Exception $e) {
                                echo '<div class="login-msg error"><strong>שגיאה:</strong> '.$e->getMessage().'</div>';
                                $error = TRUE;
                            }
                        if($error == FALSE) {
                            require_once ("web/functions.php");
                            $user = new user();
                            $login_f = $user->login($username, $password, TRUE);
                            if($login_f == TRUE) {
                                echo '<div class="login-msg success"><strong>הצלחה:</strong> התחברת בהצלחה למערכת '.$username.'!</div>'."\n";
                                echo '<meta http-equiv="refresh" content="1;'.$_SERVER['HTTP_REFERER'].'">';
                                $user->refreshSessions($login_f, TRUE);
                            }
                            else {
                                echo '<div class="login-msg error"><strong>שגיאה:</strong> שם המשתמש או הסיסמה שגויים</div>';
                            }
                        }
                    }
                ?>
            </div>  
        <?php } else { ?>
            <script src="Script.js" type="text/javascript"></script>
        <?php 
        $bless = mysqli_connect("mysql.hostinger.co.il","","","");
        $lookingforblessings = mysqli_num_rows($bless->query("SELECT `ID` FROM `blesspage` WHERE `ByUserID` = '".$_SESSION['ID']."' LIMIT 1;"));
        if($lookingforblessings !== 0) {
            $blessInfo = mysqli_query($bless, "SELECT * FROM `blesspage` WHERE `ByUserID` = '".$_SESSION['ID']."';");
            while($blessF = mysqli_fetch_array($blessInfo)) {
                if($blessF['CloseDate'] == "") {
                    $closeDate = "אין";
                }
                else {
                    $closeDate = $blessF['CloseDate'];
                }
                $url = $blessF['URL'];
                $location = "'http://blesshim.cf/bless/$url'";
                $blessID = $blessF['ID'];
                $calc_totalbless = $bless->query("SELECT COUNT(`ID`) FROM `blessings` WHERE `ToBlessID` = '$blessID';");
                $total_bless = mysqli_fetch_array($calc_totalbless);
                $total_bless = $total_bless[0];
                if($total_bless == 0) {
                    $total_bless = "אין";
                }
                printf('
                <div class="blessing" onclick="document.location.href='.$location.'">
                    <span class="title">ברכה ל%s</span>
                    <p class="description">
                        %s
                    </p>
                    <div class="footer">
                        <span class="blessing-info">
                            ברכות: <strong>'.$total_bless.'</strong>
                            נפתח בתאריך: <strong>%s</strong>
                            תאריך סגירה אוטומטי: <strong>'.$closeDate.'</strong>
                        </span>
                    </div>
                </div>
                ', $blessF['BlessFor'], $blessF['Description'], $blessF['CreatedDate']);
            }
        }
        
        } ?>
    </body>
</html>
