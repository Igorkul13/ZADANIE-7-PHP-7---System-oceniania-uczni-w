<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analiza wyników testu</title>
</head>
<body>

<?php

// Dane wejściowe
$uczniowie = [
    ["imie" => "Adam", "punkty" => 51],
    ["imie" => "Kasia", "punkty" => 100],
    ["imie" => "Marek", "punkty" => 71],
    ["imie" => "Ola", "punkty" => 11],
    ["imie" => "Tomek", "punkty" => 29]
];

// ZADANIE 1. Instrukcje warunkowe
function przyznajOcene($punkty) {
    if ($punkty >= 90 && $punkty <= 100) {
        return 5;
    } elseif ($punkty >= 80 && $punkty <= 89) {
        return 4;
    } elseif ($punkty >= 60 && $punkty <= 79) {
        return 3;
    } elseif ($punkty >= 40 && $punkty <= 59) {
        return 2;
    } else {
        return 1;
    }
}

// ZADANIE 2. Pętla foreach
echo "RAPORT WYNIKÓW TESTU INFORMATYCZNEGO<br><br>";

foreach ($uczniowie as $uczen) {
    $imie = $uczen["imie"];
    $punkty = $uczen["punkty"];
    $procent = obliczProcent($punkty);
    $ocena = przyznajOcene($punkty);
    $status = czyZdal($punkty) ? "ZALICZONY" : "NIEZALICZONY";

    echo "$imie<br>";
    echo "Punkty: $punkty<br>";
    echo "Procent: {$procent}%<br>";
    echo "Ocena: $ocena<br>";
    echo "Status: $status<br><br>";
}

// ZADANIE 3. Funkcje
function obliczProcent($punkty) {
    return $punkty; 
}

function czyZdal($punkty) {
    return $punkty >= 40;
}

// ZADANIE 4. Pętla for
$liczbaUczniow = count($uczniowie);
$sumaPunktow = 0;

for ($i = 0; $i < $liczbaUczniow; $i++) {
    $sumaPunktow += $uczniowie[$i]["punkty"];
}

$sredniaPunktow = $sumaPunktow / $liczbaUczniow;

// ZADANIE 5. Tablice
$uczniowieZaliczeni = [];
$uczniowieNiezaliczeni = [];

foreach ($uczniowie as $uczen) {
    if (czyZdal($uczen["punkty"])) {
        $uczniowieZaliczeni[] = $uczen["imie"];
    } else {
        $uczniowieNiezaliczeni[] = $uczen["imie"];
    }
}

// ZADANIE 6. Instrukcja switch
$komentarz = "";
switch (true) {
    case ($sredniaPunktow < 40):
        $komentarz = "Bardzo słaby wynik klasy";
        break;
    case ($sredniaPunktow >= 40 && $sredniaPunktow <= 59):
        $komentarz = "Wynik klasy jest niezadowalający";
        break;
    case ($sredniaPunktow >= 60 && $sredniaPunktow <= 79):
        $komentarz = "Dobry wynik klasy";
        break;
    case ($sredniaPunktow >= 80):
        $komentarz = "Bardzo dobry wynik klasy";
        break;
}

echo "PODSUMOWANIE KLASY<br><br>";
echo "Liczba uczniów: $liczbaUczniow<br>";
echo "Suma punktów: $sumaPunktow<br>";
echo "Średnia punktów: $sredniaPunktow<br><br>";

echo "Zaliczyło: " . count($uczniowieZaliczeni) . "<br>";
echo "Nie zaliczyło: " . count($uczniowieNiezaliczeni) . "<br>";
echo "Imiona osób, które nie zaliczyły: " . implode(", ", $uczniowieNiezaliczeni) . "<br><br>";

echo "Komentarz: $komentarz<br>";

?>

</body>
</html>