<?php

class Idea {
    private $title;
    private $description;
    private $category;
    private $id;
    private $created_at;



    public function __construct($title, $description, $category) {
        $this->title = $title;
        $this->description = $description;
        $this->category = $category;
        $this->created_at = date('Y-m-d H:i:s'); 

    }

    public function getTitle() { return $this->title; }
    public function getDescription() { return $this->description; }
    public function getCategory() { return $this->category; }
    public function getid() { return $this->id; }
    public function getcreated_at() { return $this->created_at; }


    public function setTitle(string $title):void{
        $this->$title;
    }
    public function setDescription(string $Description):void{
        $this->$Description;
    }
    public function setCategory(string $Category):void{
        $this->$Category;
    }
    
     public function setid($id){
        $this->id = $id;
    }
    
}
class file {
    private $nomfichier;
    private $cheminAcces;
    private $id;
    private $created_at;
   



    public function __construct($nomfichier, $cheminAcces,) {
        $this->nomfichier = $nomfichier;
        $this->cheminAcces = $cheminAcces;
        $this->created_at = date('Y-m-d H:i:s');

        

    }

    public function getcreated_at() { return $this->created_at; }
    public function getnomfichier() { return $this->nomfichier; }
    public function getcheminAcces() { return $this->cheminAcces; }
    public function getid() { return $this->id; }


    public function setnomfichier(string $nomfichier):void{
        $this->$nomfichier;
    }
    public function setcheminAcces(string $cheminAcces):void{
        $this->$cheminAcces;
    }
     public function setid($id){
        $this->id = $id;
    }
    
}
  
    