<?php
function uloz_data_do_suboru() {
    $subor = 'log.txt';
    
    $krstne_meno = $_POST['first-name'] ?? 'Neznáme';
    $priezvisko  = $_POST['last-name'] ?? 'Neznáme';
    $email       = $_POST['email'] ?? 'Nezadaný';
    $predmet     = $_POST['subject'] ?? 'Bez predmetu';
    $sprava      = $_POST['message'] ?? 'Prázdna správa';
    $datum       = date('d.m.Y H:i:s');

    $cele_meno = $krstne_meno . " " . $priezvisko;

    $riadok = "[$datum] Meno: $cele_meno | Email: $email | Predmet: $predmet | Správa: $sprava" . PHP_EOL;

    if (file_put_contents($subor, $riadok, FILE_APPEND)) {
        return true;
    } else {
        return false;
    }
}

function redirect($url) {
    echo "<script>window.location.href = '$url';</script>";
    exit(); 
}

function get_page_title($default_title = "Web") {
    // Zistí názov aktuálneho súboru (napr. about.php)
    $file = basename($_SERVER['PHP_SELF']); 
    
    // Odstráni príponu .php a urobí prvé písmeno veľké
    $name = ucfirst(str_replace('.php', '', $file)); 
    
    if ($name == 'Index') { $name = 'Domov'; }
    
    return "$name | $default_title";
}
?>