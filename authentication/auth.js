/* -------------------------
   MODAL FUNCTIONS
--------------------------*/
function showModal(title, message, type = "success") {
  const modal = document.getElementById("modal");
  const modalTitle = document.getElementById("modalTitle");
  const modalMessage = document.getElementById("modalMessage");
  const modalIcon = document.getElementById("modalIcon");

  modalTitle.textContent = title;
  modalMessage.textContent = message;

  if (type === "success") {
    modalIcon.className =
      "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100";
    modalIcon.innerHTML =
      '<svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
  } else if (type === "error") {
    modalIcon.className =
      "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-100";
    modalIcon.innerHTML =
      '<svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 011.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
  } else if (type === "warning") {
    modalIcon.className =
      "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-yellow-100";
    modalIcon.innerHTML =
      '<svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>';
  }

  modal.classList.remove("hidden");
}

function closeModal() {
  document.getElementById("modal").classList.add("hidden");
}

/* -------------------------
   ROLE SELECTION
--------------------------*/
function selectRole(role) {
  const roleScreen = document.getElementById("roleSelectionScreen");
  const adminScreen = document.getElementById("adminLoginScreen");
  const studentScreen = document.getElementById("studentLoginScreen");

  roleScreen.classList.add("hidden");

  if (role === "admin") {
    adminScreen.classList.remove("hidden");
  } else {
    studentScreen.classList.remove("hidden");
  }
}

function backToRoleSelection() {
  const roleScreen = document.getElementById("roleSelectionScreen");
  const adminScreen = document.getElementById("adminLoginScreen");
  const studentScreen = document.getElementById("studentLoginScreen");

  adminScreen.classList.add("hidden");
  studentScreen.classList.add("hidden");
  roleScreen.classList.remove("hidden");

  document.getElementById("studentLoginForm").classList.remove("hidden");
  document.getElementById("studentSignupForm").classList.add("hidden");
}

/* -------------------------
   STUDENT TAB SWITCHING
--------------------------*/
function switchStudentTab(tab, event) {
  event.preventDefault();

  const loginForm = document.getElementById("studentLoginForm");
  const signupForm = document.getElementById("studentSignupForm");
  const tabButtons = document.querySelectorAll(".tab-btn-student");

  tabButtons.forEach((btn) => {
    btn.classList.remove("text-blue-600", "border-blue-600");
    btn.classList.add("text-slate-500", "border-transparent");
  });

  if (tab === "login") {
    loginForm.classList.remove("hidden");
    signupForm.classList.add("hidden");
  } else {
    loginForm.classList.add("hidden");
    signupForm.classList.remove("hidden");
  }

  event.target.classList.add("text-blue-600", "border-blue-600");
}

/* -------------------------
   ADMIN LOGIN
--------------------------*/
/* -------------------------
   ADMIN LOGIN (UPDATED)
--------------------------*/
document.getElementById("adminLoginForm").addEventListener("submit", (e) => {
  e.preventDefault();

  const email = document.getElementById("adminEmail").value;
  const password = document.getElementById("adminPassword").value;

  if (email === "admin@sorsu.edu.ph" && password === "admin1907") {
    showModal("Login Successful", "Welcome back, Admin!", "success");

    setTimeout(() => {
      closeModal();
      window.location.href = "../pages/admin-dashboard.php"; // ← YOUR ADMIN PAGE
    }, 1500);
  } else if (email != "admin@sorsu.edu.ph") {
    showModal("Invalid Email Address, Please try again later!");
  } else if (password != "admin1907") {
    showModal("Password is not much. Please try again later");
  } else {
    showModal("Login Failed", "Invalid credentials.", "error");
  }
});

/* -------------------------
   STUDENT LOGIN (FIXED)
--------------------------*/
document.getElementById("studentLoginForm").addEventListener("submit", (e) => {
  e.preventDefault();

  const email = document.querySelector(
    '#studentLoginForm input[name="email"]'
  ).value;
  const password = document.querySelector(
    '#studentLoginForm input[name="password"]'
  ).value;

  fetch("../includes/api.php", {
    // FIXED PATH
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
      action: "student_login",
      email,
      password,
    }),
  })
    .then(async (response) => response.json())
    .then((data) => {
      if (data.success) {
        showModal("Login Successful", "Redirecting...", "success");
        setTimeout(() => {
          closeModal();
          window.location.href =
            data.redirect || "pages/students-dashboard.php";
        }, 1500);
      } else {
        showModal("Login Failed", data.message, "error");
      }
    })
    .catch(() => showModal("Error", "A server error occurred.", "error"));
});

/* -------------------------
   STUDENT SIGNUP (FIXED)
--------------------------*/
document.getElementById("studentSignupForm").addEventListener("submit", (e) => {
  e.preventDefault();

  const fullname = document
    .querySelector('#studentSignupForm input[name="fullname"]')
    .value.trim();
  const email = document
    .querySelector('#studentSignupForm input[name="email"]')
    .value.trim();
  const student_id = document
    .querySelector('#studentSignupForm input[name="student_id"]')
    .value.trim();
  const password = document.querySelector(
    '#studentSignupForm input[name="password"]'
  ).value;
  const confirm_password = document.querySelector(
    '#studentSignupForm input[name="confirm_password"]'
  ).value;

  if (!fullname || !email || !student_id || !password || !confirm_password)
    return showModal("Validation Error", "All fields are required", "error");

  if (!email.includes("@"))
    return showModal("Validation Error", "Invalid email format", "error");

  if (password.length < 6)
    return showModal(
      "Validation Error",
      "Password must be 6+ characters",
      "error"
    );

  if (password !== confirm_password)
    return showModal("Validation Error", "Passwords do not match", "error");

  fetch("../includes/api.php", {
    // FIXED PATH
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
      action: "student_signup",
      fullname,
      email,
      student_id,
      password,
      confirm_password,
    }),
  })
    .then(async (response) => response.json())
    .then((data) => {
      if (data.success) {
        showModal("Account Created", data.message, "success");

        setTimeout(() => {
          closeModal();
          document.getElementById("studentSignupForm").reset();
          switchStudentTab("login", {
            target: document.querySelector(".tab-btn-student"),
          });
        }, 2000);
      } else {
        showModal("Signup Failed", data.message, "error");
      }
    })
    .catch(() => showModal("Error", "A server error occurred.", "error"));
});

/* -------------------------
   MOBILE MENU + NAVBAR
--------------------------*/
document.getElementById("menuBtn").addEventListener("click", () => {
  document.getElementById("mobileMenu").classList.toggle("active");
});

window.addEventListener("scroll", () => {
  document
    .getElementById("navbar")
    .classList.toggle("scrolled", window.scrollY > 50);
});
