<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin-Dashboard</title>
	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	<link rel="stylesheet" href="../../css/theme.css">
	<link rel="stylesheet" href="../../css/responsive.css">
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>

<body>
	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">AdminHub</span>
		</a>
		<ul class="side-menu top">
			<li class="active">
				<a href="./dashboard.php" data-page="dashboard.php">
					<i class='bx bxs-dashboard'></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="./admin-employee.php" data-page="./admin-employee.php">
					<i class='bx bxs-group'></i>
					<span class="text">Employee Management</span>
				</a>
			</li>
			<li>
				<a href="./admin-attendance.php" data-page="./admin-attendance.php">
					<!-- <i class='bx bxs-message-dots'></i> -->
					<i class='bx bxs-calendar-check'></i>
					<span class="text">Attendance & Punch Log</span>
				</a>
			</li>
			<li>
				<a href="./admin-Leave.php" data-page="./admin-Leave.php">
					<!-- <i class='bx bxs-message-dots'></i> -->
					<i class='bx bxs-calendar-check'></i>
					<span class="text">Leave Management</span>
				</a>
			</li>
			<!-- <li>
				<a href="#" data-page="pages/admin-task.html">
					<i class='bx bxs-doughnut-chart'></i>
					<span class="text">Create Task</span>
				</a>
			</li> -->
			<li>
				<a href="./admin-payment.php" data-page="./admin-payment.php">
					<i class='bx bxs-dollar-circle'></i>
					<span class="text">Advance Salary Requests</span>
				</a>
			</li>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="#">
					<i class='bx bxs-cog'></i>
					<span class="text">Settings</span>
				</a>
			</li>
			<li>
				<a id="logoutBtn" class="logout" style="cursor: pointer;">
					<i class='bx bxs-log-out-circle'></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->

	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu'></i>
			<a href="#" class="nav-link">Categories</a>
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell'></i>
				<span id="notifBadge" class="badge">0</span>

			</a>
			<a href="#" class="profile">
				<img src="../../images/people.png">
			</a>

			<h3>Leave Requests</h3>
			<div class="chart-filters">
				<select id="leaveFilterType">
					<option value="month">Monthly</option>
					<option value="year">Yearly</option>
				</select>

				<input type="month" id="leaveMonth">
				<select id="leaveYear"></select>

				<button onclick="applyLeaveFilter()">Apply</button>
			</div>

			<h3>Payment Requests</h3>
			<div class="chart-filters">
				<select id="paymentFilterType">
					<option value="month">Monthly</option>
					<option value="year">Yearly</option>
				</select>

				<input type="month" id="paymentMonth">
				<select id="paymentYear"></select>

				<button onclick="applyPaymentFilter()">Apply</button>
			</div>

<canvas id="paymentChart"></canvas>


<canvas id="leaveChart"></canvas>

		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
			<div id="dashboardContent">
				<div class="head-title">
					<div class="left">
						<h1>Dashboard</h1>
						<ul class="breadcrumb">
							<li>
								<a href="#">Dashboard</a>
							</li>
							<li><i class='bx bx-chevron-right'></i></li>
							<li>
								<a class="active" href="#">Home</a>
							</li>
						</ul>
					</div>
					<a href="#" class="btn-download">
						<i class='bx bxs-cloud-download'></i>
						<span class="text">Download PDF</span>
					</a>
				</div>

				<ul class="box-info">
					<li>
						<i class='bx bxs-calendar-check'></i>
						<span class="text">
							<h3 id="statUsers">0</h3>
							<p>Active Users</p>
						</span>
					</li>
					<li>
						<i class='bx bxs-group'></i>
						<span class="text">
							<h3 id="statAttendance">0</h3>
							<p>Attendance</p>
						</span>
					</li>
					<li>
						<i class='bx bxs-flight-circle'></i>
						<span class="text">
							<h3 id="statLeaves">0</h3>
							<p>Leaves</p>
						</span>
					</li>
					<li>
						<i class='bx bxs-dollar-circle'></i>
						<span class="text">
							<h3 id="statPayments">0</h3>
							<p>Payments</p>
						</span>
					</li>
				</ul>
				<div class="chart-box">
    				<h3>Attendance (Last 7 Days)</h3>
    					<canvas id="attendanceChart"></canvas>
				</div>

				<div class="chart-box">
					<h3>Leave Status</h3>
					<canvas id="leaveChart"></canvas>
				</div>


				<div class="table-data">
					<div class="order">
						<div class="head">
							<h3>Recent Orders</h3>
							<i class='bx bx-search'></i>
							<i class='bx bx-filter'></i>
						</div>
						<table>
							<thead>
								<tr>
									<th>User</th>
									<th>Date Order</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>
										<img src="../../images/people.png">
										<p>John Doe</p>
									</td>
									<td>01-10-2021</td>
									<td><span class="status completed">Completed</span></td>
								</tr>
								<tr>
									<td>
										<img src="../../images/people.png">
										<p>John Doe</p>
									</td>
									<td>01-10-2021</td>
									<td><span class="status pending">Pending</span></td>
								</tr>
								<tr>
									<td>
										<img src="../../images/people.png">
										<p>John Doe</p>
									</td>
									<td>01-10-2021</td>
									<td><span class="status process">Process</span></td>
								</tr>
								<tr>
									<td>
										<img src="../../images/people.png">
										<p>John Doe</p>
									</td>
									<td>01-10-2021</td>
									<td><span class="status pending">Pending</span></td>
								</tr>
								<tr>
									<td>
										<img src="../../images/people.png">
										<p>John Doe</p>
									</td>
									<td>01-10-2021</td>
									<td><span class="status completed">Completed</span></td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="todo">
						<div class="head">
							<h3>Todos</h3>
							<i class='bx bx-plus'></i>
							<i class='bx bx-filter'></i>
						</div>
						<ul class="todo-list">
							<li class="completed">
								<p>Todo List</p>
								<i class='bx bx-dots-vertical-rounded'></i>
							</li>
							<li class="completed">
								<p>Todo List</p>
								<i class='bx bx-dots-vertical-rounded'></i>
							</li>
							<li class="not-completed">
								<p>Todo List</p>
								<i class='bx bx-dots-vertical-rounded'></i>
							</li>
							<li class="completed">
								<p>Todo List</p>
								<i class='bx bx-dots-vertical-rounded'></i>
							</li>
							<li class="not-completed">
								<p>Todo List</p>
								<i class='bx bx-dots-vertical-rounded'></i>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<h5>Attendance Report</h5>
			<table class="table table-bordered">
			<thead>
				<tr>
				<th>Employee ID</th>
				<th>Name</th>
				<th>Date</th>
				<th>Punch In</th>
				<th>Punch Out</th>
				</tr>
			</thead>
			<tbody id="attendanceReport"></tbody>
			</table>
			<h5>Leave Report</h5>
			<table class="table table-bordered">
			<thead>
				<tr>
				<th>Employee ID</th>
				<th>Name</th>
				<th>From</th>
				<th>To</th>
				<th>Reason</th>
				<th>Status</th>
				</tr>
			</thead>
			<tbody id="leaveReport"></tbody>
			</table>
			<h5>Advance Salary Report</h5>
			<table class="table table-bordered">
			<thead>
				<tr>
				<th>Employee ID</th>
				<th>Name</th>
				<th>Amount</th>
				<th>Reason</th>
				<th>Status</th>
				<th>Date</th>
				</tr>
			</thead>
			<tbody id="advanceReport"></tbody>
			</table>

			<a href="backend/export/export_attendance.php"
			class="btn btn-success mb-2">
			Export Attendance
			</a>

			<a href="backend/export/export_leaves.php"
			class="btn btn-success mb-2">
			Export Leaves
			</a>

			<a href="backend/export/export_advance.php"
			class="btn btn-success mb-2">
			Export Advance Salary
			</a>
			
			<div id="pageContent" style="display: none;"></div>
		</main>
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	 <script>
	// (async () => {
	// 	// const res = await fetch("/jeevchi/backend/api/auth.php");
	// 	const res = await fetch("/jeevchi/backend/session_check.php");
	// 	const user = await res.json();

	// 	if (user.status !== "ok") {
	// 		window.location.href = "login.html";
	// 		return;
	// 	}

	// 	if (location.pathname.includes("dashboard.html") && user.role !== "admin") {
	// 		window.location.href = "userDash.html";
	// 	}

	// 	if (location.pathname.includes("userDash.html") && user.role !== "user") {
	// 		window.location.href = "dashboard.html";
	// 	}
	// })();
	</script>


	<script src="../../js/dashScript.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="../../js/logout.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="../../js/adminReports.js"></script>

</body>

</html>