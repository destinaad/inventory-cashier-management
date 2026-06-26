document
    .getElementById("loginForm")
    .addEventListener("submit", function (e) {
        e.preventDefault();

        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;

        fetch("http://localhost:3000/login", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ username, password }),
        })
            .then((res) => {
                if (!res.ok) throw new Error("Login gagal");
                return res.json();
            })
            .then((data) => {
                console.log("Login response:", data); // Debug log
                
                // Simpan token dan role
                localStorage.setItem("token", data.token);
                localStorage.setItem("role", data.role);
                localStorage.setItem("username", data.username);

                console.log("Role:", data.role); // Debug log

                // Redirect ke halaman admin
                if (data.role === "ADMIN") {
                    console.log("Redirecting to index.html"); // Debug log
                    window.location.href = "index.html";
                } else {
                    alert(
                        "Role Anda tidak diizinkan untuk mengakses halaman gudang."
                    );
                }
            })
            .catch(() => {
                document.getElementById("errorMsg").style.display =
                    "block";
            });
    });