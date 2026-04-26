<?php

$students = [
    ["name" => "أماني", "grade" => 95, "age" => 20],
    ["name" => "خالد", "grade" => 82, "age" => 21],
    ["name" => "رنا", "grade" => 74, "age" => 22],
    ["name" => "سعيد", "grade" => 65, "age" => 19],
    ["name" => "هنا", "grade" => 45, "age" => 20],
];

// دالة حساب الحالة (ممتاز، جيد جدا، الخ)
function calculateStatus($grade) {
    if ($grade >= 90) { return "ممتاز"; }
    elseif ($grade >= 80) { return "جيد جداً"; }
    elseif ($grade >= 70) { return "جيد"; }
    elseif ($grade >= 60) { return "مقبول"; }
    else { return "راسب"; }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تكليف الويب</title>
    <style>
        table { width: 60%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #333; padding: 10px; text-align: center; }
        th { background-color: #ddd; }
    </style>
</head>
<body>
    <h2>كشف درجات الطلاب</h2>
    <table>
        <tr>
            <th>الاسم</th>
            <th>العمر</th>
            <th>الدرجة</th>
            <th>الحالة</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo $student['grade']; ?></td>
            <td><?php echo calculateStatus($student['grade']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div style="background: #f0f0f0; padding: 15px; width: 60%;">
        <h3>الإحصائيات المطلوبة:</h3>
        <?php
            $grades_only = array_column($students, 'grade');
            $avg = array_sum($grades_only) / count($students);
            $success = 0;
            foreach($grades_only as $g) if($g >= 60) $success++;
        ?>
        <p>أعلى درجة: <?php echo max($grades_only); ?></p>
        <p>أقل درجة: <?php echo min($grades_only); ?></p>
        <p>معدل الدرجات: <?php echo $avg; ?></p>
        <p>عدد الناجحين: <?php echo $success; ?></p>
    </div>
</body>
</html>
