<?php
$title = "Happy New Year (X-mas tree)";

function renderTree($maxLevel = 4)
{
    for ($level = 1; $level <= $maxLevel; $level++)
    {
        echo '<div class="node">';//row

        $leavesCount = pow(2, $level - 1);

        for ($i = 0; $i < $leavesCount; $i++)
        {
            echo '<div class="leaf">' . $level . '</div>';
        }
        echo '</div>';
    }
}

?>