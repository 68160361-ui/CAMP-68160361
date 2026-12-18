<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>

    <!-- ดึงฟอนต์ Prompt จาก Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- เชื่อมไฟล์ mycss.css -->
    <link rel="stylesheet" href="{{ asset('mycss.css') }}">
</head>
<body>

    <div class="form-card">
        <h3>Workshop #HTML - FORM</h3>

        <form action="#" method="get">
            <table class="form-table">
                <tr>
                    <td class="label">ชื่อ</td>
                    <td><input type="text" name="first_name" placeholder="กรอกชื่อ" /></td>
                </tr>

                <tr>
                    <td class="label">สกุล</td>
                    <td><input type="text" name="last_name" placeholder="กรอกนามสกุล" /></td>
                </tr>

                <tr>
                    <td class="label">วัน/เดือน/ปีเกิด</td>
                    <td><input type="date" name="birthday" /></td>
                </tr>

                <tr>
                    <td class="label">อายุ</td>
                    <td><input type="text" name="age" placeholder="กรอกอายุ" /></td>
                </tr>

                <tr>
                    <td class="label">เพศ</td>
                    <td class="inline-options">
                        <label><input type="radio" name="gender" value="male" /> ชาย</label>
                        <label><input type="radio" name="gender" value="female" /> หญิง</label>
                    </td>
                </tr>

                <tr>
                    <td class="label">รูปภาพ</td>
                    <td><input type="file" name="picture" /></td>
                </tr>

                <tr>
                    <td class="label" style="vertical-align: top; padding-top: 12px;">ที่อยู่</td>
                    <td><textarea name="adress" rows="4" placeholder="กรอกที่อยู่"></textarea></td>
                </tr>

                <tr>
                    <td class="label">สีที่ชอบ</td>
                    <td>
                        <select name="favorite_color">
                            <option value="red">สีแดง</option>
                            <option value="green">สีเขียว</option>
                            <option value="blue">สีน้ำเงิน</option>
                            <option value="yellow">สีเหลือง</option>
                            <option value="purple">สีม่วง</option>
                            <option value="pink">สีชมพู</option>
                            <option value="black">สีดำ</option>
                            <option value="white">สีขาว</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td class="label">แนวเพลงที่ชอบ</td>
                    <td class="inline-options">
                        <label><input type="radio" name="music_genre" value="เพื่อชีวิต" /> เพื่อชีวิต</label>
                        <label><input type="radio" name="music_genre" value="ลูกทุ่ง" /> ลูกทุ่ง</label>
                        <label><input type="radio" name="music_genre" value="อื่นๆ" /> อื่นๆ</label>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="checkbox-row">
                        <label>
                            <input type="checkbox" name="subscribe" /> ยินยอมให้เก็บข้อมูล
                        </label>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="button-row">
                        <input type="reset" value="Reset" class="btn btn-reset" />
                        <input type="submit" value="Submit" class="btn btn-submit" />
                    </td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>