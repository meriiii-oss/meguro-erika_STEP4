<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
</head>

<body>
    <h1>入力内容確認</h1>
    <?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //フォームが送信されたとき実行する
        $name = $_POST['name'];
        $age = $_POST['age'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $faq = $_POST['faq'];
        $gender = $_POST['gender'];

        //性別の変換
        if ($gender === 'male') {
            $gender = '男性';
        } elseif ($gender === 'female') {
            $gender = '女性';
        }

        //バリデーションチェック
        if(!preg_match('/^[ぁ-ん-ァ-ヶー一-龠a-zA-Z\s]+$/u', $name)){
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } elseif(!preg_match('/^[0-9]+$/', $age) || $age <= 0 || $age >= 150){
            echo "<p>年齢は0から150の間で入力してください。</p>";
        } elseif(!preg_match('/^[0-9\-]+$/', $phone)){
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
        } elseif(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)){
            echo "<p>メールアドレスの形式が正しくありません。</p>";
        } elseif(!preg_match('/^[ぁ-ん-ァ-ヶー一-龠a-zA-Z0-9\-]+$/u', $address)){
            echo "<p>住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。</p>";
        } else {
           // 入力内容の表示
        echo "<p>名前: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>年齢: " . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>電話番号: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>メールアドレス: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>住所: " . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>質問: " . htmlspecialchars($faq, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>性別: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "</p>";
        }
    } else {
        echo "<p>データが送信されていません。</p>";
    }
    ?>
</body>
</html>