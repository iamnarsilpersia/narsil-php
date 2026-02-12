<?php

echo "Numbers from 1 to 20:\n";
for ($i = 1; $i <= 20; $i++) {
    echo $i . " ";
}

echo "\n\nType 'even' to see all the even numbers: ";

$ask = trim(fgets(STDIN));

echo "\nResult:\n";

for ($i = 1; $i <= 20; $i++) {
    if ($ask == "even" && $i % 2 == 0) {
        echo $i . " ";
    }
}

echo "\n";

?>
