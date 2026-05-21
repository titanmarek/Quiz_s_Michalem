<!DOCTYPE html>
<head>
    <title>Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$right_answers = array(
    "William Shakespeare",
    "Vatikán",
    "0",
    "Leonardo da Vinci",
    "Zlato",
    "Jupiter",
    "Thomas Alva Edison",
    "Mléčná dráha",
    "7",
    "206"
);
$user_answers = $_GET['user_answers'] ?? [];
$points = 0;
    foreach ($user_answers as $index => $answer) {
        $answer = strtoupper($answer);
        $right = strtoupper($right_answers[$index]);
        if ($answer == $right) {
        $points++;
        }
    }
   if ($points == 0){
    echo "
        <div class='result-box'>
            <h1>Odpověděl jsi na všechno špatně.</h1>
            <img src='bad.gif' class='center-img'>
        </div>";

    echo "<style>.result-box { background-color: red; }</style>";
}
    if ($points >= 1 && $points <= 3){
    echo "
        <div class='result-box'>
            <h1>Odpověděl jsi na většinu špatně.</h1>
            <img src='sad.gif' class='center-img'>
        </div>";

    echo "<style>.result-box { background-color: orange; }</style>";
    }
    if ($points >= 4 && $points <= 6){
            echo "
        <div class='result-box'>
            <h1>Odpověděl jsi na polovinu dobře.</h1>
            <img src='pop.gif' class='center-img'>
        </div>";

    echo "<style>.result-box { background-color: yellow; }</style>";
    }
    if ($points >= 7 && $points <= 9){
            echo "
        <div class='result-box'>
            <h1>Odpověděl jsi na většinu dobře.</h1>
            <img src='oat.gif' class='center-img'>
        </div>";

    echo "<style>.result-box { background-color: lightgreen; }</style>";
    }
    if ($points == 10){
            echo "
        <div class='result-box'>
            <h1>Odpověděl jsi na všechno dobře.</h1>
            <img src='kung.gif' class='center-img'>
        </div>";

    echo "<style>.result-box { background-color: green; }</style>";
    }

?>

</body>
</html>
