<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ระบบลงทะเบียน</title>
</head>

<body>
	<form action="insertdata.php" method="post">
		<h2 align="center">ระบบลงทะเบียนข้อมูลนักเรียน(Student Registration System)</h2>
		<hr width="50%">
		
		<label for="prefix">คำนำหน้า :</label>
		<select name="prefix">
		<option value="">--เลือกคำนำหน้า--</option>
		<option value="เด็กชาย">เด็กชาย</option>
		<option value="เด็กหญิง">เด็กหญิง</option>
		<option value="นาย">นาย</option>
		<option value="นางสาว">นางสาว</option>
		</select><br><p></p>
		
		<label for="firstname">ชื่อ :</label>
			<input type="text" name="firstname">
		<label for="lastname">นามสกุล :</label>
			<input type="text" name="lastname"><p>
		
	
		<label for="nickname">ชื่อเล่น :</label>
			<input type="text" name="nickname"><p>
	
		
		<label for="gender">--เพศ--</label><p></p>
			<input type="radio" name="a1" value="ชาย">
		<label for="a1">ชาย</label><p></p>
			<input type="radio" name="a1" value="หญิง">
		<label for="a2">หญิง</label><p></p>
		
		<label for="classroom">--ระดับชั้น-- :</label>
		<select name="classroom">
		<option value="">--ระดับชั้น--</option>
		<option value="ม.1">ม.1</option>
		<option value="ม.2">ม.2</option>
		<option value="ม.3">ม.3</option>
		<option value="ม.4">ม.4</option>
		<option value="ม.5">ม.5</option>
		<option value="ม.6">ม.6</option>
		</select><br><p></p>
	
		<label for="study_plan">--แผนการเรียน--</label>
		<select name="study_plan">
		<option value="">--แผนการเรียน--</option>
		<option value="วิทยาศาสตร-คณิตศาสตร"วิทยาศาสตร-คณิตศาสตร</option>
		<option value="ภาษาอังกฤษ-คณิตศาสตร์">ภาษาอังกฤษ-คณิตศาสตร์</option>
		<option value="ภาษาอังกฤษ-ภาษาจีน">ภาษาอังกฤษ-ภาษาจีน</option>
		<option value="อื่นๆ">อื่นๆ</option>
		</select><br><p></p>
	
		<label for="phone">เบอร์โทรศัพท์ :</label>
			<input type="text" name="phone"><p>
	
		<p><button type="reset">ยกเลิก</button> <button type="submit">ยืนยัน</button></p>
	
	
</body>
</html>