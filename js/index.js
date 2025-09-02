document.addEventListener('DOMContentLoaded', function() {
    
    const authModalEl = document.getElementById('authModal');
    const authModal = authModalEl ? new bootstrap.Modal(authModalEl) : null;

    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const forgotPasswordForm = document.getElementById("forgotPasswordForm");
    const switchToRegister = document.getElementById('switchToRegister');
    const switchToLogin = document.getElementById('switchToLogin');
    const switchToLogin2 = document.getElementById('switchToLogin2');
    const switchToForgotPassword = document.getElementById("switchToForgotPassword");
    const modalTitle = document.getElementById('modalTitle');
    const logoutBtn = document.getElementById('logoutBtn');

    // Form switchers
    function showLoginForm() {
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
        forgotPasswordForm.style.display = "none";
        modalTitle.textContent = 'Login';
    }

    function showRegisterForm() {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
        modalTitle.textContent = 'Register';
    }

    function showForgotPassword() {
        loginForm.style.display = "none";
        registerForm.style.display = "none";
        forgotPasswordForm.style.display = "block";
        modalTitle.textContent = "Reset Password";
    }

    if (switchToLogin) switchToLogin.addEventListener('click', showLoginForm);
    if (switchToLogin2) switchToLogin2.addEventListener('click', showLoginForm);
    if (switchToRegister) switchToRegister.addEventListener('click', showRegisterForm);
    if (switchToForgotPassword) switchToForgotPassword.addEventListener("click", showForgotPassword);

    // Login form submit
    const loginFormElement = document.getElementById('loginFormSubmit');
    if (loginFormElement) {
        loginFormElement.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(this);

            const rememberMe = this.querySelector('input[name="remember_me"]').checked;
            formData.append('remember_me', rememberMe ? '1' : '0');

            fetch("login.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                console.log("Response from PHP:", data);

                    if (data.status === "success") {
                        authModal?.hide();
                        alert("Identified successfully!");
                        location.reload(); // Refresh so PHP sends dropdown instead of modal trigger
                    } else {
                        alert("Login failed: " + (data.message || "Unknown error"));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Login failed - please try again");
                });
        });
    }

    // Register form submit
    const registerFormElement = document.getElementById('registerFormSubmit');
    if (registerFormElement) {
        registerFormElement.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(this);

            fetch("register.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(response => {
                    if (response === "registered") {
                        alert("Registration successful!");
                        showLoginForm();
                    } else if (response === "exists") {
                        alert("Username already exists");
                    } else {
                        alert("Registration failed");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Registration failed");
                });
        });
    }

    // Forgot password form submission
    const forgotPasswordFormElement = document.getElementById("forgotPassword");
    if (forgotPasswordFormElement) {
        forgotPasswordFormElement.addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(this);
        
            fetch("forgot_password.php", {
                method: "POST", 
                body: formData
            })
            .then(res => res.text())
            .then(response => {
                if (response === "email_sent") {
                    alert("Password reset link sent to your email!");
                    authModal.hide();
                } else if (response === "email_failed") {
                    alert("Failed to send email. Please try again.");
                } else if (response === "email_not_found") {
                    alert("Email address not found.");
                } else {
                    alert("Failed to send reset link.");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Failed to send reset link - please try again");
            });
        });
    }

    // Logout
    if (logoutBtn) {
        logoutBtn.addEventListener("click", function (e) {
            e.preventDefault();
            fetch("logout.php", { method: "POST" })
                .then(res => res.text())
                .then(data => {
                    if (data === "success") {
                        location.reload(); // Refresh so PHP sends modal trigger instead of dropdown
                    }
                });
        });
    }

let currentSlide = 0;

document.querySelector(".carousel-prev").addEventListener("click", () => moveCarousel(-1));
document.querySelector(".carousel-next").addEventListener("click", () => moveCarousel(1));

    // Indicators
document.querySelectorAll(".indicator").forEach((indicator, index) => {
    indicator.addEventListener("click", () => goToSlide(index));

    document.querySelectorAll(".carousel-slide").forEach(slide => {
        slide.addEventListener("click", () => {
            const articleId = slide.getAttribute("data-article-id");
            openArticle(articleId);
        });
    });
});

function moveCarousel(direction) {
    currentSlide += direction;
    
    if (currentSlide >= totalSlides) {
        currentSlide = 0;
    } else if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
    }
    
    updateCarousel();
}

function goToSlide(slideIndex) {
    currentSlide = slideIndex;
    updateCarousel();
}

function updateCarousel() {
    const track = document.getElementById('carouselTrack');
    const translateX = -currentSlide * 100;
    track.style.transform = `translateX(${translateX}%)`;

    // Update indicators
    const indicators = document.querySelectorAll('.indicator');
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentSlide);
    });
}

function openArticle(articleId) {
    window.location.href = `view-article.php?id=${articleId}`;
}

    
    // Night mode functionality
    const nightModeToggle = document.getElementById('nightModeToggle');
    if (nightModeToggle) {
        nightModeToggle.addEventListener('click', () => {
            const isDarkMode = document.body.classList.toggle('dark-mode');
            const lightImages = document.querySelectorAll('.light');
            const darkImages = document.querySelectorAll('.dark');

            lightImages.forEach(image => {
                image.style.display = isDarkMode ? 'none' : 'inline';
            });

            darkImages.forEach(image => {
                image.style.display = isDarkMode ? 'inline' : 'none';
            });

            // Adjust text color in modal to ensure it's visible in dark mode
            const modalText = document.querySelectorAll('#loginModal h3, #loginModal p');
            modalText.forEach(el => {
                if (isDarkMode) {
                    el.style.color = '#fff';  // White text for dark mode
                } else {
                    el.style.color = '#000';  // Black text for light mode
                }
            });
        });
    }

    // Logo switch between Stable and Lazer
    const stableLogo = document.querySelector("#stableLogo");
    const lazerLogo = document.querySelector("#lazerLogo");
    const stableParagraph = document.getElementById("stableInfo");
    const lazerParagraph = document.getElementById("lazerInfo");

    if (stableLogo && stableParagraph && lazerParagraph) {
        stableLogo.addEventListener("click", function () {
            if (!stableParagraph.classList.contains("versionInfo")) {
                stableParagraph.classList.add("versionInfo");
            } else {
                stableParagraph.classList.remove("versionInfo");
                lazerParagraph.classList.add("versionInfo");
            }
        });
    }

    if (lazerLogo && stableParagraph && lazerParagraph) {
        lazerLogo.addEventListener("click", function () {
            if (!lazerParagraph.classList.contains("versionInfo")) {
                lazerParagraph.classList.add("versionInfo");
            } else {
                lazerParagraph.classList.remove("versionInfo");
                stableParagraph.classList.add("versionInfo");
            }
        });
    }

    // Menu toggle functionality
    const menuBtn = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeBtn');
    const menu = document.getElementById('menu');

    if (menuBtn && menu) {
        menuBtn.addEventListener('click', function () {
            menu.classList.add('open');
        });
    }
    if (closeBtn && menu) {
        closeBtn.addEventListener('click', function () {
            menu.classList.remove('open');
        });
    }

    const menuLinks = document.querySelectorAll('#menu a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function () {
            if (menu) menu.classList.remove('open');
        });
    });

    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            } else {
                entry.target.classList.remove('show');
            }
        });
    });
    const scrollElements = document.querySelectorAll('.scroll');
    scrollElements.forEach((el) => observer.observe(el));
});