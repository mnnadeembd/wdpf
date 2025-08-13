<?php
$isLogin = true;
if ($isLogin) {
    echo "Welcome!<br> ";
} else {
    echo "Please Login <br>";
}

$html = "<ol>";
for ($i=1; $i <= 10; $i++) { 
    echo "$i I love you so much.<br>";
}
$html .= "</ol>";
?>