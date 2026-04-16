<?php
  session_start();
  
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Form</title>
</head>
<body>
  <div class="container">

    <h1>フォーム入力</h1>
    <form action="./confirm.php" method="POST" class="form-container">
  
    <label>名前：</label>
    <input type="text" name="name">
  
    <label>年齢：</label>
    <input type="number" name="age">
  
    <label>電話番号：</label>
    <input type="tel" name="phone">
  
    <label>メールアドレス：</label>
    <input type="email" name="email">
  
    <label>住所：</label>
    <input type="text" name="address">
  
    <label>質問：</label>
    <input type="text" name="question">
  
    <label>性別：</label>
    <select name="sex">
      <option value="男性">男性</option>
      <option value="女性">女性</option>
      <option value="その他">その他</option>
    </select>
  
    <input type="submit" value="送信" name="submit">
  </form>
  </div>

</body>
</html>