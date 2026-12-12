<?php
class LandingController {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }
    public function index(){ include 'views/Landing/home.php'; }
    public function tentang(){ include 'views/Landing/tentang.php'; }
    public function kontak(){ include 'views/Landing/kontak.php'; }
}
?>