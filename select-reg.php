<html>
<head>
    <title>Registration 020</title>
</head>
<body>
    <?php
    require "connect.php";
    $sql = "SELECT course.courseID, course.course_name, course.credit, register_detail.grade, register.term, register.register_time 
            FROM course, register_detail, register 
            WHERE course.courseID = register_detail.courseID";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    ?>

    <table width="800" border="1">
        <tr>
            <th width="100">รหัสวิชา</th>
            <th width="200">ชื่อวิชา</th>
            <th width="80">หน่วยกิต</th>
            <th width="70">เกรด</th>
            <th width="70">เทอม</th>
            <th width="150">ปีที่สมัคร</th>
        </tr>

        <?php
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
                <td><?php echo $result["courseID"]; ?></td>
                <td><?php echo $result["course_name"]; ?></td>
                <td><?php echo $result["credit"]; ?></td>
                <td><?php echo $result["grade"]; ?></td>
                <td><?php echo $result["term"]; ?></td>
                <td><?php echo $result["register_time"]; ?></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <?php
    $conn = null;
    ?>
</body>
</html>