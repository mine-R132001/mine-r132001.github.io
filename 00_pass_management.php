<!DOCTYPE html PUBLIC>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Work Space</title>
        <link rel="icon" href="/favicon.ico">
        <!-- All CSS Files -->
        <?php include($_SERVER['DOCUMENT_ROOT']."/web_tool/src/common/link_list.html"); ?>
        <link rel="stylesheet" type="text/css" href="/web_tool/src/css/pass_mgt.css">
    </head>
    <body>
        <!-- Header -->
        <?php include($_SERVER['DOCUMENT_ROOT']."/web_tool/src/common/header.html"); ?>
        <!-- Center -->
        <form action="01_pass_management.php" method="post">
            <!-- パスワード入力 -->
            <div>
                <label for="pass">Creat Password (8 characters minimum)</label>
            </div>
            <div>
                <label for="usage">使用用途：</label>
                <input type="text" id="usage" name="usage" placeholder="-" />
            </div>
            <div>
                <label for="char">入れたい文字列：</label>
                <input type="text" id="char_value" name="char" />
            </div>
            <input type="submit" name="start_pass" value="登録" />
        </form>
        <?php 
            //DB接続
            $server_name = "localhost";
            $user_name = "root";
            $pass_user = "root_1";
            $db_name = "PASSWORDS";
            $conn = mysqli_connect($server_name,$user_name,$pass_user,$db_name);
            if (!$conn) {
                die("接続失敗：" . $conn -> connect_error);
            } else {
                $conn -> set_charset("utf-8");
                //テーブルデータ取得・表示
                $sql = 'SELECT * FROM passwords';
                $result = $conn -> query($sql);
                if (!$result) {
                    echo "※パスワード未登録";
                } else {
                    ?>
                    <table class="table">
                        <thead>
                            <th class="date_table">登録日時</th>
                            <th class="pass_table">パスワード</th>
                            <th class="usage_table">使用用途</th>
                        </thead>
                    <?php
                    //登録されたパスワードの情報表示
                    while($pass_list = $result -> fetch_assoc()) {
                        ?>
                        <tbody>
                            <tr>
                                <th><?php echo $pass_list["date_add"] ?></th>
                                <th><?php echo $pass_list["pass_word"] ?></th>
                                <th><?php echo $pass_list["pass_usage"] ?></th>
                            </tr>
                        </tbody>
                        <?php
                    }
                    ?>
                    <table class="delete_1">
                        <?php 
                        while($row = $result -> fetch_assoc()) {
                            ?>
                            <tr>
                                <th><?php echo $row["date_add"] ?></th>
                                <th><?php echo $row["pass_word"] ?></th>
                                <th><?php echo $row["pass_usage"] ?></th>
                                <td>
                                <form action="01_pass_management.php" method="post">
                                    <input type='hidden' name='id' value="<?php echo $row["pass_usage"] ?>">
                                    <input type='submit' value='削除'>
                                </form>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                    <?php
                }
                mysqli_close($conn);
            }
        ?>
        <!-- Footer -->
        <?php include($_SERVER['DOCUMENT_ROOT']."/web_tool/src/common/footer.html"); ?>
    </body>
</html>