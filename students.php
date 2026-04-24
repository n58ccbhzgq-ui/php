 <?php 
 <?php

$std = [
    ["name" => "Ali", "grade" => 95, "age" => 20],
    ["name" => "Sara", "grade" => 85, "age" => 21],
    ["name" => "Omar", "grade" => 75, "age" => 19],
    ["name" => "Lina", "grade" => 65, "age" => 22],
    ["name" => "Mona", "grade" => 50, "age" => 20]
];
function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Students Table</h2>

<table border="1">
    <tr>
        <th>الاسم</th>
        <th>الدرجة</th>
        <th>العمر</th>
        <th>الحالة</th>
    </tr>

    
?>