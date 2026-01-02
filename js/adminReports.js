// /* Attendance */
// fetch("../../backend/api/report_attendance.php", {
//     credentials: "same-origin"
// })
// .then(res => res.json())
// .then(data => {
//     let rows = "";
//     data.forEach(r => {
//         rows += `<tr>
//           <td>${r.employee_id}</td>
//           <td>${r.username}</td>
//           <td>${r.punch_date}</td>
//           <td>${r.punch_in ?? '-'}</td>
//           <td>${r.punch_out ?? '-'}</td>
//         </tr>`;
//     });
//     document.getElementById("attendanceReport").innerHTML = rows;
// });

// /* Leaves */
// fetch("../../backend/api/report_leaves.php", {
//     credentials: "same-origin"
// })
// .then(res => res.json())
// .then(data => {
//     let rows = "";
//     data.forEach(r => {
//         rows += `<tr>
//           <td>${r.employee_id}</td>
//           <td>${r.username}</td>
//           <td>${r.from_date}</td>
//           <td>${r.to_date}</td>
//           <td>${r.reason}</td>
//           <td>${r.status}</td>
//         </tr>`;
//     });
//     document.getElementById("leaveReport").innerHTML = rows;
// });

// /* Advance Salary */
// fetch("../../backend/api/report_advance.php", {
//     credentials: "same-origin"
// })
// .then(res => res.json())
// .then(data => {
//     let rows = "";
//     data.forEach(r => {
//         rows += `<tr>
//           <td>${r.employee_id}</td>
//           <td>${r.username}</td>
//           <td>${r.amount}</td>
//           <td>${r.reason}</td>
//           <td>${r.status}</td>
//           <td>${r.applied_at}</td>
//         </tr>`;
//     });
//     document.getElementById("advanceReport").innerHTML = rows;
// });
