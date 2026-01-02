// async function login() {
//     const username = document.getElementById("username").value.trim();
//     const password = document.getElementById("password").value;

//     if (!username || !password) {
//         Swal.fire("Login Failed", "Please enter both username and password", "error");
//         return;
//     }

//     try {
//         const res = await fetch("/jeevchi/backend/api/auth.php", {
//             method: "POST",
//             headers: { "Content-Type": "application/json" },
//             body: JSON.stringify({ username, password }),
//             credentials: "same-origin"
//         });

//         // Check if response is ok and has content
//         if (!res.ok) {
//             let errorMessage = "Invalid credentials";
//             try {
//                 const errorData = await res.json();
//                 errorMessage = errorData.message || errorData.error || errorMessage;
//             } catch (e) {
//                 errorMessage = `Server error: ${res.status} ${res.statusText}`;
//             }
//             Swal.fire("Login Failed", errorMessage, "error");
//             return;
//         }

//         // Parse JSON response
//         let data;
//         try {
//             const text = await res.text();
//             if (!text) {
//                 Swal.fire("Login Failed", "Empty response from server", "error");
//                 return;
//             }
//             data = JSON.parse(text);
//         } catch (parseError) {
//             console.error("JSON Parse Error:", parseError);
//             Swal.fire("Login Failed", "Invalid response from server", "error");
//             return;
//         }

//         // Handle different response statuses
//         if (data.status === "error") {
//             Swal.fire("Login Failed", data.message || "Invalid credentials", "error");
//             return;
//         }

//         if (data.status === "first_login") {
//             window.location.href = "pages/changePassword.html";
//             return;
//         }

//         if (data.status === "success") {
//             if (data.role === "admin") {
//                 window.location.href = "dashboard.html";
//             } else {
//                 window.location.href = "userDash.html";
//             }
//             return;
//         }

//         // If we get here, response format is unexpected
//         console.error("Unexpected response:", data);
//         Swal.fire("Login Failed", "Unexpected response format", "error");

//     } catch (error) {
//         console.error("Login error:", error);
//         Swal.fire("Login Failed", "Network error. Please check your connection and try again.", "error");
//     }
// }
