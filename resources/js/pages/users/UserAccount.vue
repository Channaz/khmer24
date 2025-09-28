<template>
    <div class="container py-3">
        <div class="card shadow-sm rounded-3 overflow-hidden">
            <!-- Profile Header Section -->
            <div class="position-relative">
                <img
                    :src="coverPhoto"
                    class="img-fluid cover-photo w-100"
                    alt="Cover Photo"
                />
                <div class="position-absolute top-0 end-0 m-3">
                    <button
                        class="btn btn-light rounded-circle btn-sm position-absolute"
                        style="top: 0; right: 0"
                    >
                        <i class="fa-solid fa-camera text-secondary"></i>
                    </button>
                </div>
            </div>

            <div class="profile-section px-4 pb-4">
                <div class="d-flex align-items-start">
                    <!-- Profile Picture -->
                    <div class="profile-pic-container position-relative me-4">
                        <img
                            :src="profilePic"
                            alt="Profile Picture"
                            class="profile-pic rounded-circle border border-2 border-white shadow"
                        />
                        <div v-if="user.isVerified">
                            <span class="verified-badge position-absolute">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </div>
                        <button
                            class="btn btn-light rounded-circle btn-sm position-absolute"
                            style="top: 3px; right: 3px"
                        >
                            <i class="fa-solid fa-camera text-secondary"></i>
                        </button>
                    </div>

                    <!-- Profile Info -->
                    <div class="flex-grow-1" style="margin-top: 5rem">
                        <h4 class="fw-bold mb-0">{{ user.name }}</h4>
                        <p class="text-muted small mt-1 mb-1">
                            @{{ user.username || "" }}
                            <a
                                href="#"
                                class="text-orange fw-bold text-decoration-none"
                                >Upgrade Account</a
                            >
                        </p>
                        <p class="mb-1">
                            <span class="fw-bold">0</span> Followers •
                            <span class="fw-bold">1</span> Following
                        </p>
                        <div
                            class="d-flex align-items-center justify-content-center justify-content-lg-start mb-2"
                        >
                            <i
                                class="fa-solid fa-circle-check text-success me-2"
                            ></i>
                            Verified
                            <i
                                class="fa-solid fa-phone-alt text-primary mx-2"
                            ></i>
                            <i class="fa-solid fa-envelope text-info me-2"></i>
                            <i class="fa-brands fa-google text-danger"></i>
                        </div>
                        <p class="mb-0">
                            <i
                                class="fa-solid fa-calendar-alt text-muted me-2"
                            ></i>
                            Joined Mar 20
                        </p>
                    </div>

                    <!-- Edit Profile Button -->
                    <div class="pt-3" style="margin-top: 4rem">
                        <button
                            class="btn btn-outline-primary rounded-5 px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#userModal"
                            @click="activePage = 'editProfile'"
                        >
                            Edit Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Manage Ads Section -->
            <div class="px-4 pb-4">
                <h5 class="fw-bold mb-3">Manage My Ads</h5>

                <!-- Search Bar -->
                <div class="row mb-3">
                    <div class="col-md-8 mb-2 mb-md-0">
                        <div
                            class="input-group rounded-pill overflow-hidden shadow-sm bg-white"
                        >
                            <span
                                class="input-group-text bg-transparent border-0 ps-3"
                            >
                                <i class="fa-solid fa-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                class="form-control border-0 bg-transparent"
                                placeholder="Search..."
                            />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select rounded-pill shadow-sm">
                            <option>All Category</option>
                            <option>Electronics</option>
                            <option>Vehicles</option>
                            <option>Real Estate</option>
                        </select>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="nav-container mb-4">
                    <ul
                        class="nav nav-pills nav-justified rounded-pill p-1 bg-light"
                    >
                        <li class="nav-item">
                            <a
                                class="nav-link active rounded-pill text-white"
                                href="#"
                            >
                                Active (0)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-muted rounded-pill"
                                href="#"
                            >
                                Expired (0)
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="empty-state-icon mb-3">
                        <i
                            class="fa-solid fa-camera-retro fa-4x text-muted"
                        ></i>
                    </div>
                    <p class="text-muted mb-3">
                        Oops! You don't have any active ads
                    </p>
                    <button
                        class="btn btn-orange rounded-pill px-5 py-2 fw-bold"
                    >
                        Sell your stuff
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- The User profile modal form to match the image provided -->
    <EditUser :user="user" @submit="saveUser" />
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { getLoggedUser, updateUserProfile } from "@/service/userService";
import EditUser from "./EditUser.vue";
import { Modal } from "bootstrap";

// const activePage = ref("main");

// Ref for the main user data
const user = ref({
    name: "User",
    username: "",
    joinedDate: "Mar 20",
    followers: 0,
    following: 1,
    avatar: null,
    coverPhoto: null,
});

// Ref for the user data to be edited in the modal form
const userObj = ref({
    first_name: "",
    last_name: "",
    gender: "",
    date_of_birth: "",
    company: "",
    email: "",
    phone: [],
    address_province: "",
    description: "",
    accept_terms: false,
});

// Ref to hold form validation errors
const userErrObj = ref({
    first_name: null,
    last_name: null,
    date_of_birth: null,
    email: null,
    phone: [],
    company: null,
});

const getUser = async () => {
    try {
        const userData = await getLoggedUser();

        if (userData && userData.user && userData.user.user_info) {
            const fetchedUser = userData.user;
            const userInfo = fetchedUser.user_info;

            user.value = {
                name:
                    `${userInfo.first_name || ""} ${
                        userInfo.last_name || ""
                    }`.trim() || "User",
                username: fetchedUser.username_show || "",
                avatar: userInfo.thumbnail || null,
                coverPhoto: userInfo.cover_image_path || null,
            };

            // Populate the userObj for the form with fetched data
            userObj.value = {
                first_name: userInfo.first_name || "",
                last_name: userInfo.last_name || "",
                gender: userInfo.gender || "",
                date_of_birth: userInfo.date_of_birth || "",
                company: userInfo.company || "",
                email: userInfo.email || "",
                phone: userInfo.phone || "",
                address_province: userInfo.address_province || "",
                description: userInfo.description || "",
                accept_terms: false, // This is a new field and not part of the initial fetch
            };
        } else {
            console.warn(
                "API call was successful, but no user data was found."
            );
        }
    } catch (error) {
        console.error("Error fetching user data:", error);
    }
};

// Function to validate the form
const validateUser = () => {
    let isValid = true;
    userErrObj.value = {}; // Reset errors

    if (!userObj.value.first_name) {
        userErrObj.value.first_name = "First name is required.";
        isValid = false;
    }
    if (!userObj.value.last_name) {
        userErrObj.value.last_name = "Last name is required.";
        isValid = false;
    }
    if (!userObj.value.date_of_birth) {
        userErrObj.value.date_of_birth = "Date of birth is required.";
        isValid = false;
    }
    if (!userObj.value.email || !/^\S+@\S+\.\S+$/.test(userObj.value.email)) {
        userErrObj.value.email = "A valid email is required.";
        isValid = false;
    }
    if (!userObj.value.phone) {
        userErrObj.value.phone = "Phone number is required.";
        isValid = false;
    }
    if (!userObj.value.company) {
        userErrObj.value.company = "company is required.";
        isValid = false;
    }
    return isValid;
};

// Function to save the user data
const saveUser = async () => {
    if (!validateUser()) {
        return;
    }
    try {
        const result = await updateUserProfile(userObj.value);
        console.log("Profile updated successfully:", result);
        // Close the modal and refresh the main view
        const modalElement = document.getElementById("userModal");
        if (modalElement) {
            const bootstrapModal =
                Modal.getInstance(modalElement) || new Modal(modalElement);
            bootstrapModal.hide();
        }
        await getUser();
    } catch (error) {
        console.error("Error updating profile:", error);
    }
};

// Using a more realistic forest road image for cover photo to match the reference
const defaultCoverPhoto = "/assets/images/default-cover.jpg";
const defaultProfilePic = "/assets/images/default-profile.png";

const profilePic = computed(() => user.value.avatar || defaultProfilePic);
const coverPhoto = computed(() => user.value.coverPhoto || defaultCoverPhoto);

onMounted(() => {
    getUser();
});
</script>

<style scoped>
.container {
    max-width: 800px;
}

.card {
    border: none;
    background-color: #ffffff;
}

.cover-photo {
    height: 250px;
    object-fit: cover;
}

.profile-section {
    margin-top: -70px;
    position: relative;
    z-index: 2;
}

.profile-pic-container {
    width: 100px;
    height: 100px;
    margin-top: 20px;
    flex-shrink: 0;
}

.profile-pic {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.verified-badge {
    bottom: 5px;
    right: 5px;
    width: 24px;
    height: 24px;
    background-color: #17a2b8;
    border: 2px solid white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.7rem;
}

.text-orange {
    color: #ff6600 !important;
}

.btn-orange {
    background-color: #ff6600;
    border-color: #ff6600;
    color: white;
}

.btn-orange:hover {
    background-color: #e55a00;
    border-color: #e55a00;
    color: white;
}

.nav-pills .nav-link.active {
    background-color: #ff6600;
    border-color: #ff6600;
}

.nav-pills .nav-link {
    color: #6c757d;
    font-weight: 500;
}

.nav-pills .nav-link:hover {
    color: #ff6600;
}

.input-group-text {
    background-color: transparent;
}

.form-control:focus {
    border-color: #ff6600;
    box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
}

.form-select:focus {
    border-color: #ff6600;
    box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
}

.btn-outline-secondary {
    border-color: #dee2e6;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #495057;
}

.empty-state-icon {
    opacity: 0.5;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .cover-photo {
        height: 250px;
    }

    .position-absolute.bottom-0 .d-flex {
        flex-direction: column;
        align-items: start !important;
    }

    .profile-pic-container {
        margin-bottom: 1rem;
        margin-right: 0 !important;
    }

    .nav-container {
        overflow-x: auto;
    }
}

@media (max-width: 576px) {
    .cover-photo {
        height: 220px;
    }

    .profile-pic-container {
        width: 100px;
        height: 100px;
    }

    .position-absolute.top-0.end-0.mt-5 {
        position: static !important;
        text-align: center;
        margin: 1rem;
    }

    .position-absolute.bottom-0 {
        position: static !important;
        background: white;
        color: black !important;
        padding: 1rem !important;
    }

    .position-absolute.bottom-0 h4,
    .position-absolute.bottom-0 .text-light,
    .position-absolute.bottom-0 .text-white {
        color: black !important;
    }
}
</style>
