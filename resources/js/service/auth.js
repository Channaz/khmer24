async function logUserIn(user_input, password) {
    try {
        return await axios.post("/api/public/auth/login", {
            user_input: user_input,
            password: password,
        });
    } catch (error) {
        // Don't log to console, just throw the error for the component to handle
        throw error;
    }
}
async function logUserOut() {
    try {
        return await axios.post("/api/public/auth/logout");
    } catch (error) {
        throw error;
    }
}
async function isAuthorized() {
    try {
        return await axios.post("/api/public/auth/verify");
    } catch (error) {
        if (error.response.status === 401) {
            return false;
        }
        throw error;
    }
}

async function registerUser(params) {
    // Build payload, include email only if present
    const payload = {
        first_name: params.first_name,
        last_name: params.last_name,
        phone_number: params.phone_number,
        password: params.password,
    };
    if (params.email) {
        payload.email = params.email;
    }
    try {
        return await axios.post("/api/public/auth/register", payload);
    } catch (error) {
        throw error;
    }
}


export { logUserIn, logUserOut, isAuthorized, registerUser };


