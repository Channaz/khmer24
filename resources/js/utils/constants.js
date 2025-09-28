// Application Constants
export const APP_CONFIG = {
    NAME: "Khmer24",
    VERSION: "1.0.0",
    API_BASE_URL: "/api",
    TIMEOUT: 10000,
    MAX_RETRIES: 3,
};

// API Endpoints
export const API_ENDPOINTS = {
    AUTH: {
        LOGIN: "/api/public/auth/login",
        LOGOUT: "/api/public/auth/logout",
        REGISTER: "/api/public/auth/register",
        VERIFY: "/api/public/auth/verify",
        REFRESH: "/api/public/auth/refresh",
    },
    USER: {
        PROFILE: "/api/user/profile",
        SETTINGS: "/api/user/settings",
        NOTIFICATIONS: "/api/user/notifications",
    },
};

// Route Names
export const ROUTE_NAMES = {
    HOME: "Home",
    LOGIN: "Login",
    REGISTER: "Register",
    ABOUT: "About",
    ACCOUNT: "Account",
    LOGOUT: "Logout",
    NOT_FOUND: "NotFound",
};

// Notification Types
export const NOTIFICATION_TYPES = {
    SUCCESS: "success",
    ERROR: "error",
    WARNING: "warning",
    INFO: "info",
};

// User Roles
export const USER_ROLES = {
    ADMIN: "admin",
    USER: "user",
    MODERATOR: "moderator",
};

// Local Storage Keys
export const STORAGE_KEYS = {
    AUTH_TOKEN: "auth_token",
    REFRESH_TOKEN: "refresh_token",
    USER_PREFERENCES: "user_preferences",
    LOCALE: "locale",
    THEME: "theme",
};

// Validation Rules
export const VALIDATION_RULES = {
    EMAIL: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    PHONE: /^[\+]?[1-9][\d]{0,15}$/,
    PASSWORD_MIN_LENGTH: 8,
    USERNAME_MIN_LENGTH: 3,
    USERNAME_MAX_LENGTH: 20,
};

// Pagination
export const PAGINATION = {
    DEFAULT_PAGE_SIZE: 10,
    MAX_PAGE_SIZE: 100,
    PAGE_SIZE_OPTIONS: [10, 25, 50, 100],
};

// Animation Durations
export const ANIMATION_DURATION = {
    FAST: 150,
    NORMAL: 300,
    SLOW: 500,
};

// Breakpoints
export const BREAKPOINTS = {
    SM: 640,
    MD: 768,
    LG: 1024,
    XL: 1280,
    "2XL": 1536,
};
