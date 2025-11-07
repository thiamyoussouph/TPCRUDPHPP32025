  <?php
   include 'db.php';
   
   
   if( isset($_POST['nomproduit']) && !empty($_POST['nomproduit'])
    && isset($_POST['prix']) && !empty($_POST['prix'])
 && isset($_POST['descriptions']) && !empty($_POST['descriptions'])
 && isset($_POST['id']) && !empty($_POST['id'])
 ){
 $nomproduit=strip_tags($_POST['nomproduit']);
 $id=strip_tags($_POST['id']);
 $prix=strip_tags($_POST['prix']);
 $descriptions=strip_tags($_POST['descriptions']);

$sql = "UPDATE produit SET nomproduit=:nomproduit, prix=:prix, descriptions=:descriptions WHERE id=:id"; 
$query = $db->prepare($sql);
$query->bindValue(':nomproduit', $nomproduit, PDO::PARAM_STR);
$query->bindValue(':prix', $prix, PDO::PARAM_STR);
$query->bindValue(':descriptions', $descriptions, PDO::PARAM_STR);
$query->bindValue(':id', $id, PDO::PARAM_INT);
$query->execute();
header('Location: index.php');
}
