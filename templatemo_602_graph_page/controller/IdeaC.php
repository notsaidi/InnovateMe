<?php
include '../config.php' ;

class IdeaC {
public function addIdea($p) {
$db = config::getConnexion();  
try {
    $req = $db->prepare('INSERT INTO Idea (title, description, category, created_at) VALUES (:n, :p, :a, NOW())');
    $req->execute([
        'n'=> $p->getTitle(),
        'p'=> $p->getDescription(),
        'a'=> $p->getCategory()
    ]);
    return $db->lastInsertId(); // <-- Return the auto-generated idea ID

} 
 catch (Exception  $e){
        die('error:' .$e->getMessage());
    }
}

 public function listIdea(){
    $db = config::getConnexion();
    try{
        $liste=$db->query('SELECT* FROM Idea');
        return $liste;
        
    }catch (Exception  $e){
            die('erure:'.$e->getmessage());
        }
   }
   public function deleteIdea($id) {
    $db = config::getConnexion();  
try {
    $req = $db->prepare('DELETE FROM Idea WHERE id=:id');
    $req->execute([
        'id'=>$id
    ]);
   
} 
 catch (Exception  $e){
        die('error:' .$e->getMessage());
    }


}
public function getIdeaById($id)
{
    $db = config::getConnexion();

    try {
        $req = $db->prepare('SELECT * FROM Idea WHERE id = :id');
        $req->execute([
            'id' => $id
        ]);

        return $req->fetch();
    }
    catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}
public function updateIdea($id, $title, $description, $category ,$created_at) {
    $db = Config::getConnexion();
    try {
        $req = $db->prepare('UPDATE Idea SET title = :title, description = :description, category = :category , created_at = :created_at WHERE id = :id');
        $req->execute([
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'created_at' => date('Y-m-d H:i:s'),
            'id' => $id
        ]);
    } 
    catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}
public function countByCategory() {
    $sql = "SELECT category, COUNT(*) AS total FROM idea GROUP BY category";
    $db = config::getConnexion();
    return $db->query($sql)->fetchAll();
}

public function addVote($id) {
    $sql = "UPDATE idea SET votes = votes + 1 WHERE id = :id";
    $db = Config::getConnexion();
    $query = $db->prepare($sql);
    $query->execute(['id' => $id]);

    // return updated count
    $sql2 = "SELECT votes FROM ideas WHERE id = :id";
    $query2 = $db->prepare($sql2);
    $query2->execute(['id' => $id]);
    return $query2->fetchColumn();
}
public function upvoteIdea($id){
    $db = Config::getConnexion();
    $sql = "UPDATE idea SET votes = votes + 1 WHERE id = :id";
    try {
        $req = $db->prepare($sql);
        return $req->execute(['id' => $id]);
    } catch(PDOException $e){
        return false;
    }
}
public function getVotes($id){
    $db = Config::getConnexion();
    $sql = "SELECT votes FROM idea WHERE id = :id";
    try {
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
        return $req->fetchColumn();
    } catch(PDOException $e){
        return 0;
    }
}

  
}


class fileC{
    public function addIdeaf($p,$idea_id) {
$db = config::getConnexion();  
try {
    $req = $db->prepare('INSERT INTO resource (id,nomfichier, cheminAcces,created_at) VALUES (:id,:n,:a,NOW())');
    $req->execute([
        'id'=> $idea_id, // <-- use the same id as the idea
        'n'=> $p->getnomfichier(),
        'a'=> $p->getcheminAcces()
    ]);
   
} 
 catch (Exception  $e){
        die('error:' .$e->getMessage());
    }
}
public function updateIdeaf($id, $nomfichier, $cheminAcces, $created_at) {
    $db = Config::getConnexion();
    try {
        $req = $db->prepare(
            'UPDATE resource 
             SET nomfichier = :nomfichier,  
                 cheminAcces = :cheminAcces,
                 created_at = :created_at
             WHERE id = :id'
        );

        $req->execute([
            'nomfichier' => $nomfichier,
            'cheminAcces' => $cheminAcces,
            'created_at' => $created_at,
            'id' => $id
        ]);
    } 
    catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

public function getIdeaByIdf($id)
{
    $db = config::getConnexion();

    try {
        $req = $db->prepare('SELECT * FROM resource WHERE id = :id');
        $req->execute([
            'id' => $id
        ]);

        return $req->fetch();
    
    }
    catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}
public function addFilesToIdea($idea_id, $filesStr) {
    $db = Config::getConnexion();
    $sql = "UPDATE resource SET cheminAcces = :files WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'files' => $filesStr,
        'id' => $idea_id
    ]);
}


}




















?>