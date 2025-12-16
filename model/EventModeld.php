<?php

class Event {

    private $id;
    private $title;
    private $date;
    private $location;
    private $img;
    private $description;

    // ---------- CONSTRUCTOR ----------
    public function __construct($id=null, $title="", $date="", $location="", $img="", $description="") {
        $this->id = $id;
        $this->title = $title;
        $this->date = $date;
        $this->location = $location;
        $this->img = $img;
        $this->description = $description;
    }

    // ---------- GETTERS ----------
    public function getId()          { return $this->id; }
    public function getTitle()       { return $this->title; }
    public function getDate()        { return $this->date; }
    public function getLocation()    { return $this->location; }
    public function getImg()         { return $this->img; }
    public function getDescription() { return $this->description; }

    // ---------- SETTERS ----------
    public function setId($id)                    { $this->id = $id; }
    public function setTitle($title)              { $this->title = $title; }
    public function setDate($date)                { $this->date = $date; }
    public function setLocation($location)        { $this->location = $location; }
    public function setImg($img)                  { $this->img = $img; }
    public function setDescription($description)  { $this->description = $description; }
}
