<?php
$numbers = array(3, 7, 9, -4, 10, 12, 15, 20, 8, 2);

foreach ($numbers as $num) {
    if ($num < 0) {
        echo "Negative number encountered: $num. Stopping input.";
        break;
    }
    echo $num . " ";
}
?>
