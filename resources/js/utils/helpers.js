import { VALIDATION_RULES, STORAGE_KEYS } from "./constants.js";

/**
 * Utility functions for common operations
 */

// String utilities
export const stringUtils = {
    /**
     * Capitalize first letter of a string
     */
    capitalize: (str) => {
        if (!str) return "";
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    },

    /**
     * Convert string to kebab-case
     */
    kebabCase: (str) => {
        if (!str) return "";
        return str
            .replace(/([a-z])([A-Z])/g, "$1-$2")
            .replace(/[\s_]+/g, "-")
            .toLowerCase();
    },

    /**
     * Convert string to camelCase
     */
    camelCase: (str) => {
        if (!str) return "";
        return str
            .replace(/(?:^\w|[A-Z]|\b\w)/g, (word, index) => {
                return index === 0 ? word.toLowerCase() : word.toUpperCase();
            })
            .replace(/\s+/g, "");
    },

    /**
     * Truncate string to specified length
     */
    truncate: (str, length = 100, suffix = "...") => {
        if (!str || str.length <= length) return str;
        return str.substring(0, length) + suffix;
    },

    /**
     * Generate random string
     */
    randomString: (length = 10) => {
        const chars =
            "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        let result = "";
        for (let i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    },
};

// Validation utilities
export const validationUtils = {
    /**
     * Validate email format
     */
    isValidEmail: (email) => {
        return VALIDATION_RULES.EMAIL.test(email);
    },

    /**
     * Validate phone number format
     */
    isValidPhone: (phone) => {
        return VALIDATION_RULES.PHONE.test(phone);
    },

    /**
     * Validate password strength
     */
    isValidPassword: (password) => {
        if (!password) return false;
        if (password.length < VALIDATION_RULES.PASSWORD_MIN_LENGTH)
            return false;

        // Check for at least one uppercase, lowercase, number, and special character
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /\d/.test(password);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

        return hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar;
    },

    /**
     * Validate username format
     */
    isValidUsername: (username) => {
        if (!username) return false;
        if (username.length < VALIDATION_RULES.USERNAME_MIN_LENGTH)
            return false;
        if (username.length > VALIDATION_RULES.USERNAME_MAX_LENGTH)
            return false;

        // Only allow alphanumeric characters and underscores
        return /^[a-zA-Z0-9_]+$/.test(username);
    },

    /**
     * Get password strength score
     */
    getPasswordStrength: (password) => {
        if (!password) return 0;

        let score = 0;
        if (password.length >= 8) score += 1;
        if (password.length >= 12) score += 1;
        if (/[a-z]/.test(password)) score += 1;
        if (/[A-Z]/.test(password)) score += 1;
        if (/\d/.test(password)) score += 1;
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score += 1;

        return Math.min(score, 5);
    },
};

// Date utilities
export const dateUtils = {
    /**
     * Format date to readable string
     */
    formatDate: (date, options = {}) => {
        const defaultOptions = {
            year: "numeric",
            month: "long",
            day: "numeric",
        };
        return new Date(date).toLocaleDateString("en-US", {
            ...defaultOptions,
            ...options,
        });
    },

    /**
     * Format date to relative time (e.g., "2 hours ago")
     */
    formatRelativeTime: (date) => {
        const now = new Date();
        const diffInSeconds = Math.floor((now - new Date(date)) / 1000);

        if (diffInSeconds < 60) return "Just now";
        if (diffInSeconds < 3600)
            return `${Math.floor(diffInSeconds / 60)} minutes ago`;
        if (diffInSeconds < 86400)
            return `${Math.floor(diffInSeconds / 3600)} hours ago`;
        if (diffInSeconds < 2592000)
            return `${Math.floor(diffInSeconds / 86400)} days ago`;

        return dateUtils.formatDate(date);
    },

    /**
     * Check if date is today
     */
    isToday: (date) => {
        const today = new Date();
        const checkDate = new Date(date);
        return today.toDateString() === checkDate.toDateString();
    },

    /**
     * Check if date is yesterday
     */
    isYesterday: (date) => {
        const yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);
        const checkDate = new Date(date);
        return yesterday.toDateString() === checkDate.toDateString();
    },
};

// Storage utilities
export const storageUtils = {
    /**
     * Set item in localStorage with error handling
     */
    setItem: (key, value) => {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error("Failed to save to localStorage:", error);
            return false;
        }
    },

    /**
     * Get item from localStorage with error handling
     */
    getItem: (key, defaultValue = null) => {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (error) {
            console.error("Failed to read from localStorage:", error);
            return defaultValue;
        }
    },

    /**
     * Remove item from localStorage
     */
    removeItem: (key) => {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            console.error("Failed to remove from localStorage:", error);
            return false;
        }
    },

    /**
     * Clear all localStorage
     */
    clear: () => {
        try {
            localStorage.clear();
            return true;
        } catch (error) {
            console.error("Failed to clear localStorage:", error);
            return false;
        }
    },
};

// Array utilities
export const arrayUtils = {
    /**
     * Remove duplicates from array
     */
    unique: (array, key = null) => {
        if (!key) return [...new Set(array)];
        const seen = new Set();
        return array.filter((item) => {
            const value = typeof item === "object" ? item[key] : item;
            if (seen.has(value)) return false;
            seen.add(value);
            return true;
        });
    },

    /**
     * Group array by key
     */
    groupBy: (array, key) => {
        return array.reduce((groups, item) => {
            const group = item[key];
            groups[group] = groups[group] || [];
            groups[group].push(item);
            return groups;
        }, {});
    },

    /**
     * Sort array by key
     */
    sortBy: (array, key, direction = "asc") => {
        return array.sort((a, b) => {
            const aVal = typeof a === "object" ? a[key] : a;
            const bVal = typeof b === "object" ? b[key] : b;

            if (direction === "desc") {
                return bVal > aVal ? 1 : -1;
            }
            return aVal > bVal ? 1 : -1;
        });
    },

    /**
     * Chunk array into smaller arrays
     */
    chunk: (array, size) => {
        const chunks = [];
        for (let i = 0; i < array.length; i += size) {
            chunks.push(array.slice(i, i + size));
        }
        return chunks;
    },
};

// Object utilities
export const objectUtils = {
    /**
     * Deep clone object
     */
    deepClone: (obj) => {
        if (obj === null || typeof obj !== "object") return obj;
        if (obj instanceof Date) return new Date(obj.getTime());
        if (obj instanceof Array)
            return obj.map((item) => objectUtils.deepClone(item));
        if (typeof obj === "object") {
            const clonedObj = {};
            for (const key in obj) {
                if (obj.hasOwnProperty(key)) {
                    clonedObj[key] = objectUtils.deepClone(obj[key]);
                }
            }
            return clonedObj;
        }
    },

    /**
     * Merge objects deeply
     */
    deepMerge: (target, source) => {
        const result = { ...target };

        for (const key in source) {
            if (source.hasOwnProperty(key)) {
                if (
                    typeof source[key] === "object" &&
                    source[key] !== null &&
                    !Array.isArray(source[key])
                ) {
                    result[key] = objectUtils.deepMerge(
                        result[key] || {},
                        source[key]
                    );
                } else {
                    result[key] = source[key];
                }
            }
        }

        return result;
    },

    /**
     * Check if object is empty
     */
    isEmpty: (obj) => {
        return Object.keys(obj).length === 0;
    },

    /**
     * Pick specific keys from object
     */
    pick: (obj, keys) => {
        const result = {};
        keys.forEach((key) => {
            if (key in obj) {
                result[key] = obj[key];
            }
        });
        return result;
    },

    /**
     * Omit specific keys from object
     */
    omit: (obj, keys) => {
        const result = { ...obj };
        keys.forEach((key) => {
            delete result[key];
        });
        return result;
    },
};

// Number utilities
export const numberUtils = {
    /**
     * Format number with commas
     */
    formatNumber: (num) => {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    },

    /**
     * Format currency
     */
    formatCurrency: (amount, currency = "USD") => {
        return new Intl.NumberFormat("en-US", {
            style: "currency",
            currency: currency,
        }).format(amount);
    },

    /**
     * Generate random number between min and max
     */
    random: (min, max) => {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    },

    /**
     * Round number to specified decimal places
     */
    round: (num, decimals = 2) => {
        return (
            Math.round(num * Math.pow(10, decimals)) / Math.pow(10, decimals)
        );
    },
};

// URL utilities
export const urlUtils = {
    /**
     * Get query parameters from URL
     */
    getQueryParams: (url = window.location.href) => {
        const params = new URLSearchParams(new URL(url).search);
        const result = {};
        for (const [key, value] of params) {
            result[key] = value;
        }
        return result;
    },

    /**
     * Build query string from object
     */
    buildQueryString: (params) => {
        const searchParams = new URLSearchParams();
        Object.keys(params).forEach((key) => {
            if (params[key] !== null && params[key] !== undefined) {
                searchParams.append(key, params[key]);
            }
        });
        return searchParams.toString();
    },

    /**
     * Check if URL is valid
     */
    isValidUrl: (string) => {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    },
};

// Debounce utility
export const debounce = (func, wait, immediate = false) => {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func(...args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func(...args);
    };
};

// Throttle utility
export const throttle = (func, limit) => {
    let inThrottle;
    return function executedFunction(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => (inThrottle = false), limit);
        }
    };
};
