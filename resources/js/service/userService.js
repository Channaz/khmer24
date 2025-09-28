
// async function CreateUser(phone, password) {
//     try {
//         return await axios.post("/api/public/auth/login", {
//             phone_number: phone,
//             password: password,
//         });
//     } catch (error) {
//         // Don't log to console, just throw the error for the component to handle
//         throw error;
//     }
// }

async function getLoggedUser() {
    try {
        const res = await axios.get(`/api/private/auth/user`);
        return res.data;
    } catch (error) {
        // Don't log to console, just throw the error for the component to handle
        throw error;
    }
}

async function updateUserProfile(data) {
    try {
        const res = await axios.put(`/api/private/user`, data);
        return res.data;
    } catch (error) {
        throw error;
    }
}

export { getLoggedUser, updateUserProfile };
