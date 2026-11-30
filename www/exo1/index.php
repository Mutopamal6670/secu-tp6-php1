<?php
    //an associative array, using syntax learnt in the course, slide 64
    $etudiantsNote = array('JOHN'=>9, 'BOB'=>15.5, 'RAYANE'=>7, 'ROSIE'=>13);

    function estAdmissible($note) {
        return $note >= 10;
    } 

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6-PHP</title>

    <style>
        .non-admissible {
            background-color: rgb(251,173,173);
        }

        .admissible {
            background-color: rgb(136,248,136);
        }
    </style>
</head>
<body>
    <h2>Etudiants - Notes</h2>
    <table id="table1" border="1">
        <thead>
            <tr class="row">
                <th>Etudiant</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php
                //looping through the associative array (containing students) using the foreach loop found on slide 69
                foreach ($etudiantsNote as $nom => $note) {
                    if (estAdmissible($note)) {
                        //the variable rowClass is used to dynamically assign a classname to the td element with class=note
                        //we then assign background styles to this dynamically assigned class
                        $rowClass = "admissible";
                    } else {
                        $rowClass = "non-admissible";
                    }

                    echo "<tr class='row'>";
                    echo "<td class='etud'>" . htmlspecialchars($nom) . "</td>";
                    //the td have two class names, one which is given in the tp instructions 
                    // and the other which is dynamically assigned so as to style it for background colour based on the result from the called function
                    echo "<td class='note $rowClass'>" . htmlspecialchars($note) . "</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>