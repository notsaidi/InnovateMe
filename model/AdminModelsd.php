<?php
class AdminModels {
    // --- EVENTS ---
    private $id;
    private $title;
    private $date;
    private $location;
    private $img;
    private $description;

    // --- PARTICIPANTS ---
    private $participantId;
    private $participantName;
    private $participantEmail;
    private $participantEventId;
    private $participantDate;

    // --- SPONSORS ---
    private $sponsorId;
    private $sponsorCompany;
    private $sponsorEmail;
    private $sponsorAmount;
    private $sponsorMessage;
    private $sponsorEventId;
    private $sponsorDate;

    // ---------- CONSTRUCTOR ----------
    public function __construct(){}

    // ---------- EVENTS GETTERS/SETTERS ----------
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getDate() { return $this->date; }
    public function getLocation() { return $this->location; }
    public function getImg() { return $this->img; }
    public function getDescription() { return $this->description; }

    public function setId($id){ $this->id=$id; }
    public function setTitle($t){ $this->title=$t; }
    public function setDate($d){ $this->date=$d; }
    public function setLocation($l){ $this->location=$l; }
    public function setImg($i){ $this->img=$i; }
    public function setDescription($d){ $this->description=$d; }

    // ---------- PARTICIPANTS GETTERS/SETTERS ----------
    public function getParticipantId(){ return $this->participantId; }
    public function getParticipantName(){ return $this->participantName; }
    public function getParticipantEmail(){ return $this->participantEmail; }
    public function getParticipantEventId(){ return $this->participantEventId; }
    public function getParticipantDate(){ return $this->participantDate; }

    public function setParticipantId($id){ $this->participantId=$id; }
    public function setParticipantName($n){ $this->participantName=$n; }
    public function setParticipantEmail($e){ $this->participantEmail=$e; }
    public function setParticipantEventId($id){ $this->participantEventId=$id; }
    public function setParticipantDate($d){ $this->participantDate=$d; }

    // ---------- SPONSORS GETTERS/SETTERS ----------
    public function getSponsorId(){ return $this->sponsorId; }
    public function getSponsorCompany(){ return $this->sponsorCompany; }
    public function getSponsorEmail(){ return $this->sponsorEmail; }
    public function getSponsorAmount(){ return $this->sponsorAmount; }
    public function getSponsorMessage(){ return $this->sponsorMessage; }
    public function getSponsorEventId(){ return $this->sponsorEventId; }
    public function getSponsorDate(){ return $this->sponsorDate; }

    public function setSponsorId($id){ $this->sponsorId=$id; }
    public function setSponsorCompany($c){ $this->sponsorCompany=$c; }
    public function setSponsorEmail($e){ $this->sponsorEmail=$e; }
    public function setSponsorAmount($a){ $this->sponsorAmount=$a; }
    public function setSponsorMessage($m){ $this->sponsorMessage=$m; }
    public function setSponsorEventId($id){ $this->sponsorEventId=$id; }
    public function setSponsorDate($d){ $this->sponsorDate=$d; }
}
