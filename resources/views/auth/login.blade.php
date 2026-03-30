<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login LABSCHOOL</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:sans-serif;
}

.login-wrapper{
    perspective:1000px;
}

.login-card{
    width:420px;
    background:white;
    padding:35px;
    border-radius:16px;
    box-shadow:0 20px 50px rgba(0,0,0,.2);
    transition:all .5s ease;
}

.login-card.admin{
    border-top:6px solid #2563eb;
}

.login-card.siswa{
    border-top:6px solid #16a34a;
}

/* TITLE */
.title{
    text-align:center;
    font-weight:600;
    margin-bottom:25px;
}

/* ANIMATION */
.fade-switch{
    animation:fade .4s ease;
}

@keyframes fade{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

/* SWITCH BUTTON */
.switch-mode{
    cursor:pointer;
    font-size:14px;
    text-align:center;
    margin-top:15px;
    color:#666;
}

.switch-mode span{
    font-weight:bold;
    color:#2563eb;
}

/* BUTTON */
.btn-login{
    width:100%;
}

</style>
</head>

<body>

<div class="login-wrapper">

<div id="loginCard" class="login-card admin">

<h4 id="title" class="title"> Login Admin</h4>

<form method="POST" id="loginForm">
@csrf

<!-- ADMIN FIELD -->
<div id="adminField">
    <input class="form-control mb-3"
        type="text"
        name="username"
        placeholder="Username Admin">
</div>

<!-- SISWA FIELD -->
<div id="siswaField" style="display:none;">
    <input class="form-control mb-3"
        type="text"
        name="nis"
        placeholder="NIS Siswa">
</div>

<input class="form-control mb-3"
    type="password"
    name="password"
    placeholder="Password"
    required>

<button id="submitBtn"
    formaction="{{ route('login.admin') }}"
    class="btn btn-primary btn-login">
    Login Admin
</button>

</form>

<div class="switch-mode" onclick="switchMode()">
    Login sebagai <span id="switchText">Siswa</span>
</div>

</div>
</div>

<script>

let mode = "admin";

function switchMode(){

    const card = document.getElementById('loginCard');
    const title = document.getElementById('title');
    const adminField = document.getElementById('adminField');
    const siswaField = document.getElementById('siswaField');
    const submitBtn = document.getElementById('submitBtn');
    const switchText = document.getElementById('switchText');

    card.classList.remove('fade-switch');
    void card.offsetWidth;
    card.classList.add('fade-switch');

    if(mode === "admin"){

        mode = "siswa";

        card.classList.remove("admin");
        card.classList.add("siswa");

        title.innerHTML = " Login Siswa";

        adminField.style.display = "none";
        siswaField.style.display = "block";

        submitBtn.className = "btn btn-success btn-login";
        submitBtn.innerText = "Login Siswa";
        submitBtn.setAttribute("formaction","{{ route('login.siswa') }}");

        switchText.innerText = "Admin";

    }else{

        mode = "admin";

        card.classList.remove("siswa");
        card.classList.add("admin");

        title.innerHTML = " Login Admin";

        adminField.style.display = "block";
        siswaField.style.display = "none";

        submitBtn.className = "btn btn-primary btn-login";
        submitBtn.innerText = "Login Admin";
        submitBtn.setAttribute("formaction","{{ route('login.admin') }}");

        switchText.innerText = "Siswa";
    }
}

</script>

</body>
</html>