<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $num = $_POST['num'];
    $length = strlen((string)$num);
    echo "ค่าที่รับมาคือ : $num<br>";
    echo "ชนิดข้อมูลเป็น string($length): '$num' <br> --------------------------------- <br>";
    echo "SWITCH<br> --------------------------------- <br>";

    switch (true) {
        case ($num % 2 == 0):
            echo "$num เป็นเลขคู่ (pair)";
            break;
        case ($num % 2 != 0):
            echo "$num เป็นเลขคี่ (odd)";
            break;
    }
    ?>

    <br><br>
    <a href="lab01_numberCheck.html">
        <button>Back</button>
    </a>
</body>

</html>