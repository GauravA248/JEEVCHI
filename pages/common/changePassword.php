<!DOCTYPE html>
<html>
<head>
  <title>Change Password</title>
</head>
<body>

<h2>Change Your Password</h2>

<input type="password" id="newPass" placeholder="New Password" />
<button onclick="changePass()">Update</button>

<script>
async function changePass() {
    const password = document.getElementById("newPass").value;

    const res = await fetch("backend/api/changePassword.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ password })
    });

    const data = await res.json();

    if (data.status === "password_updated") {
        alert("Password updated. Please login again.");
        window.location.href = "login.html";
    } else {
        alert(data.error);
    }
}
</script>

</body>
</html>
