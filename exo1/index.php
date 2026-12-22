
<?php

$etudiantNote = array( // slide 64
    'JOHN' => 9,
    'BOB' =>15.5,
    'RAYANE'=> 7,
    'ROSIE' => 13 
);

function estAdmissible($note){
   
if($note >= 10){
    return true; // type booléen, Slide 60
    
}else { 
    return false;
 }

}

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset = "UTF-8" >
        <title>Exercice 1 </title>
</head>
<body>
    <table id = "table1" border="1"> //creation du tableau html (slide 58)
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>

        <?php
        foreach ( $etudiantNote as $nom =>$note){


        if (estAdmissible($note)){
            $couleur = "rgb(136,248,136)";
        }else{
            $couleur = " rgb( 251,173,173)";
        }
          echo"<tr class ='row'>";
          echo"  <td class='etud'> $nom</td>";
          echo " <td class ='note' style ='background-color: $couleur; ' > $note </td>";
          echo "</tr>";
        }
        
        ?>

    </table>
</body> 
</html>