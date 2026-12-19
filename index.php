
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レストランアンケート</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Restaurant Survey</h1>
    <p>ご来店ありがとうございます！</p>
    <p>今後のサービス向上のため、アンケートにご協力ください。</p>

    <form action="submit.php" method="post">

        <label>総合満足度</label>
        <select name="satisfaction" required>
            <option value="">選択してください</option>
            <option value="5">大変満足</option>
            <option value="4">満足</option>
            <option value="3">普通</option>
            <option value="2">不満</option>
            <option value="1">大変不満</option>
        </select>

        <label>料理の満足度</label>
        <select name="food" required>
            <option value="">選択してください</option>
            <option value="5">大変満足</option>
            <option value="4">満足</option>
            <option value="3">普通</option>
            <option value="2">不満</option>
            <option value="1">大変不満</option>
        </select>

        <label>接客の満足度</label>
        <select name="service" required>
            <option value="">選択してください</option>
            <option value="5">大変満足</option>
            <option value="4">満足</option>
            <option value="3">普通</option>
            <option value="2">不満</option>
            <option value="1">大変不満</option>
        </select>

        <label>ご意見・ご感想</label>
        <textarea name="comment" rows="5"
            placeholder="お気づきの点があればご記入ください"></textarea>

        <button type="submit">回答を送信する</button>

    </form>
</div>

</body>
</html>
