import axios from "axios";

// Geography service for location data
class GeographyService {
    constructor() {
        this.baseURL = "/api/public/geo";
    }

    // Get all provinces
    async getProvinces() {
        try {
            const response = await axios.get(`${this.baseURL}/provinces`);
            return response.data;
        } catch (error) {
            console.error("Error fetching provinces:", error);
            throw error;
        }
    }

    // Get districts by province ID
    async getDistrictsByProvinceId(provinceId) {
        try {
            const response = await axios.get(
                `${this.baseURL}/districts/${provinceId}`
            );
            return response.data;
        } catch (error) {
            console.error("Error fetching districts:", error);
            throw error;
        }
    }

    // Get communes by district ID
    async getCommunesByDistrictId(districtId) {
        try {
            const response = await axios.get(
                `${this.baseURL}/communes/${districtId}`
            );
            return response.data;
        } catch (error) {
            console.error("Error fetching communes:", error);
            throw error;
        }
    }

    // Get villages by commune ID
    async getVillagesByCommuneId(communeId) {
        try {
            const response = await axios.get(
                `${this.baseURL}/villages/${communeId}`
            );
            return response.data;
        } catch (error) {
            console.error("Error fetching villages:", error);
            throw error;
        }
    }

    // Get full location hierarchy (for display purposes)
    async getLocationHierarchy(provinceId, districtId, communeId, villageId) {
        try {
            const [provinces, districts, communes, villages] =
                await Promise.all([
                    this.getProvinces(),
                    districtId
                        ? this.getDistrictsByProvinceId(provinceId)
                        : Promise.resolve({ data: [] }),
                    communeId
                        ? this.getCommunesByDistrictId(districtId)
                        : Promise.resolve({ data: [] }),
                    villageId
                        ? this.getVillagesByCommuneId(communeId)
                        : Promise.resolve({ data: [] }),
                ]);

            return {
                provinces: provinces.data || [],
                districts: districts.data || [],
                communes: communes.data || [],
                villages: villages.data || [],
            };
        } catch (error) {
            console.error("Error fetching location hierarchy:", error);
            throw error;
        }
    }
}

// Create and export a singleton instance
const geographyService = new GeographyService();
export default geographyService;

// Export individual methods for convenience
export const {
    getProvinces,
    getDistrictsByProvinceId,
    getCommunesByDistrictId,
    getVillagesByCommuneId,
    getLocationHierarchy,
} = geographyService;
