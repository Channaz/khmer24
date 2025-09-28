<template>
    <div
        class="modal fade"
        id="userModal"
        tabindex="-1"
        aria-labelledby="userModalLabel"
        aria-hidden="true"
        data-bs-backdrop="static"
    >
        <div class="modal-dialog modal-lg">
            <div class="modal-content card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-edit mr-2"></i>
                        Edit Profile
                    </h3>
                    <div class="card-tools pt-1">
                        <button
                            type="button"
                            class="btn btn-tool"
                            data-bs-dismiss="modal"
                        >
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Form Start -->
                <form @submit.prevent="handleSubmit">
                    <div class="card-body">
                        <!-- Personal Information Section -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">
                                        <i class="fas fa-user mr-1"></i>
                                        First Name
                                    </label>
                                    <input
                                        type="text"
                                        id="first_name"
                                        class="form-control"
                                        v-model="form.first_name"
                                        :class="{
                                            'is-invalid': errors.first_name,
                                        }"
                                        placeholder="Enter First Name"
                                    />
                                    <div
                                        v-if="errors.first_name"
                                        class="invalid-feedback"
                                    >
                                        {{ errors.first_name }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name" class="form-label">
                                        <i class="fas fa-user mr-1"></i>
                                        Last Name
                                    </label>
                                    <input
                                        type="text"
                                        id="last_name"
                                        class="form-control"
                                        v-model="form.last_name"
                                        :class="{
                                            'is-invalid': errors.last_name,
                                        }"
                                        placeholder="Enter Last Name"
                                    />
                                    <div
                                        v-if="errors.last_name"
                                        class="invalid-feedback"
                                    >
                                        {{ errors.last_name }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gender Selection -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-venus-mars mr-1"></i>
                                Gender
                            </label>
                            <div class="btn-group w-100" role="group">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    id="gender_male"
                                    v-model="form.gender"
                                    value="male"
                                />
                                <label
                                    class="btn btn-outline-primary"
                                    for="gender_male"
                                >
                                    <i class="fas fa-male mr-1"></i>
                                    Male
                                </label>

                                <input
                                    type="radio"
                                    class="btn-check"
                                    id="gender_female"
                                    v-model="form.gender"
                                    value="female"
                                />
                                <label
                                    class="btn btn-outline-primary"
                                    for="gender_female"
                                >
                                    <i class="fas fa-female mr-1"></i>
                                    Female
                                </label>
                            </div>
                            <div
                                v-if="errors.gender"
                                class="text-danger small mt-1"
                            >
                                {{ errors.gender }}
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group">
                            <label for="date_of_birth" class="form-label">
                                <i class="fas fa-calendar mr-1"></i>
                                Date Of Birth
                            </label>
                            <input
                                type="date"
                                id="date_of_birth"
                                class="form-control"
                                v-model="form.date_of_birth"
                                :class="{ 'is-invalid': errors.date_of_birth }"
                            />
                            <div
                                v-if="errors.date_of_birth"
                                class="invalid-feedback"
                            >
                                {{ errors.date_of_birth }}
                            </div>
                        </div>

                        <!-- Company -->
                        <div class="form-group">
                            <label for="company" class="form-label">
                                <i class="fas fa-building mr-1"></i>
                                Company
                            </label>
                            <input
                                type="text"
                                id="company"
                                class="form-control"
                                v-model="form.company"
                                :class="{ 'is-invalid': errors.company }"
                                placeholder="Enter Company Name"
                            />
                            <div v-if="errors.company" class="invalid-feedback">
                                {{ errors.company }}
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope mr-1"></i>
                                Email
                            </label>
                            <input
                                type="email"
                                id="email"
                                class="form-control"
                                v-model="form.email"
                                :class="{ 'is-invalid': errors.email }"
                                placeholder="Enter Email Address"
                            />
                            <div v-if="errors.email" class="invalid-feedback">
                                {{ errors.email }}
                            </div>
                        </div>

                        <!-- Phone Numbers -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-phone mr-1"></i>
                                Phone Numbers
                            </label>
                            <div
                                v-for="(phone, index) in form.phone_numbers"
                                :key="index"
                                class="input-group mb-2"
                            >
                                <input
                                    type="tel"
                                    class="form-control"
                                    v-model="form.phone_numbers[index]"
                                    :class="{
                                        'is-invalid':
                                            errors[`phone_numbers.${index}`],
                                    }"
                                    :placeholder="`Phone Number ${index + 1}`"
                                />
                                <div class="input-group-append">
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger"
                                        @click="removePhoneNumber(index)"
                                        v-if="form.phone_numbers.length > 1"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary"
                                        @click="addPhoneNumber"
                                        v-if="
                                            index ===
                                            form.phone_numbers.length - 1
                                        "
                                    >
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <div
                                    v-if="errors[`phone_numbers.${index}`]"
                                    class="invalid-feedback d-block"
                                >
                                    {{ errors[`phone_numbers.${index}`] }}
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                Location
                            </label>
                            <div class="row">
                                <div class="col-md-3">
                                    <select
                                        id="province"
                                        class="form-control"
                                        v-model="form.province_id"
                                        :class="{
                                            'is-invalid': errors.province_id,
                                        }"
                                        @change="onProvinceChange"
                                        :disabled="loadingLocations"
                                    >
                                        <option value="">
                                            Choose Province
                                        </option>
                                        <option
                                            v-for="province in provinces"
                                            :key="province.id_geography"
                                            :value="province.id_geography"
                                        >
                                            {{ province.name_en }}
                                        </option>
                                    </select>
                                    <div
                                        v-if="loadingLocations"
                                        class="text-muted small mt-1"
                                    >
                                        <i class="fas fa-spinner fa-spin"></i>
                                        Loading...
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        id="district"
                                        class="form-control"
                                        v-model="form.district_id"
                                        :class="{
                                            'is-invalid': errors.district_id,
                                        }"
                                        @change="onDistrictChange"
                                        :disabled="
                                            !form.province_id ||
                                            loadingLocations
                                        "
                                    >
                                        <option value="">
                                            Choose District
                                        </option>
                                        <option
                                            v-for="district in districts"
                                            :key="district.id_geography"
                                            :value="district.id_geography"
                                        >
                                            {{ district.name_en }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        id="commune"
                                        class="form-control"
                                        v-model="form.commune_id"
                                        :class="{
                                            'is-invalid': errors.commune_id,
                                        }"
                                        @change="onCommuneChange"
                                        :disabled="
                                            !form.district_id ||
                                            loadingLocations
                                        "
                                    >
                                        <option value="">Choose Commune</option>
                                        <option
                                            v-for="commune in communes"
                                            :key="commune.id_geography"
                                            :value="commune.id_geography"
                                        >
                                            {{ commune.name_en }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        id="village"
                                        class="form-control"
                                        v-model="form.village_id"
                                        :class="{
                                            'is-invalid': errors.village_id,
                                        }"
                                        :disabled="
                                            !form.commune_id || loadingLocations
                                        "
                                    >
                                        <option value="">Choose Village</option>
                                        <option
                                            v-for="village in villages"
                                            :key="village.id_geography"
                                            :value="village.id_geography"
                                        >
                                            {{ village.name_en }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                v-if="errors.location"
                                class="invalid-feedback"
                            >
                                {{ errors.location }}
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label for="address" class="form-label">
                                <i class="fas fa-home mr-1"></i>
                                Address
                            </label>
                            <textarea
                                id="address"
                                class="form-control"
                                v-model="form.address"
                                :class="{ 'is-invalid': errors.address }"
                                rows="3"
                                placeholder="Enter your address"
                            ></textarea>
                            <div v-if="errors.address" class="invalid-feedback">
                                {{ errors.address }}
                            </div>
                        </div>

                        <!-- Map Section -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map mr-1"></i>
                                Set Location on Map
                            </label>
                            <div
                                class="map-container"
                                style="
                                    height: 300px;
                                    border: 1px solid #dee2e6;
                                    border-radius: 0.375rem;
                                "
                            >
                                <div
                                    id="map"
                                    style="
                                        height: 100%;
                                        width: 100%;
                                        border-radius: 0.375rem;
                                    "
                                ></div>
                                <div class="map-overlay">
                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm"
                                    >
                                        <i class="fas fa-map-pin mr-1"></i>
                                        Set location on Google Maps
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Options -->
                        <div class="form-group">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="update_ads"
                                    v-model="form.update_ads"
                                />
                                <label
                                    class="form-check-label"
                                    for="update_ads"
                                >
                                    Update this contact to your ads
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-12 text-right">
                                <button
                                    type="button"
                                    class="btn btn-secondary mr-2"
                                    data-bs-dismiss="modal"
                                    @click="resetForm"
                                >
                                    <i class="fas fa-times mr-1"></i>
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    :disabled="loading || !isFormValid"
                                >
                                    <i class="fas fa-save mr-1"></i>
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, nextTick } from "vue";
import geographyService from "../../service/geography.js";

const props = defineProps({
    user: {
        type: Object,
        default: null,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(["submit", "cancel"]);

// Form state
const form = ref({
    first_name: "",
    last_name: "",
    gender: "",
    date_of_birth: "",
    company: "",
    email: "",
    phone_numbers: [""],
    province_id: "",
    district_id: "",
    commune_id: "",
    village_id: "",
    address: "",
    update_ads: false,
});

// Location data
const provinces = ref([]);
const districts = ref([]);
const communes = ref([]);
const villages = ref([]);
const loadingLocations = ref(false);

const errors = ref({});

// Computed properties
const isEditing = computed(() => props.user?.id);

const isFormValid = computed(() => Object.keys(errors.value).length === 0);

// Validation functions
const validateEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
};

const validatePhoneNumber = (phone) => {
    const phoneRegex = /^[0-9+\-\s()]+$/;
    return phoneRegex.test(phone) && phone.replace(/\D/g, "").length >= 8;
};

const validateForm = () => {
    const newErrors = {};

    // First Name validation
    if (!form.value.first_name?.trim()) {
        newErrors.first_name = "First Name is required";
    } else if (form.value.first_name.length < 2) {
        newErrors.first_name = "First Name must be at least 2 characters";
    }

    // Last Name validation
    if (!form.value.last_name?.trim()) {
        newErrors.last_name = "Last Name is required";
    } else if (form.value.last_name.length < 2) {
        newErrors.last_name = "Last Name must be at least 2 characters";
    }

    // Gender validation
    if (!form.value.gender) {
        newErrors.gender = "Please select a gender";
    }

    // Date of Birth validation
    if (!form.value.date_of_birth) {
        newErrors.date_of_birth = "Date of Birth is required";
    } else {
        const birthDate = new Date(form.value.date_of_birth);
        const today = new Date();
        const age = today.getFullYear() - birthDate.getFullYear();
        if (age < 13 || age > 120) {
            newErrors.date_of_birth = "Please enter a valid date of birth";
        }
    }

    // Company validation
    if (!form.value.company?.trim()) {
        newErrors.company = "Company is required";
    }

    // Email validation
    if (!form.value.email?.trim()) {
        newErrors.email = "Email is required";
    } else if (!validateEmail(form.value.email)) {
        newErrors.email = "Please enter a valid email address";
    }

    // Phone Numbers validation
    form.value.phone_numbers.forEach((phone, index) => {
        if (!phone?.trim()) {
            newErrors[`phone_numbers.${index}`] = `Phone Number ${
                index + 1
            } is required`;
        } else if (!validatePhoneNumber(phone)) {
            newErrors[
                `phone_numbers.${index}`
            ] = `Please enter a valid phone number`;
        }
    });

    // Location validation
    if (!form.value.province_id) {
        newErrors.province_id = "Please select a province";
    }
    if (!form.value.district_id) {
        newErrors.district_id = "Please select a district";
    }
    if (!form.value.commune_id) {
        newErrors.commune_id = "Please select a commune";
    }
    if (!form.value.village_id) {
        newErrors.village_id = "Please select a village";
    }

    // Address validation
    if (!form.value.address?.trim()) {
        newErrors.address = "Address is required";
    } else if (form.value.address.length < 10) {
        newErrors.address = "Address must be at least 10 characters";
    }

    errors.value = newErrors;
    return Object.keys(newErrors).length === 0;
};

// Phone number management
const addPhoneNumber = () => {
    form.value.phone_numbers.push("");
};

const removePhoneNumber = (index) => {
    if (form.value.phone_numbers.length > 1) {
        form.value.phone_numbers.splice(index, 1);
        // Clear any errors for the removed phone number
        delete errors.value[`phone_numbers.${index}`];
    }
};

// Location handling methods
const loadProvinces = async () => {
    try {
        loadingLocations.value = true;
        const response = await geographyService.getProvinces();
        provinces.value = response.data || [];
    } catch (error) {
        console.error("Error loading provinces:", error);
        provinces.value = [];
    } finally {
        loadingLocations.value = false;
    }
};

const onProvinceChange = async () => {
    // Reset dependent selections
    form.value.district_id = "";
    form.value.commune_id = "";
    form.value.village_id = "";
    districts.value = [];
    communes.value = [];
    villages.value = [];

    if (form.value.province_id) {
        try {
            loadingLocations.value = true;
            const response = await geographyService.getDistrictsByProvinceId(
                form.value.province_id
            );
            districts.value = response.data || [];
        } catch (error) {
            console.error("Error loading districts:", error);
            districts.value = [];
        } finally {
            loadingLocations.value = false;
        }
    }
};

const onDistrictChange = async () => {
    // Reset dependent selections
    form.value.commune_id = "";
    form.value.village_id = "";
    communes.value = [];
    villages.value = [];

    if (form.value.district_id) {
        try {
            loadingLocations.value = true;
            const response = await geographyService.getCommunesByDistrictId(
                form.value.district_id
            );
            communes.value = response.data || [];
        } catch (error) {
            console.error("Error loading communes:", error);
            communes.value = [];
        } finally {
            loadingLocations.value = false;
        }
    }
};

const onCommuneChange = async () => {
    // Reset dependent selections
    form.value.village_id = "";
    villages.value = [];

    if (form.value.commune_id) {
        try {
            loadingLocations.value = true;
            const response = await geographyService.getVillagesByCommuneId(
                form.value.commune_id
            );
            villages.value = response.data || [];
        } catch (error) {
            console.error("Error loading villages:", error);
            villages.value = [];
        } finally {
            loadingLocations.value = false;
        }
    }
};

// Load full location hierarchy for existing user data
const loadLocationHierarchy = async (user) => {
    try {
        loadingLocations.value = true;

        // Load provinces first
        await loadProvinces();

        // If user has district, load districts and communes
        if (user.district_id) {
            const districtResponse =
                await geographyService.getDistrictsByProvinceId(
                    user.province_id
                );
            districts.value = districtResponse.data || [];

            if (user.commune_id) {
                const communeResponse =
                    await geographyService.getCommunesByDistrictId(
                        user.district_id
                    );
                communes.value = communeResponse.data || [];

                if (user.village_id) {
                    const villageResponse =
                        await geographyService.getVillagesByCommuneId(
                            user.commune_id
                        );
                    villages.value = villageResponse.data || [];
                }
            }
        }
    } catch (error) {
        console.error("Error loading location hierarchy:", error);
    } finally {
        loadingLocations.value = false;
    }
};

// Methods
const handleSubmit = () => {
    if (validateForm()) {
        const formData = { ...form.value };

        // Filter out empty phone numbers
        formData.phone_numbers = formData.phone_numbers.filter(
            (phone) => phone.trim() !== ""
        );

        emit("submit", formData);
        resetForm();
    }
};

const resetForm = () => {
    form.value = {
        first_name: "",
        last_name: "",
        gender: "",
        date_of_birth: "",
        company: "",
        email: "",
        phone_numbers: [""],
        province_id: "",
        district_id: "",
        commune_id: "",
        village_id: "",
        address: "",
        update_ads: false,
    };
    errors.value = {};
    // Reset location data
    districts.value = [];
    communes.value = [];
    villages.value = [];
};

// Initialize map (placeholder for now)
const initializeMap = () => {
    // This would be where you initialize Google Maps or another mapping service
    // For now, we'll just add a placeholder
    nextTick(() => {
        const mapElement = document.getElementById("map");
        if (mapElement) {
            mapElement.innerHTML = `
                <div style="
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    height: 100%; 
                    background: #f8f9fa; 
                    color: #6c757d;
                    border-radius: 0.375rem;
                ">
                    <div class="text-center">
                        <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                        <p>Map will be loaded here</p>
                        <small>Google Maps integration placeholder</small>
                    </div>
                </div>
            `;
        }
    });
};

// Watchers
watch(
    () => props.user,
    async (newUser) => {
        if (newUser) {
            form.value = {
                first_name: newUser.first_name || "",
                last_name: newUser.last_name || "",
                gender: newUser.gender || "",
                date_of_birth: newUser.date_of_birth || "",
                company: newUser.company || "",
                email: newUser.email || "",
                phone_numbers:
                    newUser.phone_numbers && newUser.phone_numbers.length > 0
                        ? [...newUser.phone_numbers]
                        : [""],
                province_id: newUser.province_id || "",
                district_id: newUser.district_id || "",
                commune_id: newUser.commune_id || "",
                village_id: newUser.village_id || "",
                address: newUser.address || "",
                update_ads: newUser.update_ads || false,
            };
            errors.value = {};

            // Load location hierarchy if user has location data
            if (newUser.province_id) {
                await loadLocationHierarchy(newUser);
            }
        } else {
            resetForm();
        }
    },
    { immediate: true }
);

// Real-time validation
watch(
    form,
    () => {
        if (Object.keys(errors.value).length > 0) {
            validateForm();
        }
    },
    { deep: true }
);

onMounted(async () => {
    // Load provinces on component mount
    await loadProvinces();

    if (props.user) {
        form.value = {
            first_name: props.user.first_name || "",
            last_name: props.user.last_name || "",
            gender: props.user.gender || "",
            date_of_birth: props.user.date_of_birth || "",
            company: props.user.company || "",
            email: props.user.email || "",
            phone_numbers:
                props.user.phone_numbers && props.user.phone_numbers.length > 0
                    ? [...props.user.phone_numbers]
                    : [""],
            province_id: props.user.province_id || "",
            district_id: props.user.district_id || "",
            commune_id: props.user.commune_id || "",
            village_id: props.user.village_id || "",
            address: props.user.address || "",
            update_ads: props.user.update_ads || false,
        };

        // Load location hierarchy if user has location data
        if (props.user.province_id) {
            await loadLocationHierarchy(props.user);
        }

        validateForm();
    } else {
        resetForm();
    }

    // Initialize map
    initializeMap();
});
</script>

<style scoped>
/* Modal styling */
.modal-lg {
    max-width: 800px;
}

.card-header {
    color: white;
    border-bottom: none;
}

.card-header .card-title {
    margin: 0;
    font-weight: 600;
}

.card-header .btn-tool {
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.card-header .btn-tool:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

/* Form styling */
.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.form-label i {
    color: #6c757d;
    width: 16px;
}

.form-control {
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.form-control.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

/* Gender selection styling */
.btn-group .btn-check:checked + .btn-outline-primary {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
}

.btn-group .btn-outline-primary {
    border-color: #ced4da;
    color: #6c757d;
    transition: all 0.3s ease;
}

.btn-group .btn-outline-primary:hover {
    background-color: #f8f9fa;
    border-color: #667eea;
    color: #667eea;
}

/* Phone number input styling */
.input-group .btn {
    border-radius: 0 0.375rem 0.375rem 0;
    border-left: none;
}

.input-group .form-control {
    border-radius: 0.375rem 0 0 0.375rem;
}

/* Map container styling */
.map-container {
    position: relative;
    background: #f8f9fa;
    border-radius: 0.375rem;
    overflow: hidden;
}

.map-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 1000;
}

.map-overlay .btn {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

/* Checkbox styling */
.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Card footer styling */
.card-footer {
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
}

.card-footer .btn {
    border-radius: 0.375rem;
    font-weight: 500;
    padding: 0.5rem 1.5rem;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.btn-secondary {
    background: #6c757d;
    border: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

/* Error message styling */
.invalid-feedback {
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.text-danger {
    color: #dc3545 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modal-lg {
        max-width: 95%;
        margin: 0.5rem;
    }

    .card-body {
        padding: 1rem;
    }

    .btn-group {
        flex-direction: column;
    }

    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin-bottom: 0.5rem;
    }

    .map-container {
        height: 200px !important;
    }
}

/* Loading state */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Animation for form validation */
.form-control.is-invalid {
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%,
    100% {
        transform: translateX(0);
    }
    25% {
        transform: translateX(-5px);
    }
    75% {
        transform: translateX(5px);
    }
}

/* Custom scrollbar for modal */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
