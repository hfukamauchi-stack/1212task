
<?php

$file = "data/answers.csv";

// 入力内容を取得
$satisfaction = $_POST["satisfaction"] ?? "";
$food = $_POST["food"] ?? "";
$service = $_POST["service"] ?? "";
$comment = $_POST["comment"] ?? "";

// 数値が1～5の範囲か確認
if (
    !in_array($satisfaction, ["1", "2", "3", "4", "5"], true) ||
    !in_array($food, ["1", "2", "3", "4", "5"], true) ||
    !in_array($service, ["1", "2", "3", "4", "5"], true)
) {
    exit("入力内容が正しくありません。");
}

// CSVファイルに保存
$fp = fopen($file, "a");

if ($fp) {
    flock($fp, LOCK_EX);

    fputcsv($fp, [
        date("Y-m-d H:i:s"),
        $satisfaction,
        $food,
        $service,
        $comment
    ]);

    flock($fp, LOCK_UN);
    fclose($fp);
} else {
    exit("保存に失敗しました。");
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>回答完了</title>
</head>
<body>

<div class="container">
    <h1>Thank You!</h1>
    <p>アンケートにご協力いただきありがとうございます。</p>
    <p>今後のサービス向上に役立ててまいります。</p>
</div>

</body>
</html>
