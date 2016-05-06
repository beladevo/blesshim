<?php
include "web/config.php";
include "web/functions.php";
$blessfor = $_GET['blessfor'];

?>

<!DOCTYPE html>
<html lang="he">
    <head>
        <link rel="stylesheet" type="text/css" href="http://blesshim.cf/blessing.css" />
        <?php
        include "web/header.php";
        
        if(isset($_GET['blessfor'])) {
            $bless = mysqli_connect("mysql.hostinger.co.il","","","");
            // search for bless
            if(mysqli_num_rows($bless->query("SELECT `ID` FROM `blesspage` WHERE `URL` = '$blessfor' LIMIT 1;")) === 0) {
                echo '<div class="bless-notfound">
                 הדף לא נמצא.. :\ <br /> ייתכן שהמנהל או יוצר הברכה החליט להסירו.
                 </div>
                 <meta charset="utf-8" />
        <title>הברכה לא נמצאה</title>
    </head>
    <body class="center">
       
    </body>
</html>
 ';
            }
            else {
            $info_bless_q = $bless->query("SELECT * FROM `blesspage` WHERE `URL` = '$blessfor' LIMIT 1;");
            $info_bless = mysqli_fetch_array($info_bless_q);
            $blessForName = $info_bless['BlessFor'];
            $mode = $info_bless['Mode'];
            $blessdes = $info_bless['Description'];
            $blessID = $info_bless['ID'];
            $blessurl = $info_bless['URL'];
            $userMakeBless = $info_bless['ByUserID'];
            if($userMakeBless == $_SESSION['ID']) {
                $thisAdmin = true;
            }
        ?>

        <meta charset="utf-8" />
        <title>דף הברכות של <?php echo $blessForName;?></title>
    </head>
    <body class="center">
      <?php 
           if($thisAdmin == TRUE) {
               ?>
               <div class="a-panel">
                    <button>עריכה</button>
               </div>
               <?php
           }
      ?>
        <?php
            $mode = "e";
            if($mode == "e") // Edit mode
            {
                $headbless_title = "<strong>אחלו עבור $blessForName</strong> מזל טוב!";
                
                // 
                $calc_totalbless = $bless->query("SELECT COUNT(`ID`) FROM `blessings` WHERE `ToBlessID` = '$blessID';");
                $total_bless = mysqli_fetch_array($calc_totalbless);
                $total_bless = $total_bless[0];
                //
               if($total_bless == "0") {
                   $countBlessings = "עוד לא ברכו את $blessForName, <strong>היה הראשון לברך אותו!</strong>";
               }
               else {
                   $countBlessings = "כבר איחלת ברכה ל$blessForName? <strong>כי זה הזמן!</strong>";
               }
            }
            elseif($mode == "p")  // Publish mode
            {
                  
            }
        ?>
        <div class="head-bless">
            <span class="title"><?php echo $headbless_title; ?></span>
            <div class="decription">
                <?php
                    echo $blessdes;
                ?>
            </div>
        </div>
        <br />
            <div class="blessings-s">
                <span class="title"><?php echo $countBlessings; ?></span>
                <!--<div class="new-bless">-->
                    <form action="http://blesshim.cf/bless/<?php echo $blessurl; ?>/add" method="post" class="new-bless">
                    <textarea name="blessbody" placeholder="כתוב ברכה עניינית וקולעת עבור <?php echo $blessForName;?>"></textarea>
                    <input type="text" name="fromname" placeholder="כתוב את שמך" /><input type="submit" value="פרסם ברכה" name="send_bless" />
                    </form>
                <!--</div>-->
                <?php
                    if(isset($_GET['add']))
                    {
                        $blessbody = nl2br($_POST['blessbody']);
                        $fromname = $_POST['fromname'];
                        $time = time();
                        $IP = $_SERVER['REMOTE_ADDR'];
                        $error = FALSE;
                        if(isset($_POST['send_bless']))
                        {
                            try {
                                if(empty($blessbody)) {
                                    throw new Exception("הברכה ריקה");
                                }
                                if(empty($fromname)) {
                                    throw new Exception("חובה להזין מאת ממי נשלחה הברכה");
                                }
                                if(strlen($fromname) > 50) {
                                    throw new Exception("השם ארוך מידי");
                                }

                            } catch (Exception $e) {
                                echo '<div class="login-msg error"><strong>שגיאה:</strong> '.$e->getMessage().'</div>';
                                $error = TRUE;
                            }
                            if($error == FALSE)
                            {
                                echo "<!--"."INSERT INTO `u808118345_bless`.`blessings` (`ID`, `From`, `Body`, `IP`, `ToBlessID`, `ByUserID`, `Date`) VALUES (NULL, '$fromname', '$blessbody', '$IP', '$blessID', '".$_SESSION['ID']."', '$time');"."-->";
                                $makeBlessing = mysqli_query($bless, "INSERT INTO `u808118345_bless`.`blessings` (`ID`, `From`, `Body`, `IP`, `ToBlessID`, `ByUserID`, `Date`) VALUES (NULL, '$fromname', '$blessbody', '$IP', '$blessID', '".$_SESSION['ID']."', '$time');");
                                if($makeBlessing == true) {
                                     echo '<div class="login-msg success"><strong>הצלחה:</strong> הברכה פורסמה</div>';
                                     echo '<meta http-equiv="refresh" content="1;http://blesshim.cf/bless/'.$url.'">';
                                }
                            }
                        }
                    }
                ?>
            </div>
        <?php
            $getBlessings = $bless->query("SELECT * FROM `blessings` WHERE `ToBlessID` = '$blessID' ORDER BY `ID` DESC;");
            while($bbll = mysqli_fetch_array($getBlessings))
            {
                $timeBless = $bbll['Date'];
                $dateBless = date('H:i d/m/Y', $timeBless);
                $colors = array("#AFFF00"=>"one", "#156FA9"=>"two", "#FFD000"=>"three");
                printf('<div class="showBlessings" style="background:'.array_rand($colors,1).';">
                <p id="thisbless">
                    %s
                </p>
                <div class="footer">
                    <span id="blessingfrom">%s</span> <span id="blessingdate">'.$dateBless.'</span>
                </div>
            </div>', $bbll['Body'], $bbll['From']);
            }
        ?>
            
    </body>
</html>
<?php
    }
} ?>
