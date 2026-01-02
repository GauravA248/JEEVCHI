// document.getElementById("empForm").addEventListener("submit", async function(e) {
//     e.preventDefault();

//     const username = document.getElementById("username").value;

//     const res = await fetch("backend/api/create_employee.php", {
//         method: "POST",
//         headers: { "Content-Type": "application/json" },
//         body: JSON.stringify({ username }),
//         credentials: "same-origin"
//     });

//     const data = await res.json();

//     if (data.status === "success") {
//         document.getElementById("result").innerHTML = `
//           <div class="alert alert-success">
//             <b>Employee Created</b><br>
//             Employee ID: ${data.employee_id}<br>
//             OTP: ${data.otp}
//           </div>`;
//     } else {
//         document.getElementById("result").innerHTML =
//           `<div class="alert alert-danger">${data.message}</div>`;
//     }
// });
