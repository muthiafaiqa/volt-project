function searchCafe() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let cards = document.querySelectorAll("#guest-list .card-item");
    let foundCount = 0;

    // Reset pesan "tidak ditemukan"
    document.getElementById("no-result").classList.add("d-none");

    cards.forEach((card) => {
        let title = card.querySelector("h5").innerText.toLowerCase();

        if (title.includes(input)) {
            card.classList.remove("d-none"); 
            foundCount++;
        } else {
            card.classList.add("d-none"); 
        }
    });

    // Tampilkan pesan jika kosong
    let noResultMsg = document.getElementById("no-result");
    if (foundCount === 0) noResultMsg.classList.remove("d-none");
    else noResultMsg.classList.add("d-none");
}

function cekAkses(btnElement) {
    var idTempat = btnElement.getAttribute("data-id");
  
    if (typeof isLoggedIn !== 'undefined' && isLoggedIn === false) { 
        
        alert("🔒 Eits, konten ini khusus member! Login dulu yuk.");
        const modalAuth = new bootstrap.Modal(document.getElementById("authModal"));
        modalAuth.show();
    } else {
      
        var inputRahasia = document.getElementById("inputPlaceId");
        if (inputRahasia) {
            inputRahasia.value = idTempat;
        }

        const card = btnElement.closest(".card-volt");
        const title = card.querySelector("h5").innerText;
        const imgSrc = card.querySelector("img").src;
        const wifi = btnElement.getAttribute("data-wifi");
        const power = btnElement.getAttribute("data-power");

        // C. Isi data ke Tampilan Modal Detail
        document.getElementById("detailTitle").innerText = title;
        document.getElementById("detailImg").src = imgSrc;
        document.getElementById("detailWifi").innerText = wifi;
        document.getElementById("detailPower").innerText = power;

        // Ambil semua elemen review yang ada di modal
        let allReviews = document.querySelectorAll(".review-item");
        let adaReview = false;

        allReviews.forEach((item) => {
            // Ambil ID tempat milik si review itu
            let reviewPlaceId = item.getAttribute("data-place-id");

            if (reviewPlaceId == idTempat) {
                item.classList.remove("d-none");
                adaReview = true;
            } else {
                item.classList.add("d-none"); 
            }
        });

        let msgKosong = document.getElementById("msgReviewKosong");
        if (msgKosong) {
            if (!adaReview) msgKosong.style.display = "block";
            else msgKosong.style.display = "none";
        }

        const detailModal = new bootstrap.Modal(
            document.getElementById("detailModal")
        );
        detailModal.show();
    }
}


function toggleReviewForm() {
    const formContainer = document.getElementById("formReviewContainer");
    formContainer.classList.toggle("d-none");
}

// FITUR LOGIKA SLIDING ANIMASI 
const wrapper = document.querySelector(".wrapper");
const registerLink = document.querySelector(".register-link");
const loginLink = document.querySelector(".login-link");

if (registerLink && loginLink && wrapper) { 
    registerLink.onclick = (e) => {
        e.preventDefault();
        wrapper.classList.add("active"); 
    };
    loginLink.onclick = (e) => {
        e.preventDefault();
        wrapper.classList.remove("active"); 
    };
}

function openModal(type) {
    const authWrapper = document.querySelector(".wrapper"); 
    if (!authWrapper) return; 

    const modalAuth = new bootstrap.Modal(document.getElementById("authModal"));
    modalAuth.show();

    if (type === "register") {
        authWrapper.classList.add("active");
    } else {
        authWrapper.classList.remove("active");
    }
}

function openAddSpotModal() {
    new bootstrap.Modal(document.getElementById("addSpotModal")).show();
}

// Fungsi untuk smooth scroll (opsional)
function smoothScrollTo(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({
            behavior: "smooth",
            block: "start",
        });
    }
}

// Fungsi untuk show toast notification (opsional, butuh Bootstrap Toast)
function showToast(message, type = "info") {
    // Contoh implementasi toast sederhana
    const toastContainer = document.querySelector(".toast-container");
    if (toastContainer) {
        const toastHTML = `
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
        `;
        toastContainer.insertAdjacentHTML("beforeend", toastHTML);
        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();

        toastElement.addEventListener("hidden.bs.toast", function () {
            this.remove();
        });
    }
}

// Validasi form login
const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
        const username = this.querySelector('input[name="username"]');
        const password = this.querySelector('input[name="password"]');

        // Reset error messages
        username.classList.remove("is-invalid");
        password.classList.remove("is-invalid");

        let isValid = true;

        if (username.value.trim() === "") {
            username.classList.add("is-invalid");
            isValid = false;
        }

        if (password.value.trim() === "") {
            password.classList.add("is-invalid");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
}

// Validasi form register
const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
        const username = this.querySelector('input[name="username"]');
        const email = this.querySelector('input[name="email"]');
        const password = this.querySelector('input[name="password"]');

        // Reset error messages
        username.classList.remove("is-invalid");
        email.classList.remove("is-invalid");
        password.classList.remove("is-invalid");

        let isValid = true;

        if (username.value.trim() === "") {
            username.classList.add("is-invalid");
            isValid = false;
        }

        if (email.value.trim() === "" || !email.value.includes("@")) {
            email.classList.add("is-invalid");
            isValid = false;
        }

        if (password.value.length < 6) {
            password.classList.add("is-invalid");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
}

// Show loading indicator
function showLoading() {
    const loadingElement = document.getElementById("loadingIndicator");
    if (loadingElement) {
        loadingElement.classList.remove("d-none");
    }
}

// Hide loading indicator
function hideLoading() {
    const loadingElement = document.getElementById("loadingIndicator");
    if (loadingElement) {
        loadingElement.classList.add("d-none");
    }
}

// Preview gambar sebelum upload
const imageInput = document.getElementById("spotImage");
if (imageInput) {
    imageInput.addEventListener("change", function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById("imagePreview");

        if (file && preview) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove("d-none");
            };

            reader.readAsDataURL(file);
        }
    });
}
