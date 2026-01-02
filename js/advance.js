// async function applyAdvance() {
//     const amount = document.getElementById("amount").value;
//     const reason = document.getElementById("adv_reason").value;

//     const res = await fetch("backend/api/apply_advance.php", {
//         method: "POST",
//         headers: { "Content-Type": "application/json" },
//         body: JSON.stringify({ amount, reason }),
//         credentials: "same-origin"
//     });

//     const data = await res.json();
//     document.getElementById("advMsg").innerHTML = data.message;
// }
