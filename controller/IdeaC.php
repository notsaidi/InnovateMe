<?php
include '../config.php';

class IdeaC
{
    public function addIdea($p)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare('INSERT INTO Idea (title, description, category, user_id, img, created_at) VALUES (:n, :p, :a, :u, :i, NOW())');
            $req->execute([
                'n' => $p->getTitle(),
                'p' => $p->getDescription(),
                'a' => $p->getCategory(),
                'u' => $p->getUserId(),
                'i' => $p->getImg()
            ]);
            return $db->lastInsertId(); // <-- Return the auto-generated idea ID

        } catch (Exception $e) {
            die('error:' . $e->getMessage());
        }
    }

    public function listIdea()
    {
        $db = config::getConnexion();
        try {
            $liste = $db->query('SELECT* FROM Idea');
            return $liste;

        } catch (Exception $e) {
            die('erure:' . $e->getmessage());
        }
    }
    public function deleteIdea($id)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare('DELETE FROM Idea WHERE id=:id');
            $req->execute([
                'id' => $id
            ]);

        } catch (Exception $e) {
            die('error:' . $e->getMessage());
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
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function updateIdea($id, $title, $description, $category, $created_at)
    {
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
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function countByCategory()
    {
        $sql = "SELECT category, COUNT(*) AS total FROM idea GROUP BY category";
        $db = config::getConnexion();
        return $db->query($sql)->fetchAll();
    }

    public function addVote($id)
    {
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
    public function upvoteIdea($id, $user_id = null)
    {
        $db = Config::getConnexion();

        // If no user_id provided, just increment (backward compatibility)
        if ($user_id === null) {
            $sql = "UPDATE idea SET votes = votes + 1 WHERE id = :id";
            try {
                $req = $db->prepare($sql);
                return $req->execute(['id' => $id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        // Check if user has already voted
        try {
            $checkSql = "SELECT id FROM idea_votes WHERE idea_id = :idea_id AND user_id = :user_id";
            $checkReq = $db->prepare($checkSql);
            $checkReq->execute(['idea_id' => $id, 'user_id' => $user_id]);
            $existingVote = $checkReq->fetch();

            if ($existingVote) {
                // User has voted - remove vote
                $deleteSql = "DELETE FROM idea_votes WHERE idea_id = :idea_id AND user_id = :user_id";
                $deleteReq = $db->prepare($deleteSql);
                $deleteReq->execute(['idea_id' => $id, 'user_id' => $user_id]);

                // Decrement vote count
                $updateSql = "UPDATE idea SET votes = votes - 1 WHERE id = :id";
                $updateReq = $db->prepare($updateSql);
                $updateReq->execute(['id' => $id]);

                return ['action' => 'removed', 'success' => true];
            } else {
                // User hasn't voted - add vote
                $insertSql = "INSERT INTO idea_votes (idea_id, user_id) VALUES (:idea_id, :user_id)";
                $insertReq = $db->prepare($insertSql);
                $insertReq->execute(['idea_id' => $id, 'user_id' => $user_id]);

                // Increment vote count
                $updateSql = "UPDATE idea SET votes = votes + 1 WHERE id = :id";
                $updateReq = $db->prepare($updateSql);
                $updateReq->execute(['id' => $id]);

                return ['action' => 'added', 'success' => true];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    public function getVotes($id)
    {
        $db = Config::getConnexion();
        $sql = "SELECT votes FROM idea WHERE id = :id";
        try {
            $req = $db->prepare($sql);
            $req->execute(['id' => $id]);
            return $req->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function countByMonth()
    {
        $sql = "SELECT MONTHNAME(created_at) as month, COUNT(*) as total FROM idea GROUP BY MONTH(created_at) ORDER BY MONTH(created_at)";
        $db = config::getConnexion();
        return $db->query($sql)->fetchAll();
    }


    public function getTopVotedIdeas($limit = 5)
    {
        $sql = "SELECT * FROM idea ORDER BY votes DESC LIMIT :limit";
        $db = config::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':limit', $limit, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function getIdeasFiltered($category = null, $sort = 'newest')
    {
        $db = config::getConnexion();
        $sql = "SELECT * FROM Idea";
        $params = [];

        // Filter by Category
        if ($category && $category !== 'All') {
            $sql .= " WHERE category = :category";
            $params['category'] = $category;
        }

        // Sort
        if ($sort === 'popular') {
            $sql .= " ORDER BY votes DESC, created_at DESC";
        } else {
            // Default newest
            $sql .= " ORDER BY created_at DESC";
        }

        try {
            $req = $db->prepare($sql);
            $req->execute($params);
            return $req->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}


class fileC
{
    public function addIdeaf($p, $idea_id)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare('INSERT INTO resource (id,nomfichier, cheminAcces,created_at) VALUES (:id,:n,:a,NOW())');
            $req->execute([
                'id' => $idea_id, // <-- use the same id as the idea
                'n' => $p->getnomfichier(),
                'a' => $p->getcheminAcces()
            ]);

        } catch (Exception $e) {
            die('error:' . $e->getMessage());
        }
    }
    public function updateIdeaf($id, $nomfichier, $cheminAcces, $created_at)
    {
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
        } catch (Exception $e) {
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

        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function addFilesToIdea($idea_id, $filesStr)
    {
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