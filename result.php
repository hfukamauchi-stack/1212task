
<?php

$file = "data/answers.csv";

$total = 0;
$satisfaction = 0;
$food = 0;
$service = 0;

if (file_exists($file)) {
    $fp = fopen($file, "r");

    while (($row = fgetcsv($fp)) !== false) {
        if (count($row) < 5) {
            continue;
        }

        $total++;
        $satisfaction += (int)$row[1];
        $food += (int)$row[2];
        $service += (int)$row[3];
    }

    fclose($fp);
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>アンケート集計</title>
</head>
<body>

<div class="container">
    <h1>アンケート集計</h1>

    <p>回答数：<?php echo $total; ?> 件</p>

    <?php if ($total > 0): ?>

        <p>総合満足度：
            <?php echo round($satisfaction / $total, 2); ?> / 5
        </p>

        <p>料理の満足度：
            <?php echo round($food / $total, 2); ?> / 5
        </p>

        <p>接客の満足度：
            <?php echo round($service / $total, 2); ?> / 5
        </p>

    <?php else: ?>

        <p>まだ回答がありません。</p>

    <?php endif; ?>

</div>

</body>
</html>
