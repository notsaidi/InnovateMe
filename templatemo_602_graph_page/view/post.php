<?php
include'../controller/IdeaC.php';
$pc=new IdeaC();
$liste=$pc->listIdea();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
<?php
foreach($liste as $p){
?>
<li>
<?= $p['id'];?>
 <?= $p['title'];?>
 <?php echo ($p['description']);?>
 <?php echo ($p['category']);?>
 <?php echo ($p['created_at']);?>
         <a href="deleteIdea.php?id=<?= $p['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
         <a href="updateIdea.php?id=<?= $p['id'] ?>">Update</a>

</li>
        <?php
}
        ?>
</ul>
</body>
</html>
