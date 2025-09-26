import { apiRequest } from '../client';
import { endpoints } from '../endpoints';

const getAnalyticsData = async(dateRange = null) => {
  try {
    const params = {};
    if (dateRange) params.dateRange = dateRange;

    return await apiRequest({
      method: 'GET',
      url: endpoints.scwAnalysis,
      params,
    });
  } catch (err) {
    throw new Error(err.response?.data?.message || "Failed to fetch analytics data");
  }
};

export { getAnalyticsData };