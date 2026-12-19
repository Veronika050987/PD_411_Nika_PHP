<?php
$title = "Happy New Year (Pine-tree Hyper Preprocessor)";

function renderTree($maxLevel = 5)
{
    $technologies = [
        ['name' => 'HTML', 'color' => '#E34F26', 'text' => '#fff'],
        ['name' => 'JS', 'color' => '#F7DF1E', 'text' => '#000'],
        ['name' => 'C#', 'color' => '#9B4F96', 'text' => '#fff'],
        ['name' => 'PHP', 'color' => '#777BB4', 'text' => '#fff'],
        ['name' => 'C++', 'color' => '#00599C', 'text' => '#fff'],
        ['name' => 'FreeBSD', 'color' => '#AB2B28', 'text' => '#fff']
    ];

    $techIndex = 0;

    $fib = array(1, 1);
    for ($i = 2; $i < 30; $i++) {
        $fib[] = $fib[$i - 1] + $fib[$i - 2];
    }
    $fibIndex = 0;

    $shapes = [
        [
            'glow' => '#ffd166', // star
            'svg' => '<svg viewBox="0 0 100 100">
                <polygon points="50,5 63,36 96,39 71,61 79,94 50,76 21,94 29,61 4,39 37,36" 
                fill="#2b2100" stroke="#ffd166" stroke-width="5" stroke-linejoin="round"/></svg>'
        ],
        [
            'glow' => '#4cc9f0', // snowflake
            'svg' => '<svg viewBox="0 0 100 100"><polygon points="50,4 90,27 90,73 50,96 10,73 10,27" 
                fill="#06283d" stroke="#4cc9f0" 
                stroke-width="5" stroke-linejoin="round"/><line x1="50" y1="4" x2="50" y2="96" 
                stroke="#4cc9f0" stroke-width="2" opacity="0.4"/><line x1="10" y1="27" x2="90" y2="73" 
                stroke="#4cc9f0" stroke-width="2" opacity="0.4"/><line x1="90" y1="27" x2="10" y2="73" 
                stroke="#4cc9f0" stroke-width="2" opacity="0.4"/></svg>'
        ],
        [
            'glow' => '#fca311', // bell
            'svg' => '<svg viewBox="0 0 100 100">
                <path d="M50,12 C30,12 22,30 22,55 C22,70 10,78 10,82 L90,82 C90,78 78,70 78,55 C78,30 70,12 50,12 Z" 
                fill="#331e00" stroke="#fca311" stroke-width="5" 
                stroke-linejoin="round"/><circle cx="50" cy="88" r="8" fill="#fca311"/></svg>'
        ],
        [
            'glow' => '#06d6a0', // crystal
            'svg' => '<svg viewBox="0 0 100 100"><polygon points="50,4 92,50 50,96 8,50" 
                fill="#032b20" stroke="#06d6a0" stroke-width="5" stroke-linejoin="round"/></svg>'
        ]
    ];

    $garlandRow = 0;

    for ($level = 2; $level <= $maxLevel; $level++) {
        echo '<div class="node">';

        $leavesCount = pow(2, $level - 1);

        for ($i = 0; $i < $leavesCount; $i++) 
        {
            if ($level >= 3 && $i % 2 != 0) 
            {          
                $tech = $technologies[$techIndex % count($technologies)];

                echo '<div class="leaf tech-ball" style="background-color: ' . $tech['color'] . '; color: ' 
                    . $tech['text'] . ';">' . $tech['name'] . '</div>';
                $techIndex++;
            } else 
            {
                echo '<div class="leaf">' . $level . '</div>';
            }
        }

        echo '</div>';

        if ($level < $maxLevel) {
            $shapeData = $shapes[$garlandRow % count($shapes)];
            // figures number increases under rows: 3, 5, 7...
            $ornamentsCount = ($level == 4) ? 11 : ($level * 2 - 1);

            echo '<div class="node garland-floor">';
            for ($g = 0; $g < $ornamentsCount; $g++) {
                $randDelay = (rand(0, 29) / 10) . 's';
                echo '<div class="ornament" style="--glow: ' . $shapeData['glow']
                    . '; --row: ' . $garlandRow . '; --index: ' . $fibIndex . '; --rand-delay: '
                    . $randDelay . ';">';
                echo $shapeData['svg'];
                echo '<span class="number">' . $fib[$fibIndex++] . '</span>';
                echo '</div>';
            }
            echo '</div>';

            $garlandRow++;
        }
    }
}

?>