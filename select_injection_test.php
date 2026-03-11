<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดข้อมูลลูกค้า</title>
</head>

<body>

    <h3>ข้อมูลลูกค้ารายบุคคล</h3>

    <?php
    require 'connect.php';

    if (isset($_GET['CustomerID'])) {
        $id = $_GET['CustomerID'];

        // ดึงข้อมูลลูกค้า + ดึงชื่อประเทศมาแสดง
        $sql = "SELECT c.*, co.CountryName 
                FROM customer c 
                JOIN country co ON c.CountryCode = co.CountryCode 
                WHERE c.CustomerID = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
    ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <td><b>รหัสลูกค้า:</b></td>
                    <td><?= htmlspecialchars($result['CustomerID']) ?></td>
                </tr>
                <tr>
                    <td><b>ชื่อ-นามสกุล:</b></td>
                    <td><?= htmlspecialchars($result['Name']) ?></td>
                </tr>
                <tr>
                    <td><b>วันเดือนปีเกิด:</b></td>
                    <td><?= htmlspecialchars($result['Birthdate']) ?></td>
                </tr>
                <tr>
                    <td><b>อีเมล:</b></td>
                    <td><?= htmlspecialchars($result['Email']) ?></td>
                </tr>
                <tr>
                    <td><b>ประเทศ:</b></td>
                    <td><?= htmlspecialchars($result['CountryName']) ?></td>
                </tr>
                <tr>
                    <td><b>ยอดหนี้สะสม:</b></td>
                    <td>
                        <?php
                        if ($result['OutstandingDebt'] > 0) {
                            echo "<font color='red'>" . number_format($result['OutstandingDebt'], 2) . " บาท</font>";
                        } else {
                            echo number_format($result['OutstandingDebt'], 2) . " บาท";
                        }
                        ?>
                    </td>
                </tr>
            </table>
    <?php
        } else {
            echo "<p><font color='red'>ไม่พบข้อมูลลูกค้ารายนี้ในระบบ</font></p>";
        }
    } else {
        echo "<p>กรุณาเลือกลูกค้าที่ต้องการดูข้อมูล</p>";
    }
    ?>

    <br><br>
    <a href="index.php"><button>กลับหน้าแรก</button></a>

</body>

</html>