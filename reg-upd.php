<html>
<head>
    <title>Registration Details - 020</title>
</head>
<body>
    <?php
    require "connect.php";
    
    $sql = "SELECT 
                c.courseID, 
                c.course_name, 
                c.credit, 
                rd.grade, 
                r.term, 
                r.register_time 
            FROM course c
            INNER JOIN register_detail rd ON c.courseID = rd.courseID
            INNER JOIN register r ON rd.registerID = r.registerID";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    ?>
    
    <table width="850" border="1">
        <tr>
            <th width="100">รหัสวิชา</th>
            <th width="200">ชื่อวิชา</th>
            <th width="80">หน่วยกิต</th>
            <th width="80">เกรด</th>
            <th width="80">เทอม</th>
            <th width="120">ปีที่สมัคร</th>
        </tr>

        <?php
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
                <td align="center">
                    <a href="reg-detail.php?courseID=<?php echo $result['courseID']; ?>">
                        <?php echo $result["courseID"]; ?>
                    </a>
                </td>
                <td style="padding-left: 10px;"><?php echo $result["course_name"]; ?></td>
                <td align="center"><?php echo $result["credit"]; ?></td>
                <td align="center"><strong><?php echo $result["grade"]; ?></strong></td>
                <td align="center"><?php echo $result["term"]; ?></td>
                <td align="center"><?php echo $result["register_time"]; ?></td>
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