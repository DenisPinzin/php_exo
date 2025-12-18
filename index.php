<?php
    $backGroundCustom = "maClasse";
    $number = 2;
    $title = 'home';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?></title>
</head>
<body>

    <!-- <h1><?php echo "coucou";?></h1> -->
    <!-- <?php echo "<h1>coucou</h1>";?> -->
    <!-- <?php if ($number == 1) {
        echo '<h1>coucouc</h1>';
    } else {
        echo 'salut';
    }
    ?> -->

    <h1>
        <?php if ($number == 1) {
        echo 'coucouc';
    } else {
        echo 'salut';
    }
    ?>
    </h1>
    <h1>Mon titre</h1>
    <section class="<?php echo $backGroundCustom?>">
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia, consequatur in veniam id officiis eligendi dolorem saepe at odio accusamus deleniti quam perferendis impedit voluptates voluptatem suscipit quod, possimus maxime.</p>
    </section>
    <?php var_dump($backGroundCustom) ?>
</body>
</html>





___________EXERCICE___________
___________EXERCICE___________

<h2>EXERCICE1</h2>
<?php 
    for ($i=0; $i <=25 ; $i++) { 
        echo $i .'<br>';
    }
?>

<h2>EXERCICE2</h2>
 <?php 
    $a = 25;
    while ($a > 0) {
        echo $a .'<br>';
        $a=$a-1;
    }
?>

<h2>EXERCICE3</h2>
 <?php 
    for ($i=1; $i <= 25; $i++) { 
        for ($x=1; $x <= $i; $x++) {
            echo $x ." ";
        }
        echo '<br>';
    }
?>

<h2>EXERCICE4</h2>
 <?php 
    $number = 0;
    for ($z=1; $z <= 30; $z++) { 
        $number = $number + $z;
    }
    echo $number;
?>

<h2>EXERCICE5</h2>
 <?php 
    $number = 6;
    function pair($number){
        return $number % 2 == 0;
    }
  
?>

<h2>EXERCICE6</h2>
 <?php 
    for ($a=1; $a <= 20; $a++) { 
        if (pair($a)) {
            echo $a . " ";
        }
    }; 
?>

<h2>EXERCICE7</h2>
 <?php 
    $b = 3;
    $c = 6;
    $a = 0;
    function racine($b, $c, $a){
        $a = $c**2 + $b**2;
        $a = sqrt($a**2);
        return $a;
    }
    echo racine($b, $c, $a);
?>

<h2>EXERCICE8</h2>
 <?php 
    $heure = 11;
    function morningNight($a){
        if($a >=12 && $a<=24) {
            echo 'il est '.$a.'h, on est l\'après-midi';
        } else if ($a <12 && $a<=24){
            echo 'il est '.$a.'h, on est le matin';
        } else {
            echo 'ERREUR';
        }
    }

    morningNight($heure)
?>

<h2>EXERCICE9</h2>
 <?php 
    $pair = 6;
    echo (pair($pair)) ? "il est pair" : "il n'est pas pair";
?>

<h2>EXERCICE10</h2>
 <?php 
    for ($i=1; $i <=100 ; $i++) { 
        if ($i %3 == 0 && $i %5 == 0) {
           echo $i." foobar" . "<br>";
        } else if($i %5 == 0){
           echo $i." bar" . "<br>";
        } else if($i %3 == 0) {
           echo $i." foo" . "<br>";
        } 
    }
?>

<h2>EXERCICE11</h2>
<?php
    $identitePersonne = [
        'nom' => 'Croft',
        'prenom' => 'Lara',
        'metier' => 'Archéologue'
    ];
    echo '<h1>C\'est un plaisir de vous voir '. $identitePersonne['prenom'] . ' ' . $identitePersonne['nom'] .'!('.$identitePersonne['metier'].')</h1>';
?>

<h2>EXERCICE12</h2>
<?php
    $fighters=['Zelda','Samus','Bowser','Peach','Lucina'] ;
    foreach ($fighters as $fighter) {
        if(strlen($fighter) == 6) {
            echo $fighter." ";
        }
    }
?>

<h2>EXERCICE13</h2>
<?php
    $table = [42, 36, 71, 50, 49];
    $number = 0;

    foreach ($table as $tableNumber) {
        if($tableNumber >= $number) {
            $number = $tableNumber;
        } 
    }

    echo $number;
?>

<h2>EXERCICE14</h2>
<?php
    $table = [42, 36, 71, 50, 49];
    
    sort($table);
        foreach ($table as $val) {
            print_r ($val." ");
        }
?>

<h2>EXERCICE15</h2>

<?php
    echo "<table border='1' style='border-collapse: collapse;'>";
    for ($i = 1; $i <=9; $i++) {
        $number = "";
        echo '<tr>';
        for ($j = 1; $j <=9; $j++) {
            $number = $i*$j;
            echo '<td>';
            print_r($number); 
            echo '</td>';
        }
        echo '<tr>';
    }
    echo '</table>';
?>
