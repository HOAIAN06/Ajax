<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Ajax - Danh sách lớp</title>
	<link href="style/style.css" type="text/css" rel="stylesheet">
	<style>
		body { font-size: 11pt; }
		div { padding: 3px 5px; font: normal 13pt Arial; }
		table { background-color: #eaeaea; border-collapse: collapse; }
		td { font: normal 11pt Arial; border: 1px solid #ccc; padding: 5px; }
		.hd { background-color: navy; color: white; }
	</style>

	<script>
		function sendajax() {
			let lop = document.getElementById("lop").value;
			let objds = document.getElementById("ds");
			let xml = new XMLHttpRequest();

			xml.onreadystatechange = function() {
				if (xml.readyState == 4 && xml.status == 200) {
					objds.innerHTML = xml.responseText;
				}
			};

			let url = "ds.php?lop=" + lop;
			xml.open("GET", url, true); // true = bất đồng bộ
			xml.send();
		}
	</script>
</head>

<body>
	<h3>In danh sách theo từng lớp</h3>
	<?php
	include("../inc/connect.inc");

	function initClass($con) {
		$sql = "SELECT DISTINCT lop FROM sinhvien";
		$rs = mysqli_query($con, $sql);
		$str = "Chọn lớp: <select id='lop' onchange='sendajax();'>";
		$str .= "<option value=''>--Chọn lớp--</option>";
		while ($row = mysqli_fetch_array($rs)) {
			$str .= "<option value='{$row['lop']}'>{$row['lop']}</option>";
		}
		$str .= "</select>";
		echo $str;
	}

	initClass($con);
	?>
	<hr>
	<div id="ds">Danh sách</div>
</body>
</html>
