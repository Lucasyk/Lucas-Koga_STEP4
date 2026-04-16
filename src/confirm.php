<?php
  session_start();
  if($_SERVER["REQUEST_METHOD"] === "POST"){
    
    if($_POST["name"] === ""){
      echo "名前が入力されていません";
      }elseif(!preg_match('/^[ぁ-んァ-ン一-龯a-zA-Z\s]+$/u', $_POST["name"])){
        echo "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
        }else{
          $_SESSION["name"] = $_POST["name"];
    }
    if($_POST["age"] === ""){
      echo "年齢が入力されていません";
    }
    elseif(0 <= $_POST["age"]&& $_POST["age"] <= 150){
      $_SESSION["age"] = $_POST["age"];
    }else{
      echo "年齢は0から150の間で入力してください。";
    }

    if($_POST["phone"] === ""){
      echo "電話番号が入力されていません";
    }elseif(!preg_match('/^[0-9-]+$/u', $_POST["phone"])){
      echo "電話番号は半角数字とハイフンのみ使用できます。";
    }else{
      $_SESSION["phone"] = $_POST["phone"];
    }

    if($_POST["email"] === ""){
      echo "メールが入力されていません";
    }elseif(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
      echo "メールアドレスの形式が正しくありません。";
    }else{
      $_SESSION["email"] = $_POST["email"];
    }

    if($_POST["address"]===""){
      echo "住所が入力されていません";
    }elseif(!preg_match('/^[ぁ-んァ-ン一-龯a-zA-Z\s]+$/u', $_POST["address"])){
      echo "住所はひらがな、カタカナ、漢字、英字のみ使用できます。";
    }else{
      $_SESSION["address"] = $_POST["address"];
    }

    $_SESSION["question"] = $_POST["question"];
    $_SESSION["sex"] = $_POST["sex"];
  }
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirm</title>
</head>
<body>
  <h1>入力内容確認</h1>
  <label>名前：</label>
    <h3><?php echo $_SESSION["name"]; ?></h3>
  
    <label>年齢：</label>
    <h3><?php echo $_SESSION["age"]; ?></h3>
  
    <label>電話番号：</label>
    <h3><?php echo $_SESSION["phone"]; ?></h3>
  
    <label>メールアドレス：</label>
    <h3><?php echo $_SESSION["email"]; ?></h3>
  
    <label>住所：</label>
    <h3><?php echo $_SESSION["address"]; ?></h3>
  
    <label>質問：</label>
    <h3><?php echo $_SESSION["question"]; ?></h3>
  
    <label>性別：</label>
    <h3><?php echo $_SESSION["sex"]; ?></h3>
</body>
</html>