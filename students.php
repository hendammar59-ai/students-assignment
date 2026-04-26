<?php

$students = array(
    "Ahmad" => array("grade" => 85, "age" => 20),
    "Sara"  => array("grade" => 92, "age" => 19),
    "Omar"  => array("grade" => 76, "age" => 21),
    "Lina"  => array("grade" => 88, "age" => 20),
    "Khaled"=> array("grade" => 95, "age" => 22)
);

function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    elseif ($grade >= 80) return "جيد جدا";
    elseif ($grade >= 70) return "جيد";
    elseif ($grade >= 60) return "مقبول";
    else return "راسب";
}

$total = 0;
$max = -1;
$min = 101;
$passed = 0;
$count = count($students);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Students List</h2>

<table border="1">
<tr>
    <th>الاسم</th>
    <th>العمر</th>
    <th>الدرجة</th>
    <th>الحالة</th>
</tr>
<?php foreach ($students as $name => $data) {

$total += $data["grade"];

if ($data["grade"] > $max) $max = $data["grade"];
if ($data["grade"] < $min) $min = $data["grade"];
if ($data["grade"] >= 60) $passed++;

?>
<tr>
    <td><?php echo $name; ?></td>
    <td><?php echo $data["age"]; ?></td>
    <td><?php echo $data["grade"]; ?></td>
    <td><?php echo calculateStatus($data["grade"]); ?></td>
</tr>
<?php } ?>
</table>

<hr>

<p>أعلى درجة: <?php echo $max; ?></p>
<p>أقل درجة: <?php echo $min; ?></p>
<p>المعدل: <?php echo $total / $count; ?></p>
<p>الناجحين: <?php echo $passed; ?></p>

</body>
</html>

