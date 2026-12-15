<?php
declare(strict_types=1);

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$goodbyes = 0;
$lastYear = null;

while (true) {
    echo '> ';
    $line = fgets(STDIN);
    if ($line === false) {
        break;
    }

    $phrase = rtrim($line, "\r\n");
    $goodbyes = preg_match('/\Aпока!\z/iu', $phrase) === 1 ? $goodbyes + 1 : 0;
    if ($goodbyes === 3) {
        echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
        break;
    }

    if (!str_ends_with($phrase, '!')) {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        continue;
    }

    do {
        $year = random_int(1930, 1950);
    } while ($year === $lastYear);

    $lastYear = $year;
    echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
}
