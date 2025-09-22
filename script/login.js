document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("loginForm");
    const toastEl = document.getElementById('toast');

    form.addEventListener("submit", async function (e) {
        e.preventDefault(); // Stop form refresh

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();

        if (!email || !password) {
            toast("Please enter both email and password", "err");
            return;
        }

        try {
            const res = await axios.post("/backend/auth/login.php",
                { email, password },
                { headers: { "Content-Type": "application/json" } }
            );
            const data = res.data;
            console.log(data , '+++++++++++++++++++')
            if (res?.status === 200 && data?.authToken) {
                Cookies.set('token', data.authToken, {
                    expires: 1 / 24, // 1 hour (1 day / 24)
                    path: '/',       // accessible from all pages
                    secure: false,    // only over HTTPS
                    sameSite: 'Strict'
                });
                
                toast("Login successful!", "ok");
                const token = Cookies.get('token');
                if (token) {
                    setTimeout(() => {
                        window.location.href = "dashboard";
                    }, 2000);
                }

            } else {
                toast(data.message || "Invalid email or password", 'err');
            }
        } catch (err) {
            console.error(err);
            toast(
                err.response?.data?.message || "Server error, please try again later",
                'err'
            );
        }
    });

    // Toast notification function
    function toast(msg, type = 'ok') {
        if (!toastEl) return alert(msg); // fallback
        toastEl.textContent = msg;
        toastEl.style.backgroundColor = type === 'ok' ? '#2e7d32' : '#c62828';
        toastEl.classList.remove('show');
        void toastEl.offsetWidth;
        toastEl.classList.add('show');
    }
});
