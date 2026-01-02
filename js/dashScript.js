// // TOGGLE SIDEBAR
// const menuBar = document.querySelector('#content nav .bx.bx-menu');
// const sidebar = document.getElementById('sidebar');

// menuBar.addEventListener('click', function () {
// 	sidebar.classList.toggle('hide');
// })

// const searchButton = document.querySelector('#content nav form .form-input button');
// const searchButtonIcon = document.querySelector('#content nav form .form-input button .bx');
// const searchForm = document.querySelector('#content nav form');

// searchButton.addEventListener('click', function (e) {
// 	if (window.innerWidth < 576) {
// 		e.preventDefault();
// 		searchForm.classList.toggle('show');
// 		if (searchForm.classList.contains('show')) {
// 			searchButtonIcon.classList.replace('bx-search', 'bx-x');
// 		} else {
// 			searchButtonIcon.classList.replace('bx-x', 'bx-search');
// 		}
// 	}
// })

// if (window.innerWidth < 768) {
// 	sidebar.classList.add('hide');
// } else if (window.innerWidth > 576) {
// 	searchButtonIcon.classList.replace('bx-x', 'bx-search');
// 	searchForm.classList.remove('show');
// }

// window.addEventListener('resize', function () {
// 	if (this.innerWidth > 576) {
// 		searchButtonIcon.classList.replace('bx-x', 'bx-search');
// 		searchForm.classList.remove('show');
// 	}
// })

// const switchMode = document.getElementById('switch-mode');

// switchMode.addEventListener('change', function () {
// 	if (this.checked) {
// 		document.body.classList.add('dark');
// 	} else {
// 		document.body.classList.remove('dark');
// 	}
// })
// const pageContent = document.getElementById("pageContent");

// document.querySelectorAll("[data-page]").forEach(link => {
//     link.addEventListener("click", e => {
//         e.preventDefault();
//         const page = link.getAttribute("data-page");

//         fetch(page)
//             .then(res => res.text())
//             .then(html => {
//                 pageContent.innerHTML = html;

//                 // 🔥 CALL ADMIN FUNCTIONS BASED ON PAGE
//                 if (page === "../../pages/admin-leave.html") {
//                     loadAdminLeaves();
//                 }

//                 if (page === "../../pages/admin-payment.php") {
//                     loadAdminPayments();
//                 }

//                 if (page === "../../pages/admin-attendance.html") {
//                     loadAdminAttendance();
//                 }

//                 if (page === "../../pages/admin-activity.html") {
//                     loadAdminActivity();
//                 }
//                 if (page === "dashboard.html") {
//                     loadAdminStats();
//                 }
//                 if (page === "dashboard.html") {
//                     loadAdminStats();
//                     loadAttendanceChart();
//                     loadLeaveChart();
//                 }
//                 if (page === "dashboard.html") {
//                     populateYears("leaveYear");
//                     populateYears("paymentYear");

//                     applyLeaveFilter();
//                     applyPaymentFilter();
//                 }


//             })
//             .catch(() => {
//                 pageContent.innerHTML = "<p>Error loading page</p>";
//             });
//     });
// });




// async function loadAdminLeaves() {
//     const res = await fetch("/jeevchi/backend/api/leaves.php", {
//         credentials: "same-origin"
//     });
//     const leaves = await res.json();

//     const table = document.getElementById("leaveTableBody");
//     if (!table) return;

//     table.innerHTML = "";

//     leaves.forEach(l => {
//         table.innerHTML += `
//             <tr>
//                 <td>${l.username}</td>
//                 <td>${l.start_date}</td>
//                 <td>${l.end_date}</td>
//                 <td>${l.reason}</td>
//                 <td>${l.status}</td>
//                 <td>
//                     <button onclick="updateLeave(${l.id}, 'approved')">Approve</button>
//                     <button onclick="updateLeave(${l.id}, 'rejected')">Reject</button>
//                 </td>
//             </tr>
//         `;
//     });
// }

// async function updateLeave(id, status) {
//     await fetch("/jeevchi/backend/api/leaves.php", {
//         method: "PUT",
//         headers: { "Content-Type": "application/x-www-form-urlencoded" },
//         body: `id=${id}&status=${status}&remark=Reviewed`,
//         credentials: "same-origin"
//     });

//     Swal.fire("Updated", "Leave status updated", "success");
//     loadAdminLeaves();
// }
// async function loadAdminPayments() {
//     const res = await fetch("../../backend/api/payments.php", {
//         credentials: "same-origin"
//     });
//     const payments = await res.json();

//     const table = document.getElementById("paymentTableBody");
//     if (!table) return;

//     table.innerHTML = "";

//     payments.forEach(p => {
//         table.innerHTML += `
//             <tr>
//                 <td>${p.username}</td>
//                 <td>${p.type}</td>
//                 <td>${p.amount}</td>
//                 <td>${p.reason}</td>
//                 <td>${p.status}</td>
//                 <td>
//                     <button onclick="updatePayment(${p.id}, 'approved')">Approve</button>
//                     <button onclick="updatePayment(${p.id}, 'rejected')">Reject</button>
//                 </td>
//             </tr>
//         `;
//     });
// }

// async function updatePayment(id, status) {
//     await fetch("backend/api/payments.php", {
//         method: "PUT",
//         headers: { "Content-Type": "application/x-www-form-urlencoded" },
//         body: `id=${id}&status=${status}&remark=Approved`,
//         credentials: "same-origin"
//     });

//     Swal.fire("Success", "Payment updated", "success");
//     loadAdminPayments();
// }
// async function loadAdminAttendance() {
//     const res = await fetch("/jeevchi/backend/api/attendance.php", {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const table = document.getElementById("attendanceTableBody");
//     if (!table) return;

//     table.innerHTML = "";

//     data.forEach(a => {
//         table.innerHTML += `
//             <tr>
//                 <td>${a.username}</td>
//                 <td>${a.punch_in || '-'}</td>
//                 <td>${a.punch_out || '-'}</td>
//                 <td>${a.hours_worked || '-'}</td>
//             </tr>
//         `;
//     });
// }
// async function loadAdminActivity() {
//     const res = await fetch("backend/api/activity.php", {
//         credentials: "same-origin"
//     });
//     const logs = await res.json();

//     const table = document.getElementById("activityTableBody");
//     if (!table) return;

//     table.innerHTML = "";

//     logs.forEach(log => {
//         table.innerHTML += `
//             <tr>
//                 <td>${log.username}</td>
//                 <td>${log.action_type}</td>
//                 <td>${log.description}</td>
//                 <td>${log.created_at}</td>
//             </tr>
//         `;
//     });
// }
// async function loadAdminStats() {
//     const res = await fetch("/jeevchi/backend/api/adminStats.php", {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     document.getElementById("statUsers").textContent = data.totalUsers;
//     document.getElementById("statAttendance").textContent = data.todayAttendance;
//     document.getElementById("statLeaves").textContent = data.pendingLeaves;
//     document.getElementById("statPayments").textContent = data.pendingPayments;
// }

// async function loadAdminNotifications() {
//     const res = await fetch("backend/api/adminStats.php", {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const totalPending = data.pendingLeaves + data.pendingPayments;
//     const badge = document.getElementById("notifBadge");

//     if (totalPending > 0) {
//         badge.textContent = totalPending;
//         badge.style.display = "inline-block";
//     } else {
//         badge.style.display = "none";
//     }
// }

// function deleteEmp(id) {
//     Swal.fire({
//         title: "Delete employee?",
//         showCancelButton: true
//     }).then(async res => {
//         if (res.isConfirmed) {
//             await fetch("backend/api/employees.php", {
//                 method: "DELETE",
//                 headers: { "Content-Type": "application/x-www-form-urlencoded" },
//                 body: `id=${id}`,
//                 credentials: "same-origin"
//             });
//             loadEmployees();
//         }
//     });
// }

// function editEmp(id) {
//     Swal.fire({
//         title: "Edit Employee",
//         html: `
//             <input id="eName" class="swal2-input" placeholder="Name">
//             <input id="eEmail" class="swal2-input" placeholder="Email">
//             <input id="ePhone" class="swal2-input" placeholder="Phone">
//         `,
//         preConfirm: () => ({
//             name: document.getElementById("eName").value,
//             email: document.getElementById("eEmail").value,
//             phone: document.getElementById("ePhone").value
//         })
//     }).then(async r => {
//         if (r.value) {
//             await fetch("backend/api/employees.php", {
//                 method: "PUT",
//                 headers: { "Content-Type": "application/x-www-form-urlencoded" },
//                 body: `id=${id}&name=${r.value.name}&email=${r.value.email}&phone=${r.value.phone}`,
//                 credentials: "same-origin"
//             });
//             loadEmployees();
//         }
//     });
// }

// async function loadAttendanceChart() {
//     const res = await fetch("backend/api/adminStats.php", {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const labels = data.attendanceChart.map(d => d.day);
//     const values = data.attendanceChart.map(d => d.count);

//     new Chart(document.getElementById("attendanceChart"), {
//         type: "line",
//         data: {
//             labels: labels.reverse(), // show oldest → newest
//             datasets: [{
//                 label: "Attendance",
//                 data: values.reverse(),
//                 borderColor: "blue",
//                 backgroundColor: "rgba(0,0,255,0.1)",
//                 fill: true,
//                 tension: 0.4
//             }]
//         }
//     });
// }

// async function loadLeaveChart(year) {
//     const res = await fetch(`/jeevchi/backend/api/adminCharts.php?year=${year}`, {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const months = Array.from({ length: 12 }, (_, i) => i + 1);
//     const values = months.map(m => data.leaves?.[m] || 0);

//     new Chart(document.getElementById("leaveChart"), {
//         type: "bar",
//         data: {
//             labels: months,
//             datasets: [{
//                 label: "Leaves",
//                 data: values,
//                 backgroundColor: "#3c91e6"
//             }]
//         }
//     });
// }


// function populateYears(selectId) {
//     const sel = document.getElementById(selectId);
//     const currentYear = new Date().getFullYear();

//     for (let y = currentYear; y >= currentYear - 5; y--) {
//         sel.innerHTML += `<option value="${y}">${y}</option>`;
//     }
// }
// let leaveChartInstance = null;

// async function applyLeaveFilter() {
//     const type = document.getElementById("leaveFilterType").value;
//     const month = document.getElementById("leaveMonth").value;
//     const year = document.getElementById("leaveYear").value;

//     let url = `backend/api/adminStats.php?chart=leave&type=${type}`;
//     if (type === "month") url += `&month=${month}`;
//     if (type === "year") url += `&year=${year}`;

//     const res = await fetch(url, {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const labels = data.leaveChart.map(d =>
//         type === "year" ? `Month ${d.label}` : d.label
//     );
//     const values = data.leaveChart.map(d => d.count);

//     if (leaveChartInstance) leaveChartInstance.destroy();

//     leaveChartInstance = new Chart(
//         document.getElementById("leaveChart"),
//         {
//             type: "line",
//             data: {
//                 labels,
//                 datasets: [{
//                     label: "Leave Requests",
//                     data: values,
//                     borderColor: "orange",
//                     fill: false
//                 }]
//             }
//         }
//     );
// }

// let paymentChartInstance = null;

// async function applyPaymentFilter() {
//     const type = document.getElementById("paymentFilterType").value;
//     const month = document.getElementById("paymentMonth").value;
//     const year = document.getElementById("paymentYear").value;

//     let url = `backend/api/adminStats.php?chart=payment&type=${type}`;
//     if (type === "month") url += `&month=${month}`;
//     if (type === "year") url += `&year=${year}`;

//     const res = await fetch(url, {
//         credentials: "same-origin"
//     });
//     const data = await res.json();

//     const labels = data.paymentChart.map(d =>
//         type === "year" ? `Month ${d.label}` : d.label
//     );
//     const values = data.paymentChart.map(d => d.count);

//     if (paymentChartInstance) paymentChartInstance.destroy();

//     paymentChartInstance = new Chart(
//         document.getElementById("paymentChart"),
//         {
//             type: "bar",
//             data: {
//                 labels,
//                 datasets: [{
//                     label: "Payment Requests",
//                     data: values,
//                     backgroundColor: "green"
//                 }]
//             }
//         }
//     );
// }



