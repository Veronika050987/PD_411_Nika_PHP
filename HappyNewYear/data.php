<?php
$title = "Happy New Year (X-mas tree)";

function renderTree($maxLevel = 5)
{
    $technologies = [
        ['name' => 'HTML', 'color' => '#E34F26', 'text' => '#fff'], // Оранжевый
        ['name' => 'JS', 'color' => '#F7DF1E', 'text' => '#000'], // Желтый
        ['name' => 'C#', 'color' => '#9B4F96', 'text' => '#fff'], // Фиолетовый
        ['name' => 'PHP', 'color' => '#777BB4', 'text' => '#fff'], // Сине-фиолетовый
        ['name' => 'C++', 'color' => '#00599C', 'text' => '#fff'], // Синий
        ['name' => 'FreeBSD', 'color' => '#AB2B28', 'text' => '#fff']  // Красный
    ];

    $techIndex = 0;

    for ($level = 2; $level <= $maxLevel; $level++) {
        echo '<div class="node">';

        $leavesCount = pow(2, $level - 1);

        for ($i = 0; $i < $leavesCount; $i++) {
            // Вставляем гирлянду начиная с 3-го уровня, чередуя с зелеными
            if ($level >= 3 && $i % 2 != 0) {
                // Берем технологию по кругу (остаток от деления)
                $tech = $technologies[$techIndex % count($technologies)];

                echo '<div class="leaf tech-ball" style="background-color: ' . $tech['color'] . '; color: ' 
                    . $tech['text'] . ';">' . $tech['name'] . '</div>';
                $techIndex++;
            } else {
                // Обычный зеленый лист
                echo '<div class="leaf">' . $level . '</div>';
            }
        }

        //for ($i = 0; $i < $leavesCount; $i++)
        //{
        //    echo '<div class="leaf">' . $level . '</div>';
        //}
        echo '</div>';
    }
}

?>