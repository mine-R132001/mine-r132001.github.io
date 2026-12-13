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
        <?php 
            $random_words = "";
            if (isset($_POST['start_pass'])){
                //アルファベットと数字と記号の配列を登録
                $words = array_merge(range('a','z'),
                                     range('A','Z'),
                                     range('0','9'),
                                     range('!','/'));
                //8文字をランダムに組み合わせる
                for($i=0; $i<8; $i++) {
                    $random = rand(0,76);
                    $random_words = $random_words.$words[$random];
                }
                if (isset($_POST['char'])) {
                    $random_words = $_POST['char'] . $random_words;
                    $char_value = $_POST['char'];
                }
                //使用用途の記載内容確定処理
                if (isset($_POST['usage']) and !(empty($_POST['usage']))) {
                    $usage = $_POST['usage'];
                } else {
                    $usage = "-";
                }
                ?>
                <form action="01_pass_management.php" method="post">
                    <!-- パスワード入力 -->
                    <div>
                        <label for="pass">Creat Password (8 characters minimum)：</label>
                        <input type="text" id="pass" name="password" value='<?php echo $random_words; ?>' />
                    </div>
                    <div>
                        <label for="usage">使用用途：</label>
                        <input type="text" id="usage" name="usage" value='<?php echo $usage; ?>' />
                    </div>
                    <div>
                        <label for="char">入れたい文字列：<?php echo $char_value; ?></label>
                    </div>
                    <input type="submit" name="add_pass" value="登録" />
                </form>
                <input type="button" onclick="window.location.reload(true);" value="更新" />
                <?php     
            }
        ?>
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
                //テーブルデータ取得・表示
                $sql = 'SELECT `date_add`, `pass_word`, `pass_usage` FROM `passwords`';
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
                    while($pass_list = $result -> fetch_assoc()) {
                        //登録されたパスワードの情報表示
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
                    </table>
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
                    if (isset($_POST['add_pass'])){
                        //生成したパスワードの確定処理
                        $password = $conn -> real_escape_string($_POST['password']);
                        //使用用途の内容確定処理
                        $usage = $conn -> real_escape_string($_POST['usage']);
                        //入力したパスワードをテーブルに登録
                        $sql_add = "INSERT INTO passwords (date_add, pass_word, pass_usage) VALUES (NOW(), '$password', '$usage')";
                        $result_add = $conn -> query($sql_add);
                        if (!$result_add) {
                            die("データのINSERTを失敗しました：" . $conn -> error);
                        }
                    }
                }
                mysqli_close($conn);
                //リロード
                sleep(1);
                header("Location: http://localhost/web_tool/src/00_pass_management.php");
            }
        ?>
        <!-- Footer -->
        <?php include($_SERVER['DOCUMENT_ROOT']."/web_tool/src/common/footer.html"); ?>
    </body>
</html>