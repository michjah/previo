<?php

function moveAllowed(array $map, int $fromRow, int $fromColumn, int $toRow, int $toColumn) : bool
{
    $rowDiff = $toRow - $fromRow;
    $colDiff = $toColumn - $fromColumn;

    // pohyb mimo mapu nebo čpatná hodnota
    if (($toRow >= 6 || $toColumn >= 6) || !$map[$toRow][$toColumn]) {
        return false;
    }

    return (
        ($rowDiff === -1 && $colDiff === 0) || //pohyb nahoru
        ($rowDiff === 1 && $colDiff === 0) || //pohyb dolů
        ($rowDiff === 0 && $colDiff === -1) || //pohyb vlevo
        ($rowDiff === 0 && ($colDiff === 1 || $colDiff === 2)) //pohyb doprava
    );
}

$map = [
    [false, true,  true,  false, false, false],
    [true,  true,  true,  false, false, false],
    [true,  true,  true,  true,  true,  true],
    [false, true,  true,  false, true,  true],
    [false, true,  true,  true,  false, true],
    [false, false, false, false, false, false],
];

echo moveAllowed($map, 3, 2, 2, 2) ? "true\n" : "false\n"; // true, Valid move
echo moveAllowed($map, 3, 2, 2, 1) ? "true\n" : "false\n"; // false, Invalid move
echo moveAllowed($map, 3, 2, 1, 1) ? "true\n" : "false\n"; // false, Invalid move
echo moveAllowed($map, 3, 2, 3, 4) ? "true\n" : "false\n"; // true, Valid move
echo moveAllowed($map, 3, 2, 3, 3) ? "true\n" : "false\n"; // false, Can't travel through wall
echo moveAllowed($map, 3, 2, 6, 2) ? "true\n" : "false\n"; // false, Out of bounds
