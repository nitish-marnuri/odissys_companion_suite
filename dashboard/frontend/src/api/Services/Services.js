// This sends a GET request with JWT automatically (handled by client.js) to the django endpoint.
import api from "../client"; // assuming this is your axios wrapper
import { endpoints } from "../endpoints";

export const fetchModelMetrics = async () => {
    try {
        const response = await api.get(endpoints.modelMetrics);
        return response.data;
    } catch (error) {
        console.error("Failed to fetch model metrics:", error);
        throw error;
    }
};

