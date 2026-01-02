// async function applyLeave() {
//     const from_date = document.getElementById("from_date").value;
//     const to_date = document.getElementById("to_date").value;
//     const reason = document.getElementById("reason").value;

//     const res = await fetch("backend/api/apply_leave.php", {
//         method: "POST",
//         headers: { "Content-Type": "application/json" },
//         body: JSON.stringify({ from_date, to_date, reason }),
//         credentials: "same-origin"
//     });

//     const data = await res.json();
//     document.getElementById("leaveMsg").innerHTML = data.message;
// }
