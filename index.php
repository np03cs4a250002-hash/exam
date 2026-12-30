<?php
    require 'connect.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){


    $title = trim($_POST['title']??'');
    $pages = trim($_POST['pages']??'');


    // try{
    // $sql = "INSERT INTO exam_books(title, pages) VALUES(?, ?)";
    // $stmt = $pdo->prepare($sql);
    // $stmt->execute([$title, $pages]);
    // }catch(PDOException $e){
    //     exit("Book could not be added");
    // }
try{
    $sql = "INSERT INTO exam_books (title, pages) VALUES (:title, :pages)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':title', $title, PDO::PARAM_STR);
  $stmt->bindParam(':pages', $pages, PDO::PARAM_INT);


  $stmt->execute();
  header('Location:index.php');
  exit;
}catch(PDOException $e){

}
}
try{
 $books= $pdo->query("SELECT * FROM exam_books")->fetchAll();
}catch(PDOException $e){
 exit("Failed to retrieve books");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Book Management</h1>
    <form action="" method="POST">
        <input type="text" required name="title">
        <input type="number" required name="pages">
        <button type="submit"> Add Book</button>
    </form>
    <div class="cards">
    <?php foreach($books as $book):?>
        <div class="card">
            <h3><?= htmlspecialchars($book['title'])?></h3>
            <p><?= htmlspecialchars($book['pages'])?></p>
        </div>
    <?php endforeach; ?>
    </div>
</body>
</html>