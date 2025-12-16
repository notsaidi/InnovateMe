<?php


class Idea
{
    private $title;
    private $description;
    private $category;
    private $id;
    private $created_at;
    private $user_id;
    private $img; // Added img property

    public function __construct($title, $description, $category, $user_id = null, $img = "")
    {
        $this->title = $title;
        $this->description = $description;
        $this->category = $category;
        $this->user_id = $user_id;
        $this->img = $img;
        $this->created_at = date('Y-m-d H:i:s');
    }

    public function getTitle()
    {
        return $this->title;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function getCategory()
    {
        return $this->category;
    }
    public function getId()
    {
        return $this->id;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }
    public function getUserId()
    {
        return $this->user_id;
    }
    public function getImg()
    {
        return $this->img;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
    public function setCategory(string $category): void
    {
        $this->category = $category;
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }
    public function setImg($img)
    {
        $this->img = $img;
    }
}
class file
{
    private $nomfichier;
    private $cheminAcces;
    private $id;
    private $created_at;




    public function __construct($nomfichier, $cheminAcces, )
    {
        $this->nomfichier = $nomfichier;
        $this->cheminAcces = $cheminAcces;
        $this->created_at = date('Y-m-d H:i:s');



    }

    public function getcreated_at()
    {
        return $this->created_at;
    }
    public function getnomfichier()
    {
        return $this->nomfichier;
    }
    public function getcheminAcces()
    {
        return $this->cheminAcces;
    }
    public function getid()
    {
        return $this->id;
    }


    public function setnomfichier(string $nomfichier): void
    {
        $this->$nomfichier;
    }
    public function setcheminAcces(string $cheminAcces): void
    {
        $this->$cheminAcces;
    }
    public function setid($id)
    {
        $this->id = $id;
    }

}

