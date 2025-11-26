<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tìm kiếm học phần</title>
<style>
body{font-family: Arial; margin:30px;}
input[type=text]{width:300px; padding:8px; font-size:13pt;}
#suggestions{
    border:1px solid #ccc;
    width:300px;
    display:none;
    position:absolute;
    background:white;
    z-index:1000;
}
#suggestions div{
    padding:6px;
    cursor:pointer;
}
#suggestions div:hover{
    background:#eaeaea;
}
</style>

<script>
function searchData(str){
    if(str.length == 0){
        document.getElementById("suggestions").style.display = "none";
        return;
    }
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            var box = document.getElementById("suggestions");
            box.innerHTML = this.responseText;
            box.style.display = "block";
        }
    };
    xhttp.open("GET", "search.php?q=" + encodeURIComponent(str), true);
    xhttp.send();
}

function selectItem(value){
    document.getElementById("keyword").value = value;
    document.getElementById("suggestions").style.display = "none";
}
</script>
</head>

<body>
<h3>Tìm kiếm tên học phần</h3>
<input type="text" id="keyword" onkeyup="searchData(this.value)" placeholder="Nhập tên học phần...">
<div id="suggestions"></div>
</body>
</html>
