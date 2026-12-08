
<!DOCTYPE html>
<html>
<body>

<?php

$user = $_GET["user"] ?? 0;

if ($user == 1) {
    echo "Hej användare 1!";
} else {
    echo "Hej användare 2!";
}

?>

</body>
</html>
