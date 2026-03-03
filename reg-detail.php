<html>

<head>
    <title>detail 020</title>
</head>

<body>
    <?php
    if (isset($_GET["courseID"])) {
        $strCustomerID = $_GET["courseID"];
    }
    echo $strCustomerID;

    require "connect.php";
    $sql = "SELECT * FROM register_detail WHERE courseID =?";
    $params = array($strCustomerID);
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <table width="300" border="1">
        <tr>
            <th width="325">รหัสลูกค้าสมาชิก</th>
            <td width="240"><?php echo $result["registerID"]; ?></td>
        </tr>
        <tr>
            <th width="130">รหัสวิชา</th>
            <td><?php echo $result["courseID"]; ?></td>
        </tr>
        <tr>
            <th width="130">เกรด</th>
            <td><?php echo $result["grade"]; ?></td>
        </tr>

    </table>
    <?php
    $conn = null;
    ?>
</body>

</html>